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
        {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex justify-end mt-4">
            <x-primary-button>
                {{ __('Confirm') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
