
<x-guest-layout>
    <!-- Session Status -->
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
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!-- Login Form -->
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email Address -->
                <div>
                    <x-input-label for="email" :value="__('Email')" class="text-[#22314F]" />
                    <x-text-input id="email" 
                        class="block mt-1 w-full border-gray-300 focus:border-[#22314F] focus:ring-[#22314F]" 
                        type="email" name="email" 
                        :value="old('email')" 
                        required autofocus 
                        autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Password -->
                <div class="mt-4">
                    <x-input-label for="password" :value="__('Password')" class="text-[#22314F]" />
                    <x-text-input id="password" 
                        class="block mt-1 w-full border-gray-300 focus:border-[#22314F] focus:ring-[#22314F]" 
                        type="password"
                        name="password"
                        required 
                        autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Remember Me + Forgot Password -->
                <div class="flex items-center justify-between mt-4">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox" 
                            class="rounded border-gray-300 text-[#22314F] shadow-sm focus:ring-[#22314F]" 
                            name="remember">
                        <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="text-sm text-[#22314F] hover:text-orange-400 transition" 
                           href="{{ route('password.request') }}">
                            {{ __('Forgot your password?') }}
                        </a>
                    @endif
                </div>

                <!-- Submit -->
                <div class="mt-6">
                    <x-primary-button class="w-full justify-center bg-[#22314F] hover:bg-orange-400 transition">
                        {{ __('Log in') }}
                    </x-primary-button>
                </div>
            </form>

</x-guest-layout>
