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
    
    <div class="mb-4 text-sm text-gray-600">
        {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-medium text-sm text-green-600">
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
    @endif

    <div class="mt-4 flex items-center justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <div>
                <x-primary-button>
                    {{ __('Resend Verification Email') }}
                </x-primary-button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
