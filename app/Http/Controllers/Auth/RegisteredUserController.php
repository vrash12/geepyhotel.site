<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\OtpMail;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /** Show the register page (or the OTP box if verification is pending). */
    public function create(): View
    {
        $pendingUser = null;

        if (session()->has('pending_user_id')) {
            $pendingUser = User::find(session('pending_user_id'));
        }

        return view('auth.register', compact('pendingUser'));
    }

    /** Handle registration: create user, send OTP, DO NOT login yet. */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role'     => ['nullable', 'in:guest,receptionist,admin'],
        ]);

        $user = User::create([
            'name'     => $request->input('name'),          // <-- plain string
            'email'    => $request->input('email'),         // <-- plain string
            'password' => Hash::make($request->input('password')),
            'role'     => $request->input('role', 'guest'),
        ]);

        // Issue OTP (6 digits), hash it, set expiry 10 minutes
        $code = (string) random_int(100000, 999999);
        $user->otp_code         = Hash::make($code);
        $user->otp_expires_at   = now()->addMinutes(10);
        $user->otp_attempts     = 0;
        $user->otp_last_sent_at = now();
        $user->save();

        // Send mail
        Mail::to($user->email)->send(new OtpMail($code, 10));

        // Keep pending user id in session; redirect back to /register so the OTP box shows
        session(['pending_user_id' => $user->id]);

        return redirect()->route('register')
            ->with('status', 'We sent a 6-digit code to your email. Enter it below to verify.');
    }
}
