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

    <div class="mb-4 text-sm text-gray-600">
        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Email Password Reset Link') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
