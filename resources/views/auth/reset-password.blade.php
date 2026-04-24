<x-guest-layout>
<div class="px-6 py-4 border-b border-gray-200 flex flex-col items-center justify-center">
    <h3 class="flex items-center gap-2 text-xl font-extrabold tracking-tight bg-gradient-to-r from-[#22314F] to-orange-300 bg-clip-text text-transparent transition-transform duration-300">
        <svg width="32" height="32" viewBox="0 0 256 256" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M40 104L216 40L128 128L40 104Z" fill="#AAB8D3"/>
            <path d="M128 128L216 40L160 216L128 128Z" fill="#3E5A8A"/>
            <path d="M40 104L128 128L104 152L40 104Z" fill="#22314F"/>
        </svg>
        Schedulr Pro
    </h3>
    <p class="text-xs text-muted-foreground ">Social Media Automation</p>
</div>
<br>
    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                                type="password"
                                name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Reset Password') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
