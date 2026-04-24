<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use App\Helpers\LicenseHelper;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): \Illuminate\View\View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $user = Auth::user();

        // Step 1: Ensure license and signature exist
        if (!$user->license || !$user->license_signature) {
            Auth::logout();
            throw ValidationException::withMessages([
                'email' => 'License verification failed (missing data).',
            ]);
        }

        // Step 2: Verify signature
        $isValid = LicenseHelper::verifySignature($user->email, $user->license, $user->license_signature);

        if (!$isValid) {
            Auth::logout();
            throw ValidationException::withMessages([
                'email' => 'License verification failed (tampered or invalid).',
            ]);
        }

        // Step 3: Continue if all good
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
