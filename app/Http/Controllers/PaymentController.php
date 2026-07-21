<?php

namespace App\Http\Controllers;

use App\Mail\AdminCustomEmail;
use App\Models\SalesSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PaymentController extends Controller
{
    /**
     * Display payment tracking dashboard.
     */
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'pending');

        $query = SalesSubmission::with(['user'])
            ->latest();

        if ($filter === 'pending') {
            $query->where('payment_status', 'pending');
        } elseif ($filter === 'paid') {
            $query->where('payment_status', 'paid');
        } elseif ($filter === 'refunded') {
            $query->where('payment_status', 'refunded');
        }

        $payments = $query->paginate(20);

        $pendingCount = SalesSubmission::where('payment_status', 'pending')->count();
        $paidCount = SalesSubmission::where('payment_status', 'paid')->count();
        $refundedCount = SalesSubmission::where('payment_status', 'refunded')->count();

        $totalRevenue = SalesSubmission::where('payment_status', 'paid')->sum('total_amount');
        $pendingRevenue = SalesSubmission::where('payment_status', 'pending')->sum('total_amount');

        return view('admin.payments.index', compact(
            'payments',
            'filter',
            'pendingCount',
            'paidCount',
            'refundedCount',
            'totalRevenue',
            'pendingRevenue'
        ));
    }

    /**
     * Show payment details for a booking.
     */
    public function show(SalesSubmission $payment)
    {
        return view('admin.payments.show', compact('payment'));
    }

    /**
     * Update payment status.
     */
    public function updateStatus(Request $request, SalesSubmission $payment)
    {
        $validated = $request->validate([
            'payment_status' => 'required|in:pending,paid,refunded,failed',
            'payment_method' => 'nullable|in:bank_transfer,paypal,stripe,cash',
            'payment_reference' => 'nullable|string|max:255',
            'deposit_amount' => 'nullable|numeric|min:0',
            'payment_notes' => 'nullable|string|max:1000',
        ]);

        $updateData = [
            'payment_status' => $validated['payment_status'],
            'payment_method' => $validated['payment_method'] ?? $payment->payment_method,
            'payment_reference' => $validated['payment_reference'] ?? $payment->payment_reference,
            'deposit_amount' => $validated['deposit_amount'] ?? $payment->deposit_amount,
            'payment_notes' => $validated['payment_notes'] ?? $payment->payment_notes,
        ];

        // Calculate remaining balance
        if ($validated['payment_status'] === 'paid') {
            $updateData['payment_completed_at'] = now();
            $updateData['remaining_balance'] = 0;
        } elseif (isset($validated['deposit_amount'])) {
            $updateData['remaining_balance'] = $payment->total_amount - $validated['deposit_amount'];
        }

        $payment->update($updateData);

        // Send confirmation email to customer
        if ($validated['payment_status'] === 'paid') {
            $message = "Your payment has been confirmed!\n\n";
            $message .= "Booking Reference: {$payment->reference_no}\n";
            $message .= "Amount Paid: ₱" . number_format($payment->total_amount, 2) . "\n";
            $message .= "Payment Method: {$payment->paymentMethodLabel()}\n";
            if ($payment->payment_reference) {
                $message .= "Transaction Reference: {$payment->payment_reference}\n";
            }
            $message .= "\nThank you for your payment. Your booking is now fully confirmed!";

            Mail::to($payment->email)->send(new AdminCustomEmail(
                recipientName: $payment->full_name,
                emailSubject: '✅ Payment Confirmed - SUBO Hotel',
                emailMessage: $message,
                adminName: 'SUBO Hotel Finance Team'
            ));
        }

        return redirect()->back()
            ->with('success', 'Payment status updated successfully.');
    }

    /**
     * Record a refund.
     */
    public function refund(Request $request, SalesSubmission $payment)
    {
        $validated = $request->validate([
            'refund_amount' => 'required|numeric|min:0|max:' . $payment->total_amount,
            'refund_reason' => 'required|string|max:500',
        ]);

        $payment->update([
            'payment_status' => 'refunded',
            'payment_notes' => "Refund: ₱{$validated['refund_amount']} - {$validated['refund_reason']}",
        ]);

        // Send refund notification
        $message = "Your refund has been processed.\n\n";
        $message .= "Booking Reference: {$payment->reference_no}\n";
        $message .= "Refund Amount: ₱" . number_format($validated['refund_amount'], 2) . "\n";
        $message .= "Reason: {$validated['refund_reason']}\n\n";
        $message .= "The refund will be credited to your original payment method within 5-10 business days.";

        Mail::to($payment->email)->send(new AdminCustomEmail(
            recipientName: $payment->full_name,
            emailSubject: '💰 Refund Processed - SUBO Hotel',
            emailMessage: $message,
            adminName: 'SUBO Hotel Finance Team'
        ));

        return redirect()->back()
            ->with('success', 'Refund processed successfully.');
    }
}

