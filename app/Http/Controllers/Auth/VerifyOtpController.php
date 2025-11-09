<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\OtpMail;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class VerifyOtpController extends Controller
{
    public function show(Request $request): RedirectResponse|View
    {
        $userId = $request->session()->get('pending_user_id');
        if (!$userId) {
            return redirect()->route('register')->withErrors('No pending verification. Please register again.');
        }
        $user = User::findOrFail($userId);
        return view('auth.verify-otp', ['user' => $user]);
    }

    public function verify(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $userId = $request->session()->get('pending_user_id');
        if (!$userId) {
            return redirect()->route('register')->withErrors('Session expired. Please register again.');
        }

        $user = User::findOrFail($userId);

        // Expired?
        if (!$user->otp_expires_at || now()->greaterThan($user->otp_expires_at)) {
            return back()->withErrors(['code' => 'Code expired. Please resend a new code.']);
        }

        // Too many attempts?
        if ($user->otp_attempts >= 5) {
            return back()->withErrors(['code' => 'Too many attempts. Please resend a new code.']);
        }

        $user->increment('otp_attempts');

        if (!Hash::check($request->string('code'), (string) $user->otp_code)) {
            return back()->withErrors(['code' => 'Invalid code.'])->withInput();
        }

        // Success: verify email, clear OTP fields, login, clear session
        $user->email_verified_at = now();
        $user->otp_code = null;
        $user->otp_expires_at = null;
        $user->otp_attempts = 0;
        $user->otp_last_sent_at = null;
        $user->save();

        $request->session()->forget('pending_user_id');
        Auth::login($user);

        return redirect()->route('dashboard')->with('status', 'Your email has been verified. Welcome!');
    }

    public function resend(Request $request): RedirectResponse
    {
        $userId = $request->session()->get('pending_user_id');
        if (!$userId) {
            return redirect()->route('register')->withErrors('Session expired. Please register again.');
        }

        $user = User::findOrFail($userId);

        // Throttle: 60s between sends
        if ($user->otp_last_sent_at && now()->diffInSeconds($user->otp_last_sent_at) < 60) {
            $wait = 60 - now()->diffInSeconds($user->otp_last_sent_at);
            return back()->withErrors(['resend' => "Please wait {$wait}s before resending."]);
        }

        $code = (string) random_int(100000, 999999);
        $user->otp_code         = Hash::make($code);
        $user->otp_expires_at   = now()->addMinutes(10);
        $user->otp_attempts     = 0;
        $user->otp_last_sent_at = now();
        $user->save();

        Mail::to($user->email)->send(new OtpMail($code, 10));

        return back()->with('status', 'A new verification code was sent to your email.');
    }
}
