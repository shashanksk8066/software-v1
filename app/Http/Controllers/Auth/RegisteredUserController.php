<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;
use App\Helpers\LicenseHelper;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): \Illuminate\View\View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'license'  => ['required', 'string'], // 👈 license input
        ]);

        // Step 1: Check license with SaaS app

         $response = Http::post('https://schedulrpro.com/api/check-license', [
            'license_key' => $request->license,
        ]);

        if (!$response->ok() || !$response->json('valid')) {
            throw ValidationException::withMessages([
                'license' => 'Invalid or already used license key.',
            ]);
        }

        // Step 2: Generate license signature
        $signature = LicenseHelper::generateSignature($request->email, $request->license);

        // Step 3: Create user with license + signature
        $user = User::create([
            'name'              => $request->name,
            'email'             => $request->email,
            'password'          => Hash::make($request->password),
            'license'           => $request->license,
            'license_signature' => $signature,
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
