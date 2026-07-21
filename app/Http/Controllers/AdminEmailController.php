<?php

namespace App\Http\Controllers;

use App\Mail\AdminCustomEmail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class AdminEmailController extends Controller
{
    /**
     * Show email composition form
     */
    public function compose(Request $request)
    {
        // Get user if ID is provided (for replying to specific user)
        $recipientUser = null;
        if ($request->has('user_id')) {
            $recipientUser = User::find($request->user_id);
        }

        // Get all users for recipient selection
        $users = User::where('role', '!=', 'admin')
            ->orderBy('name')
            ->get();

        return view('admin.emails.compose', [
            'users' => $users,
            'recipientUser' => $recipientUser,
        ]);
    }

    /**
     * Send email to customer
     */
    public function send(Request $request)
    {
        $validated = $request->validate([
            'recipient_type' => ['required', 'string', 'in:single,all,custom'],
            'custom_email' => ['required_if:recipient_type,custom', 'nullable', 'email'],
            'recipient_name' => ['required_if:recipient_type,custom', 'nullable', 'string', 'max:255'],
            'user_id' => ['required_if:recipient_type,single', 'nullable', 'exists:users,id'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
            'admin_name' => ['required', 'string', 'max:255'],
        ]);

        $recipients = $this->getRecipients($validated);

        if (empty($recipients)) {
            return back()->with('error', 'No valid recipients found. Please check your selection.');
        }

        $successCount = 0;
        $failCount = 0;

        foreach ($recipients as $recipient) {
            try {
                Mail::to($recipient['email'])->send(
                    new AdminCustomEmail(
                        $recipient['name'],
                        $validated['subject'],
                        $validated['message'],
                        $validated['admin_name']
                    )
                );
                $successCount++;
            } catch (\Exception $e) {
                \Log::error('Failed to send admin email', [
                    'recipient' => $recipient['email'],
                    'error' => $e->getMessage(),
                ]);
                $failCount++;
            }
        }

        $message = "Email sent successfully to {$successCount} recipient(s).";
        if ($failCount > 0) {
            $message .= " {$failCount} failed.";
        }

        return redirect()
            ->route('admin.emails.compose')
            ->with('success', $message);
    }

    /**
     * Get recipients based on selection
     */
    private function getRecipients(array $data): array
    {
        $recipients = [];

        switch ($data['recipient_type']) {
            case 'single':
                $user = User::find($data['user_id']);
                if ($user) {
                    $recipients[] = [
                        'email' => $user->email,
                        'name' => $user->name,
                    ];
                }
                break;

            case 'all':
                $users = User::where('role', '!=', 'admin')->get();
                foreach ($users as $user) {
                    $recipients[] = [
                        'email' => $user->email,
                        'name' => $user->name,
                    ];
                }
                break;

            case 'custom':
                $recipients[] = [
                    'email' => $data['custom_email'],
                    'name' => $data['recipient_name'] ?? 'Customer',
                ];
                break;
        }

        return $recipients;
    }
}
