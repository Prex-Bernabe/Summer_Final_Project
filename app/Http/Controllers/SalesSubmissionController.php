<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookingDetailsRequest;
use App\Http\Requests\DocumentsUploadRequest;
use App\Http\Requests\GuestInfoRequest;
use App\Http\Requests\ReviewConfirmRequest;
use App\Mail\BookingConfirmationMail;
use App\Models\Category;
use App\Models\Product;
use App\Models\SalesSubmission;
use App\Models\SubmissionFile;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SalesSubmissionController extends Controller
{
    private const TOTAL_STEPS = 4;

    private const ROOM_PRICES = [
        'standard' => 2500,
        'deluxe' => 4200,
        'suite' => 6800,
        'presidential' => 12000,
    ];

    private const BREAKFAST_PRICE_PER_GUEST_PER_NIGHT = 350;

    private const AIRPORT_TRANSFER_FLAT_FEE = 800;

    private const VAT_RATE = 0.12;

    /**
     * Entry point: wipes any previous draft and starts a fresh wizard session.
     */
    public function start(Request $request)
    {
        $request->session()->forget('sales_wizard');
        $request->session()->forget('sales_wizard_files');
        $request->session()->put('sales_wizard_id', (string) Str::uuid());

        // Pre-fill Step 1 with the signed-in guest's account details so they
        // don't have to retype what we already know about them.
        $user = $request->user();
        $request->session()->put('sales_wizard', $user ? [
            'step1' => [
                'full_name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone ?? '',
            ],
        ] : []);

        return redirect()->route('sales.step.show', ['step' => 1]);
    }

    /**
     * GET /sales/step/{step}
     * Dynamic, parameterized route — a single action renders any of the
     * four wizard steps based on the {step} route parameter, and guards
     * against skipping ahead before earlier steps are complete.
     */
    public function showStep(Request $request, string $step)
    {
        $step = (int) $step;

        if ($step < 1 || $step > self::TOTAL_STEPS) {
            abort(404);
        }

        if (! $request->session()->has('sales_wizard_id')) {
            return redirect()->route('sales.start');
        }

        $wizard = $request->session()->get('sales_wizard', []);

        for ($i = 1; $i < $step; $i++) {
            if (! isset($wizard['step'.$i])) {
                return redirect()
                    ->route('sales.step.show', ['step' => $i])
                    ->with('warning', "Please complete Step {$i} before continuing.");
            }
        }

        $viewData = [
            'step' => $step,
            'totalSteps' => self::TOTAL_STEPS,
            'wizard' => $wizard,
            'roomPrices' => self::ROOM_PRICES,
        ];

        if ($step === 2) {
            $viewData['categories'] = Category::where('is_active', true)
                ->with(['products' => fn ($q) => $q->where('is_active', true)->where('stock', '>', 0)->orderBy('name')])
                ->orderBy('name')
                ->get();
        }

        if ($step === 4) {
            $viewData['estimate'] = $this->calculateEstimate($wizard);
        }

        return view("sales.step{$step}", $viewData);
    }

    /**
     * POST /sales/step/{step}
     * Validates and persists the data for whichever step number is posted,
     * then advances to the next step (or finalizes on the last step).
     */
    public function storeStep(Request $request, string $step)
    {
        $step = (int) $step;

        if ($step < 1 || $step > self::TOTAL_STEPS) {
            abort(404);
        }

        if (! $request->session()->has('sales_wizard_id')) {
            return redirect()->route('sales.start');
        }

        return match ($step) {
            1 => $this->storeGuestInfo($request),
            2 => $this->storeBookingDetails($request),
            3 => $this->storeDocuments($request),
            4 => $this->finalizeSubmission($request),
        };
    }

    private function storeGuestInfo(Request $request)
    {
        $validated = app(GuestInfoRequest::class)->validated();

        $wizard = $request->session()->get('sales_wizard', []);
        $wizard['step1'] = $validated;
        $request->session()->put('sales_wizard', $wizard);

        return redirect()
            ->route('sales.step.show', ['step' => 2])
            ->with('success', 'Guest information saved. Now tell us about your stay.');
    }

    private function storeBookingDetails(Request $request)
    {
        $validated = app(BookingDetailsRequest::class)->validated();
        $validated['add_breakfast'] = $request->boolean('add_breakfast');
        $validated['add_airport_transfer'] = $request->boolean('add_airport_transfer');
        $validated['selected_products'] = array_map('intval', $request->input('selected_products', []));

        $wizard = $request->session()->get('sales_wizard', []);
        $wizard['step2'] = $validated;
        $request->session()->put('sales_wizard', $wizard);

        return redirect()
            ->route('sales.step.show', ['step' => 3])
            ->with('success', 'Booking details saved. Please upload your documents next.');
    }

    private function storeDocuments(Request $request)
    {
        $docRequest = app(DocumentsUploadRequest::class);
        $docRequest->validated();

        $wizardId = $request->session()->get('sales_wizard_id');
        $tmpDir = "sales_tmp/{$wizardId}";

        // Clear any previously uploaded temp files for this wizard run
        Storage::disk('local')->deleteDirectory($tmpDir);
        Storage::disk('local')->makeDirectory($tmpDir);

        $files = [];

        $idDocPath = $request->file('id_document')->store($tmpDir, 'local');
        $files['id_document'] = [
            'stored_path' => $idDocPath,
            'original_name' => $request->file('id_document')->getClientOriginalName(),
            'mime_type' => $request->file('id_document')->getMimeType(),
            'size_bytes' => $request->file('id_document')->getSize(),
        ];

        $paymentPath = $request->file('payment_proof')->store($tmpDir, 'local');
        $files['payment_proof'] = [
            'stored_path' => $paymentPath,
            'original_name' => $request->file('payment_proof')->getClientOriginalName(),
            'mime_type' => $request->file('payment_proof')->getMimeType(),
            'size_bytes' => $request->file('payment_proof')->getSize(),
        ];

        $additional = [];
        foreach ($request->file('additional_documents', []) ?? [] as $file) {
            $path = $file->store($tmpDir, 'local');
            $additional[] = [
                'stored_path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'size_bytes' => $file->getSize(),
            ];
        }
        $files['additional_documents'] = $additional;

        $wizard = $request->session()->get('sales_wizard', []);
        $wizard['step3'] = [
            'id_document_name' => $files['id_document']['original_name'],
            'payment_proof_name' => $files['payment_proof']['original_name'],
            'additional_count' => count($additional),
        ];
        $request->session()->put('sales_wizard', $wizard);
        $request->session()->put('sales_wizard_files', $files);

        return redirect()
            ->route('sales.step.show', ['step' => 4])
            ->with('success', 'Documents uploaded successfully. Please review your booking before confirming.');
    }

    private function finalizeSubmission(Request $request)
    {
        $reviewRequest = app(ReviewConfirmRequest::class);
        $validated = $reviewRequest->validated();

        $wizard = $request->session()->get('sales_wizard', []);
        $uploadedFiles = $request->session()->get('sales_wizard_files', []);

        if (! isset($wizard['step1'], $wizard['step2'], $wizard['step3'], $uploadedFiles['id_document'], $uploadedFiles['payment_proof'])) {
            return redirect()
                ->route('sales.start')
                ->with('error', 'Your session data was incomplete. Please start your booking again.');
        }

        $estimate = $this->calculateEstimate($wizard);

        $submission = DB::transaction(function () use ($wizard, $validated, $uploadedFiles, $estimate) {
            $submission = SalesSubmission::create([
                'user_id' => auth()->id(),
                'reference_no' => $this->generateReferenceNumber(),
                'full_name' => $wizard['step1']['full_name'],
                'email' => $wizard['step1']['email'],
                'phone' => $wizard['step1']['phone'],
                'address' => $wizard['step1']['address'],
                'id_type' => $wizard['step1']['id_type'],
                'id_number' => $wizard['step1']['id_number'],
                'room_type' => $wizard['step2']['room_type'],
                'check_in_date' => $wizard['step2']['check_in_date'],
                'check_out_date' => $wizard['step2']['check_out_date'],
                'number_of_guests' => $wizard['step2']['number_of_guests'],
                'number_of_rooms' => $wizard['step2']['number_of_rooms'],
                'special_requests' => $wizard['step2']['special_requests'] ?? null,
                'add_breakfast' => $wizard['step2']['add_breakfast'] ?? false,
                'add_airport_transfer' => $wizard['step2']['add_airport_transfer'] ?? false,
                'nights' => $estimate['nights'],
                'room_subtotal' => $estimate['room_subtotal'],
                'addons_subtotal' => $estimate['addons_subtotal'],
                'vat_amount' => $estimate['vat_amount'],
                'total_amount' => $estimate['total'],
                'terms_accepted' => true,
                'signature_name' => $validated['signature_name'],
                'status' => 'confirmed',
            ]);

            $this->persistFile($submission, $uploadedFiles['id_document'], 'id_document');
            $this->persistFile($submission, $uploadedFiles['payment_proof'], 'payment_proof');

            foreach ($uploadedFiles['additional_documents'] ?? [] as $doc) {
                $this->persistFile($submission, $doc, 'additional');
            }

            return $submission;
        });

        // Clean up temp files and wizard session
        $wizardId = $request->session()->get('sales_wizard_id');
        Storage::disk('local')->deleteDirectory("sales_tmp/{$wizardId}");
        $request->session()->forget(['sales_wizard', 'sales_wizard_files', 'sales_wizard_id']);

        // Send booking confirmation email to the guest
        Mail::to($submission->email)->send(new BookingConfirmationMail($submission));

        return redirect()
            ->route('sales.summary', ['submission' => $submission->id])
            ->with('success', 'Your SUBO HOTEL booking is confirmed! Reference: '.$submission->reference_no.' A confirmation email has been sent to '.$submission->email);
    }

    private function persistFile(SalesSubmission $submission, array $fileData, string $type): void
    {
        $permanentDir = "sales_documents/{$submission->id}";
        Storage::disk('public')->makeDirectory($permanentDir);

        $filename = Str::random(20).'_'.preg_replace('/[^A-Za-z0-9_\.-]/', '_', $fileData['original_name']);
        $newPath = "{$permanentDir}/{$filename}";

        Storage::disk('public')->put(
            $newPath,
            Storage::disk('local')->get($fileData['stored_path'])
        );

        SubmissionFile::create([
            'sales_submission_id' => $submission->id,
            'file_type' => $type,
            'original_name' => $fileData['original_name'],
            'stored_path' => $newPath,
            'mime_type' => $fileData['mime_type'],
            'size_bytes' => $fileData['size_bytes'],
        ]);
    }

    private function generateReferenceNumber(): string
    {
        $prefix = 'SH'.now()->format('ymd');
        do {
            $candidate = $prefix.'-'.strtoupper(Str::random(5));
        } while (SalesSubmission::where('reference_no', $candidate)->exists());

        return $candidate;
    }

    /**
     * Pure pricing calculation shared by the review step preview
     * and the final persisted totals — keeps both perfectly in sync.
     */
    private function calculateEstimate(array $wizard): array
    {
        $step2 = $wizard['step2'] ?? [];

        $checkIn = Carbon::parse($step2['check_in_date'] ?? now());
        $checkOut = Carbon::parse($step2['check_out_date'] ?? now()->addDay());
        $nights = max(1, $checkIn->diffInDays($checkOut));

        $roomType = $step2['room_type'] ?? 'standard';
        $rooms = (int) ($step2['number_of_rooms'] ?? 1);
        $guests = (int) ($step2['number_of_guests'] ?? 1);

        $pricePerNight = self::ROOM_PRICES[$roomType] ?? self::ROOM_PRICES['standard'];
        $roomSubtotal = $pricePerNight * $nights * $rooms;

        $addonsSubtotal = 0;
        if (! empty($step2['add_breakfast'])) {
            $addonsSubtotal += self::BREAKFAST_PRICE_PER_GUEST_PER_NIGHT * $guests * $nights;
        }
        if (! empty($step2['add_airport_transfer'])) {
            $addonsSubtotal += self::AIRPORT_TRANSFER_FLAT_FEE;
        }

        // Sum up any individually selected products.
        $selectedProductIds = $step2['selected_products'] ?? [];
        $selectedProducts = [];
        if (! empty($selectedProductIds)) {
            $selectedProducts = Product::whereIn('id', $selectedProductIds)
                ->where('is_active', true)
                ->with('category')
                ->get();
            $addonsSubtotal += $selectedProducts->sum(fn (Product $p) => (float) $p->price);
        }

        $vat = ($roomSubtotal + $addonsSubtotal) * self::VAT_RATE;
        $total = $roomSubtotal + $addonsSubtotal + $vat;

        return [
            'nights' => $nights,
            'price_per_night' => $pricePerNight,
            'room_subtotal' => round($roomSubtotal, 2),
            'addons_subtotal' => round($addonsSubtotal, 2),
            'vat_amount' => round($vat, 2),
            'total' => round($total, 2),
            'selected_products' => $selectedProducts,
        ];
    }

    /**
     * GET /sales/{submission}/summary
     * Parameterized by the actual database ID via implicit route model binding.
     */
    public function summary(SalesSubmission $submission)
    {
        $submission->load('files');

        return view('sales.summary', [
            'submission' => $submission,
            'idDocument' => $submission->idDocument(),
            'paymentProof' => $submission->paymentProof(),
            'additionalDocuments' => $submission->additionalDocuments(),
        ]);
    }
}
