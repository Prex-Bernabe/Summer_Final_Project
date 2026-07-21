<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Mail\OtpMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * GET / — the public landing / welcome page.
     * Signed-in guests are greeted by name; signed-out visitors are invited
     * to sign in or create an account before they can reach the booking wizard.
     */
    public function welcome(Request $request)
    {
        return view('welcome', [
            'user' => $request->user(),
        ]);
    }

    /**
     * GET /login
     */
    public function showLogin(Request $request)
    {
        if ($request->user()) {
            return redirect($this->postLoginRedirect($request->user()));
        }

        return view('auth.login');
    }

    /**
     * POST /login
     * Step 1: Validate credentials and send OTP to email
     */
    public function login(LoginRequest $request)
    {
        $credentials = $request->only('email', 'password');

        if (! Auth::attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => 'Those credentials don\'t match any account on file. Please try again.',
            ]);
        }

        // Get the authenticated user (but don't keep them logged in yet)
        $user = Auth::user();
        Auth::logout(); // Log them out immediately - they must verify OTP first

        // Generate and save OTP
        $otpCode = $this->generateOtp();

        $user->otp_code = $otpCode;
        $user->otp_expires_at = now()->addMinutes(10);
        $user->otp_verified = false;
        $user->save();

        \Log::info('OTP Generated for login', [
            'user_id' => $user->id,
            'email' => $user->email,
            'otp_code' => $otpCode,
            'expires_at' => $user->otp_expires_at,
        ]);

        // Send OTP email
        try {
            Mail::to($user->email)->send(new OtpMail($otpCode, $user->name, 'Login'));
        } catch (\Exception $e) {
            \Log::error('Failed to send OTP email', [
                'user_id' => $user->id,
                'email' => $user->email,
                'error' => $e->getMessage(),
            ]);

            return back()->withInput()->with('error', 'Failed to send verification code. Please try again later.');
        }

        // Store in session - use save() to force immediate persistence
        $request->session()->put('otp_user_id', $user->id);
        $request->session()->put('otp_remember', $request->boolean('remember'));
        $request->session()->save(); // Force session to save immediately

        \Log::info('Session data saved', [
            'session_id' => $request->session()->getId(),
            'otp_user_id' => $request->session()->get('otp_user_id'),
        ]);

        return redirect()
            ->route('otp.verify.show')
            ->with('success', 'A 6-digit verification code has been sent to '.$user->email);
    }

    /**
     * Where to send a user right after authenticating, based on role.
     */
    private function postLoginRedirect($user): string
    {
        return $user->role === 'admin'
            ? route('admin.bookings.index')
            : route('sales.start');
    }

    /**
     * GET /register
     */
    public function showRegister(Request $request)
    {
        if ($request->user()) {
            return redirect()->route('sales.start');
        }

        return view('auth.register');
    }

    /**
     * POST /register
     * Step 1: Create user account and send OTP for verification.
     */
    public function register(RegisterRequest $request)
    {
        $validated = $request->validated();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'otp_verified' => false,
        ]);

        // Generate and send OTP
        $otpCode = $this->generateOtp();
        $user->update([
            'otp_code' => $otpCode,
            'otp_expires_at' => now()->addMinutes(10),
        ]);

        // Send OTP email with error handling
        try {
            Mail::to($user->email)->send(new OtpMail($otpCode, $user->name, 'Registration'));
        } catch (\Exception $e) {
            \Log::error('Failed to send OTP email', [
                'user_id' => $user->id,
                'email' => $user->email,
                'error' => $e->getMessage(),
            ]);

            // Delete the user since registration failed
            $user->delete();

            return back()->with('error', 'Failed to send verification code. Please check your email address or try again later.');
        }

        // Store user ID in session for OTP verification
        $request->session()->put('otp_user_id', $user->id);

        return redirect()
            ->route('otp.verify.show')
            ->with('success', 'Registration successful! A verification code has been sent to your email.');
    }

    /**
     * POST /logout
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('welcome')
            ->with('success', 'You\'ve been signed out. See you again soon.');
    }

    /**
     * GET /forgot-password
     */
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    /**
     * POST /forgot-password — emails a signed reset link via Laravel's
     * built-in password broker (uses the standard password_reset_tokens table).
     */
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => ['required', 'string', 'email:filter'],
        ]);

        $status = Password::sendResetLink($request->only('email'));

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('success', 'A password reset link has been sent to your email address.');
        }

        return back()->with('error', 'We couldn\'t find an account with that email address.');
    }

    /**
     * GET /reset-password/{token}
     */
    public function showResetPassword(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    /**
     * POST /reset-password
     */
    public function resetPassword(Request $request)
    {
        $validated = $request->validate([
            'token' => ['required'],
            'email' => ['required', 'string', 'email:filter'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)->mixedCase()->numbers()],
        ]);

        $status = Password::reset(
            $validated,
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()
                ->route('login')
                ->with('success', 'Your password has been reset. Please sign in with your new password.');
        }

        return back()
            ->withErrors(['email' => 'This reset link is invalid or has expired. Please request a new one.']);
    }

    /**
     * GET /otp/verify
     * Show OTP verification form
     */
    public function showOtpVerification(Request $request)
    {
        \Log::info('showOtpVerification called', [
            'session_id' => $request->session()->getId(),
            'has_otp_user_id' => $request->session()->has('otp_user_id'),
            'otp_user_id' => $request->session()->get('otp_user_id'),
        ]);

        if (! $request->session()->has('otp_user_id')) {
            \Log::warning('No otp_user_id in session, redirecting to login');

            return redirect()->route('login')->with('error', 'Session expired. Please login again.');
        }

        $user = User::find($request->session()->get('otp_user_id'));

        if (! $user) {
            \Log::warning('User not found', ['user_id' => $request->session()->get('otp_user_id')]);

            return redirect()->route('login')->with('error', 'User not found. Please login again.');
        }

        return view('auth.verify-otp', [
            'email' => $user->email,
        ]);
    }

    /**
     * POST /otp/verify
     * Verify the OTP code and complete authentication
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp_code' => ['required', 'string', 'size:6'],
        ]);

        if (! $request->session()->has('otp_user_id')) {
            return redirect()->route('login')->with('error', 'Session expired. Please login again.');
        }

        $user = User::find($request->session()->get('otp_user_id'));

        if (! $user) {
            return redirect()->route('login')->with('error', 'User not found. Please try again.');
        }

        // Clean the input OTP (remove spaces and trim)
        $inputOtp = preg_replace('/\s+/', '', trim($request->otp_code));
        $storedOtp = $user->otp_code;

        \Log::info('OTP Verification Attempt', [
            'user_id' => $user->id,
            'input_otp' => $inputOtp,
            'stored_otp' => $storedOtp,
            'expires_at' => $user->otp_expires_at,
            'now' => now(),
        ]);

        // Check if OTP has expired
        if (! $user->otp_expires_at || $user->otp_expires_at < now()) {
            \Log::warning('OTP expired', ['user_id' => $user->id]);
            throw ValidationException::withMessages([
                'otp_code' => 'The verification code has expired. Please request a new one.',
            ]);
        }

        // Check if OTP is correct
        if ($storedOtp !== $inputOtp) {
            \Log::warning('OTP mismatch', [
                'user_id' => $user->id,
                'expected' => $storedOtp,
                'received' => $inputOtp,
            ]);
            throw ValidationException::withMessages([
                'otp_code' => 'The verification code is incorrect. Please try again.',
            ]);
        }

        // OTP is valid - clear it and mark as verified
        $user->otp_code = null;
        $user->otp_expires_at = null;
        $user->otp_verified = true;
        $user->save();

        // Log the user in
        $remember = $request->session()->get('otp_remember', false);
        Auth::login($user, $remember);
        $request->session()->regenerate();

        // Clear OTP session data
        $request->session()->forget(['otp_user_id', 'otp_remember']);

        \Log::info('User logged in successfully after OTP verification', ['user_id' => $user->id]);

        return redirect()
            ->intended($this->postLoginRedirect($user))
            ->with('success', 'Welcome back, '.$user->name.'!');
    }

    /**
     * POST /otp/resend
     * Resend OTP code to user's email
     */
    public function resendOtp(Request $request)
    {
        if (! $request->session()->has('otp_user_id')) {
            return redirect()->route('login')->with('error', 'Session expired. Please login again.');
        }

        $user = User::find($request->session()->get('otp_user_id'));

        if (! $user) {
            return back()->with('error', 'User not found. Please try again.');
        }

        // Generate new OTP
        $otpCode = $this->generateOtp();
        $user->update([
            'otp_code' => $otpCode,
            'otp_expires_at' => now()->addMinutes(10),
        ]);

        // Send OTP email
        Mail::to($user->email)->send(new OtpMail($otpCode, $user->name, 'Verification'));

        return back()->with('success', 'A new verification code has been sent to your email address.');
    }

    /**
     * Generate a random 6-digit OTP code
     */
    private function generateOtp(): string
    {
        return str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }
}
