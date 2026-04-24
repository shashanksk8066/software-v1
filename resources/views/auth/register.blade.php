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
   <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Name -->
                <div>
                    <x-input-label for="name" :value="__('Name')" class="text-[#22314F]" />
                    <x-text-input id="name" 
                        class="block mt-1 w-full border-gray-300 focus:border-[#22314F] focus:ring-[#22314F]" 
                        type="text" name="name" 
                        :value="old('name')" 
                        required autofocus autocomplete="name" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <!-- Email -->
                <div class="mt-4">
                    <x-input-label for="email" :value="__('Email')" class="text-[#22314F]" />
                    <x-text-input id="email" 
                        class="block mt-1 w-full border-gray-300 focus:border-[#22314F] focus:ring-[#22314F]" 
                        type="email" name="email" 
                        :value="old('email')" 
                        required autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Password -->
                <div class="mt-4">
                    <x-input-label for="password" :value="__('Password')" class="text-[#22314F]" />
                    <x-text-input id="password" 
                        class="block mt-1 w-full border-gray-300 focus:border-[#22314F] focus:ring-[#22314F]" 
                        type="password"
                        name="password"
                        required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Confirm Password -->
                <div class="mt-4">
                    <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-[#22314F]" />
                    <x-text-input id="password_confirmation" 
                        class="block mt-1 w-full border-gray-300 focus:border-[#22314F] focus:ring-[#22314F]" 
                        type="password"
                        name="password_confirmation" 
                        required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <!-- License Key -->
                <div class="mt-4">
                    <x-input-label for="license" :value="__('License Key')" class="text-[#22314F]" />
                    <x-text-input id="license" 
                        class="block mt-1 w-full border-gray-300 focus:border-[#22314F] focus:ring-[#22314F]" 
                        type="text" name="license" required />
                    <x-input-error :messages="$errors->get('license')" class="mt-2" />
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-between mt-4">
                    <a></a>
                     <a class="text-sm text-[#22314F] hover:text-orange-400 transition" 
                           href="{{ route('login') }}">
                            {{ __('Already registered?') }}
                        </a>
                    
                </div>
                     <!-- Submit -->
                <div class="mt-6">
                    <x-primary-button class="w-full justify-center bg-[#22314F] hover:bg-orange-400 transition">
                         {{ __('Register') }}
                    </x-primary-button>
                </div>
            </form>
</x-guest-layout>
