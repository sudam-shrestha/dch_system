<x-guest-layout>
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

      <form action="{{ route('password.email') }}" method="POST" id="loginForm">
        @csrf
        <div class="text-center mb-4">
            <h1 class="text-[32px] font-bold  text-[#000000]">
                Welcome To Cab-Hiring
            </h1>
            <p class="text-[32px] font-bold !text-primary text-primary">
                Confirm Password
            </p>
        </div>
           <!-- Session Status -->
        <x-auth-session-status class="mb-4 text-[16px]" :status="session('status')" />
       
        <p class="text-[16px] text-[#000000] mb-3 text-start">
            {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
        </p>
        <div class="space-y-5">

            <div class="relative">
                <label for="password" class="font-bold text-[18px] text-[#000000]">Password</label>
                <div class="relative mt-1">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                        <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                            fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M10 1a4.5 4.5 0 0 0-4.5 4.5V9H5a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-6a2 2 0 0 0-2-2h-.5V5.5A4.5 4.5 0 0 0 10 1Zm3 8V5.5a3 3 0 1 0-6 0V9h6Z"
                                clip-rule="evenodd" />
                        </svg>
                    </span>
                    <input type="password" name="password" id="password-input"
                        class="w-full pl-10 pr-10 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary transition duration-300 ease-in-out"
                        placeholder="********" />
                    <button class="toggle-password absolute inset-y-0 right-0 flex items-center pr-3 cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                            class="bi bi-eye text-gray-400 w-5 h-5" viewBox="0 0 16 16" stroke="currentColor"
                            stroke-width="0.5" stroke-linecap="round" stroke-linejoin="round">
                            <path
                                d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8M1.173 8a13 13 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5s3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5s-3.879-1.168-5.168-2.457A13 13 0 0 1 1.172 8z" />
                            <path
                                d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5M4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0" />
                        </svg>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>
           

           
        </div>

        <button type="submit"
            class="email-reset-btn w-full bg-primary text-white font-bold py-3 px-4 rounded-lg mt-8  transition-colors">
            Email Password Reset Link
        </button>
      
    </form>
</x-guest-layout>
