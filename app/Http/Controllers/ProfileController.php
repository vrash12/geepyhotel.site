<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    /** Show profile page */
    public function edit(Request $request)
    {
        return view('profile.edit');
    }

    /** Update name/email */
    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,' . $user->id],
        ]);

        // If email changes, mark unverified (for apps using MustVerifyEmail)
        if ($validated['email'] !== $user->email) {
            $user->forceFill([
                'name'  => $validated['name'],
                'email' => $validated['email'],
                'email_verified_at' => null,
            ])->save();
        } else {
            $user->update([
                'name'  => $validated['name'],
                'email' => $validated['email'],
            ]);
        }

        return back()->with('success', 'Profile updated.');
    }

    /** Update password (separate endpoint) */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', Password::defaults()],
        ]);

        $request->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password updated.');
    }

    /** Delete account (asks for current password) */
    public function destroy(Request $request)
    {
        $request->validateWithBag('delete', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        // Delete the user (soft delete if your model uses SoftDeletes)
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Account deleted.');
    }
}
