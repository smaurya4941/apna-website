<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        // After the answer, and the same answer for every address: neither the text
        // nor the waiting time shows whether an account exists.
        $credentials = [...$request->only('email'), 'is_active' => true];
        defer(fn () => rescue(fn () => Password::sendResetLink($credentials)));

        return back()->with('status', 'If there is an account for this email address, we have sent a link to choose a new password. It can take a few minutes.');
    }
}
