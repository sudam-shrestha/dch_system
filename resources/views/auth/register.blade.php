<x-guest-layout>
    {{-- <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" autofocus
                autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')"
                autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Phone -->
        <div class="mt-4">
            <x-input-label for="phone" :value="__('Phone')" />
            <x-text-input id="phone" class="block mt-1 w-full" type="text" name="phone" :value="old('phone')" autofocus
                autocomplete="phone" />
            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
        </div>
        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password"
                autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password"
                name="password_confirmation" autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form> --}}


    <div>
        <!-- Progress Bar -->
        <div id="progress-bar-container" class="relative mb-12">
            <div class="absolute top-1/2 left-0 w-full h-1 bg-gray-300 transform -translate-y-1/2"></div>
            <div id="progress"
                class="absolute top-1/2 left-0 h-1 bg-primary transform -translate-y-1/2 transition-all duration-500 ease-in-out">
            </div>
            <div class="flex justify-between items-center">
                <div class="step z-10" data-step="1">
                    <div class="step-circle">1</div>
                </div>
                <div class="step z-10" data-step="2">
                    <div class="step-circle">2</div>
                </div>
                <div class="step z-10" data-step="3">
                    <div class="step-circle">3</div>
                </div>
                <div class="step z-10" data-step="4">
                    <div class="step-circle">4</div>
                </div>
                <div class="step z-10" data-step="5">
                    <div class="step-circle">
                        <!-- Checkmark for final step -->
                        <svg class="w-7 h-7 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <form id="multi-step-form">
            <!-- Step 1: Registration Details -->
            <div class="form-step" data-step="1">
                <div class="text-center mb-4">
                    <h1 class="text-[32px] font-bold  text-[#000000]">
                        Welcome To Cab-Hiring
                    </h1>
                    <p class="text-[32px] font-bold text-primary ">
                        Register Now!
                    </p>
                </div>
                <p class="text-[16px] text-[#000000] mb-2 text-start">
                    Enter your details to register
                </p>
                <div class="space-y-5">
                    <div class="relative">
                        <label for="full-name" class="font-bold text-[18px] text-[#000000]">Full Name</label>
                        <div class="relative mt-1">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                    class="bi bi-person-plus-fill w-5 h-5 text-gray-400" viewBox="0 0 16 16">
                                    <path d="M1 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6" />
                                    <path fill-rule="evenodd"
                                        d="M13.5 5a.5.5 0 0 1 .5.5V7h1.5a.5.5 0 0 1 0 1H14v1.5a.5.5 0 0 1-1 0V8h-1.5a.5.5 0 0 1 0-1H13V5.5a.5.5 0 0 1 .5-.5" />
                                </svg>
                            </span>
                            <input type="text" id="full-name"
                                class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary transition duration-300 ease-in-out"
                                placeholder="John Doe" />
                        </div>
                        <p class="error-message text-red-500 text-sm mt-1"></p>
                    </div>
                    <div class="relative">
                        <label for="contact" class="font-bold text-[18px] text-[#000000]"> Email</label>
                        <div class="relative mt-1">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                                <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 20 20" fill="currentColor">
                                    <path
                                        d="M3 4a2 2 0 0 0-2 2v1.161l8.441 4.221a1.25 1.25 0 0 0 1.118 0L19 7.162V6a2 2 0 0 0-2-2H3Z" />
                                    <path
                                        d="M19 8.839l-7.77 3.885a2.75 2.75 0 0 1-2.46 0L1 8.839V14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V8.839Z" />
                                </svg>
                            </span>
                            <input type="text" id="contact"
                                class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary transition duration-300 ease-in-out"
                                placeholder="name@email.com" />
                        </div>
                        <p class="error-message text-red-500 text-sm mt-1"></p>
                    </div>
                  
                    <div class="relative">
                        <label for="role-button" class="font-bold text-[18px] text-[#000000]">I am a</label>

                        <!-- This whole 'div' is our custom dropdown component -->
                        <div x-data="{ open: false, selected: '', selectedLabel: 'Select Your Role' }"
                            class="relative mt-1">
                            <!-- In your custom dropdown component -->
                            <input type="hidden" name="role" id="role-value" x-model="selected">
                            <!-- 1. The Fake Select Box (a button) -->
                            <button type="button" @click="open = !open" id="role-button"
                                class="relative w-full  rounded-md border border-gray-300 bg-white py-2 pl-3 pr-10 text-left focus:outline-none focus:ring-2 focus:ring-[#027BFF]">

                                <!-- Icon on the left -->
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                                    <!-- ADDED THE SVG ICON HERE -->
                                    <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none"
                                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m-7.5-2.962A3.75 3.75 0 0 1 15 12a3.75 3.75 0 0 1-2.25 3.462m-1.128 2.88a1.5 1.5 0 1 0-2.256 2.256M15 12a3.75 3.75 0 0 1-2.25 3.462m0-6.924A3.75 3.75 0 0 1 15 12a3.75 3.75 0 0 1-2.25 3.462M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                                    </svg>
                                </span>

                                <!-- The selected value text -->
                                <span class="block truncate pl-7" x-text="selectedLabel"></span>

                                <!-- The custom arrow on the right -->
                                <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                                    <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M10 3a.75.75 0 01.55.24l3.25 3.5a.75.75 0 11-1.1 1.02L10 4.852 7.3 7.76a.75.75 0 01-1.1-1.02l3.25-3.5A.75.75 0 0110 3zm-3.76 9.24a.75.75 0 011.06.04l2.7 2.92 2.7-2.92a.75.75 0 011.12 1.004l-3.25 3.5a.75.75 0 01-1.12 0l-3.25-3.5a.75.75 0 01.06-1.06z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </span>
                            </button>

                            <!-- 2. The Dropdown Panel (the list of options) -->
                            <div x-cloak x-show="open" @click.away="open = false" x-transition
                                class="absolute z-10 mt-1 w-full rounded-md bg-white shadow-lg">

                                <ul
                                    class="max-h-60 rounded-md py-1 text-base ring-1 ring-black ring-opacity-5 overflow-auto focus:outline-none">

                                    <!-- NOTE: The placeholder should not be clickable -->
                                    <li class="cursor-default select-none relative py-2 pl-3 pr-9 text-gray-500">
                                        Select Your Role
                                    </li>

                                    <!-- Real Option 1: Passenger -->
                                    <!-- CORRECTED THE HOVER CLASSES HERE -->
                                    <li @click="selected = 'passenger'; selectedLabel = 'Passenger'; open = false"
                                        class="text-gray-900  select-none relative py-2 pl-10 pr-4 hover:bg-[#0261FF] cursor-pointer hover:text-white">
                                        <span class="block truncate">Passenger</span>
                                    </li>

                                    <!-- Real Option 2: Car Owner -->
                                    <li @click="selected = 'car_owner'; selectedLabel = 'Car Owner'; open = false"
                                        class="text-gray-900  select-none relative py-2 pl-10 pr-4 hover:bg-[#0261FF] cursor-pointer hover:text-white">
                                        <span class="block truncate">Car Owner</span>
                                    </li>

                                    <!-- Real Option 3: Driver -->
                                    <li @click="selected = 'driver'; selectedLabel = 'Driver'; open = false"
                                        class="text-gray-900  select-none relative py-2 pl-10 pr-4 hover:bg-[#0261FF] cursor-pointer hover:text-white">
                                        <span class="block truncate">Driver</span>
                                    </li>
                                </ul>
                            </div>

                            <!-- 3. A hidden input to submit the value with your form -->
                            <input type="hidden" name="role" id="role" x-model="selected">
                        </div>
                        <p class="error-message text-red-500 text-sm mt-1"></p>
                    </div>
                    <div class="relative">
                        <label for="password" class="font-bold text-[18px] text-[#000000]">Password</label>
                        <div class="relative mt-1">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                                <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M10 1a4.5 4.5 0 0 0-4.5 4.5V9H5a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-6a2 2 0 0 0-2-2h-.5V5.5A4.5 4.5 0 0 0 10 1Zm3 8V5.5a3 3 0 1 0-6 0V9h6Z"
                                        clip-rule="evenodd" />
                                </svg>
                            </span>
                            <input type="password" id="password"
                                class="w-full pl-10 pr-10 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary transition duration-300 ease-in-out"
                                placeholder="********" />

                            <button type="button"
                                class="toggle-password absolute inset-y-0 right-0 flex items-center pr-3 cursor-pointer">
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
                        <p class="error-message text-red-500 text-sm mt-1"></p>
                    </div>
                    <div class="relative">
                        <label for="confirm-password" class="font-bold text-[18px] text-[#000000]">Confirm
                            Password</label>
                        <div class="relative mt-1">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                                <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M10 1a4.5 4.5 0 0 0-4.5 4.5V9H5a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-6a2 2 0 0 0-2-2h-.5V5.5A4.5 4.5 0 0 0 10 1Zm3 8V5.5a3 3 0 1 0-6 0V9h6Z"
                                        clip-rule="evenodd" />
                                </svg>
                            </span>
                            <input type="password" id="confirm-password"
                                class="w-full pl-10 pr-10 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary transition duration-300 ease-in-out"
                                placeholder="********" />

                            <span
                                class="toggle-password absolute inset-y-0 right-0 flex items-center pr-3 cursor-pointer">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                                    class="bi bi-eye text-gray-400 w-5 h-5" viewBox="0 0 16 16" stroke="currentColor"
                                    stroke-width="0.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path
                                        d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8M1.173 8a13 13 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5s3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8q-.086.13-.195.288c-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5s-3.879-1.168-5.168-2.457A13 13 0 0 1 1.172 8z" />
                                    <path
                                        d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5M4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0" />
                                </svg>
                            </span>
                        </div>
                        <p class="error-message text-red-500 text-sm mt-1"></p>
                    </div>

                    <div class="flex items-center">
                        <input id="remember-me" type="checkbox"
                            class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded ring-1 ring-[#949494]" />
                        <label for="remember-me" class="ml-2 block text-sm font-normal text-[#949494]">Remember
                            me</label>
                    </div>
                </div>
                <button type="button"
                    class="next-btn w-full bg-primary text-white font-bold py-3 px-4 rounded-lg mt-8 hover:bg-blue-700 transition-colors">
                    Sign Up
                </button>
                <div class="text-center mt-4">
                    <p class="text-[18px] text-[#000000]">
                        Already have an account?
                        <a href="{{ route('login') }}" class="font-medium  hover:text-primary">Sign In</a>
                    </p>
                </div>
                <div class="flex items-center my-6">
                    <div class="flex-grow border-t border-gray-300"></div>
                    <span class="flex-shrink mx-4  text-[15px] text-[#000000] font-semibold">Or Sign in with</span>
                    <div class="flex-grow border-t border-gray-300"></div>
                </div>
              <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
               <a href="{{ route('google.login') }}" 
                class="flex items-center justify-center py-[8px] px-[35px] border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                <svg xmlns="http://www.w3.org/2000/svg" class="mr-2 text-primary rounded-full" width="16" height="16"
                    fill="currentColor" class="bi bi-google" viewBox="0 0 16 16">
                    <path
                        d="M15.545 6.558a9.4 9.4 0 0 1 .139 1.626c0 2.434-.87 4.492-2.384 5.885h.002C11.978 15.292 10.158 16 8 16A8 8 0 1 1 8 0a7.7 7.7 0 0 1 5.352 2.082l-2.284 2.284A4.35 4.35 0 0 0 8 3.166c-2.087 0-3.86 1.408-4.492 3.304a4.8 4.8 0 0 0 0 3.063h.003c.635 1.893 2.405 3.301 4.492 3.301 1.078 0 2.004-.276 2.722-.764h-.003a3.7 3.7 0 0 0 1.599-2.431H8v-3.08z" />
                </svg>
                Google
            </a>
            <button type="button"
                class="flex items-center justify-center py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                <svg class="w-5 h-5 mr-2 text-primary" fill="currentColor" viewBox="0 0 24 24">
                    <path
                        d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-1.5c-.84 0-1 .16-1 .97V12h2.5l-.5 3H13v6.95c5.05-.5 9-4.76 9-9.95z" />
                </svg>
                Facebook
            </button>
            <a href="{{ route('github.login') }}" 
                class="flex items-center justify-center py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2 text-primary" width="16" height="16"
                    fill="currentColor" class="bi bi-github" viewBox="0 0 16 16">
                    <path
                        d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82.64-.18 1.32-.27 2-.27s1.36.09 2 .27c1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.27.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.2 0 .21.15.46.55.38A8.01 8.01 0 0 0 16 8c0-4.42-3.58-8-8-8" />
                </svg>

                Github
            </a>
        </div>
            </div>

            <!-- Step 2: Verification Code -->
            <div class="form-step hidden" data-step="2">
                <div class="text-center mb-1">
                    <h1 class="text-[32px] text-[#000000] font-bold ">
                        Enter Verification code!
                    </h1>
                </div>
                <p class="mb-4 text-center text-[16px] text-[#000000] whitespace-break-spaces">
                    Please enter the verification code sent to your registered
                    email/phone number to complete your verification.
                </p>
                <p id="verification-error" class="text-red-500 text-center mb-4"></p>
                <div class="flex justify-center gap-2 sm:gap-4 mb-6 otp-container">
                    <input type="number"
                        class="otp-input w-12 h-14 sm:w-16 sm:h-16 text-center text-2xl font-semibold border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary"
                        maxlength="1" />
                    <input type="number"
                        class="otp-input w-12 h-14 sm:w-16 sm:h-16 text-center text-2xl font-semibold border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary"
                        maxlength="1" />
                    <input type="number"
                        class="otp-input w-12 h-14 sm:w-16 sm:h-16 text-center text-2xl font-semibold border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary"
                        maxlength="1" />
                    <input type="number"
                        class="otp-input w-12 h-14 sm:w-16 sm:h-16 text-center text-2xl font-semibold border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary"
                        maxlength="1" />
                    <input type="number"
                        class="otp-input w-12 h-14 sm:w-16 sm:h-16 text-center text-2xl font-semibold border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary"
                        maxlength="1" />
                    <input type="number"
                        class="otp-input w-12 h-14 sm:w-16 sm:h-16 text-center text-2xl font-semibold border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary"
                        maxlength="1" />
                </div>
                <div class="flex justify-between items-center text-sm text-gray-600 mb-8">
                    <p class="text-[14px]">
                        Remaining Time:
                        <span id="timer" class="font-medium text-primary">10:00s</span>
                    </p>
                    <p>
                        Didn't got the code?
                        <a href="#" id="resend-code" class="font-medium text-primary hover:text-primary">Resend</a>
                    </p>
                </div>
                <div class="space-y-4">
                    <button type="button"
                        class="next-btn w-full bg-primary text-white font-bold py-3 px-4 rounded-lg mt-8 hover:bg-blue-700 transition-colors">
                        Verify Code
                    </button>
                    <button type="button"
                        class="cancel-btn w-full bg-primary text-white font-bold py-3 px-4 rounded-lg mt-8 hover:bg-blue-700 transition-colors">
                        Cancel
                    </button>
                </div>
                <p class="text-center text-[16px] text-[#000000] mt-8">
                    Want to know why we ask for this code?
                    <a href="#" class="text-primary text-[16px] font-semibold hover:underline">Learn more.</a>
                </p>
            </div>

            <!-- Step 3: Profile Picture -->
            <div class="form-step hidden" data-step="3">
                <div class="text-center mb-8">
                    <h1 class="text-3xl font-bold text-gray-800">Profile Picture</h1>
                </div>
                <ul class="space-y-3 mb-8 text-gray-600">
                    <li class="flex items-center">
                        <svg class="w-6 h-6 text-primary mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <span>Please Upload a clear selfie</span>
                    </li>
                    <li class="flex items-center">
                        <svg class="w-6 h-6 text-primary mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <span>The Selfie should Have The applicants face alone</span>
                    </li>
                    <li class="flex items-center">
                        <svg class="w-6 h-6 text-primary mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <span>Upload PDF/ JPEG/ PNG</span>
                    </li>
                </ul>
                <label for="profile-picture-upload" id="image-label"
                    class=" relative flex flex-col items-center justify-center w-full h-64 border-2 border-gray-300 border-solid rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 overflow-hidden">
                    <div class="flex flex-col items-center justify-center pt-5 pb-6" id="upload-info">
                        <svg class="w-16 h-16 mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                            </path>
                        </svg>
                        <p class="mb-2 text-sm text-gray-500">
                            <span class="font-semibold">Click to upload</span> or drag and
                            drop
                        </p>
                        <p class="text-xs text-gray-500">
                            PNG, JPG, PDF (MAX. 800x400px)
                        </p>
                    </div>

                    <img id="preview-image" class="hidden object-cover w-full h-full rounded-lg" />
                    <button id="cancel-upload"
                        class="hidden absolute top-2 right-2 bg-red-500 text-white py-1 px-3 rounded-full hover:bg-red-600">
                        <span class="text-2xl font-bold text-white">&times;</span>
                    </button>
                </label>
                <input id="profile-picture-upload" type="file" class="hidden" />
                <button type="button"
                    class="next-btn w-full sm:w-auto sm:float-right bg-primary text-white font-bold py-3 px-8 rounded-lg mt-8 hover:bg-blue-700 transition-colors">
                    Next
                </button>
            </div>

            <!-- Step 4: Driving License -->
            <div class="form-step hidden" data-step="4">
                <div class="text-center mb-8">
                    <h1 class="text-3xl font-bold text-gray-800">Driving License</h1>
                </div>

                <ul class="space-y-3 mb-8 text-gray-700 text-base">
                    <li class="flex items-start">
                        <svg class="w-6 h-6 text-primary mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 
        7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <span>Photocopies and printouts of documents will not be accepted.</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-6 h-6 text-primary mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 
        7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <span>The photo and all details must be clearly visible.</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-6 h-6 text-primary mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 
        7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <span>Only files less than 10MB in JPG, JPEG, PNG, or PDF format will be accepted.</span>
                    </li>
                </ul>

                <h2 class="text-[32px] font-semibold text-[#000000] mb-4">Attach Driving License (Front & Back)</h2>
                <h3 id="license-upload-message" class="text-sm text-gray-500 my-2"></h3>
                <label for="license-upload"
                    class=" relative flex flex-col items-center justify-center w-full h-64 border-2 border-gray-300 rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 overflow-auto">


                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                        <svg class="w-16 h-16 mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12">
                            </path>
                        </svg>
                        <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">Click to upload</span> or drag
                            and drop</p>
                        <p class="text-xs text-gray-500">JPG, PNG, PDF (MAX. 10MB)</p>
                    </div>
                    <img id="first-license-preview"
                        class="hidden absolute inset-0 w-full h-full object-cover rounded-lg z-0" />
                    <button id="remove-first-image"
                        class="hidden absolute top-2 right-2 bg-red-500 text-white rounded-full px-3 py-1 z-10">
                        <span class="text-2xl font-bold text-white">&times;</span>
                    </button>
                </label>

                <input type="file" name="license[]" id="license-upload" multiple class="hidden"
                    accept="image/*,application/pdf" />

                <div id="license-preview" class="mt-4 space-y-4 overflow-auto"></div>

                <p class="text-[16px] text-[#000000] font-semibold  mt-2"><span
                        class="text-[16px] text-primary font-medium">Note:</span> Please upload both sides of your
                    Driving License.</p>

                <button type="button"
                    class="next-btn w-full sm:w-auto sm:float-right bg-primary text-white font-bold py-3 px-8 rounded-lg mt-8 hover:bg-blue-700 transition-colors">
                    Register
                </button>
            </div>




            <!-- Step 5: Success -->
            {{-- <div class="form-step hidden" data-step="5">
                <div class="text-center py-12">
                    <!-- ... success icon and text ... -->
                    <p class="text-lg text-gray-600">
                        Your registration is confirmed.<br />Thank you for joining us!
                    </p>

                    <!-- ADD data-redirect-url ATTRIBUTE HERE -->
                    <button type="button" id="start-over-btn" data-redirect-url="{{ route('home') }}"
                        class="w-full sm:w-auto bg-primary text-white font-bold py-3 px-8 rounded-lg mt-10 hover:bg-blue-700 transition-colors">
                        Let's Start
                    </button>
                </div>
            </div> --}}

            <div class="form-step hidden" data-step="5">
                <div class="text-center py-12">
                    <div
                        class="mx-auto w-24 h-24 mb-6 flex items-center justify-center bg-gray-100 rounded-full border-4 border-white shadow-lg">
                        <svg class="w-16 h-16 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                            </path>
                        </svg>
                    </div>
                    <h1 class="text-4xl font-bold text-[#000000] mb-3">Success!</h1>
                    <p class="text-lg text-gray-600">
                        Your registration is confirmed.<br />Thank you for joining us!
                    </p>
                    <button type="button" id="start-over-btn" data-redirect-url="{{ route('home') }}"
                        class="w-full sm:w-auto bg-primary text-white font-bold py-3 px-8 rounded-lg mt-10  transition-colors">
                        Let's Start
                    </button>
                </div>
            </div>
        </form>
    </div>
    @push('scripts')

    <script src="{{ asset('assets/js/custom/register.js') }}"></script>
    @endpush
</x-guest-layout>