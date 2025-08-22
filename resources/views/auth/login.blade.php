<x-guest-layout>
    <form action="{{ route('login') }}" method="POST" id="loginForm" class="relative">
        @csrf
        <div class="text-center mb-4">
            <h1 class="text-[32px] font-bold text-[#000000]">
                Welcome To Cab-Hiring
            </h1>
            <p class="text-[32px] font-bold !text-primary text-primary">
                Sign in Now!
            </p>
        </div>

        <x-auth-session-status class="mb-4 text-[16px]" :status="session('status')" />

        <p class="text-[16px] text-[#000000] mb-2 text-start">
            Enter your details to Sign in
        </p>
        <div class="space-y-4">
            <!-- Email -->
            <div class="relative">
                <label for="email" class="font-bold text-[18px] text-[#000000]">Email</label>
                <div class="relative mt-1">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                        <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                            fill="currentColor">
                            <path
                                d="M3 4a2 2 0 0 0-2 2v1.161l8.441 4.221a1.25 1.25 0 0 0 1.118 0L19 7.162V6a2 2 0 0 0-2-2H3Z" />
                            <path
                                d="M19 8.839l-7.77 3.885a2.75 2.75 0 0 1-2.46 0L1 8.839V14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V8.839Z" />
                        </svg>
                    </span>
                    <input type="email" id="email" name="email"
                        class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[var(--primary)] transition duration-300 ease-in-out"
                        placeholder="name@email.com" value="{{ old('email') }}" />
                </div>
                <div class="min-h-[3px] mt-1">
                    <p class="error-message text-red-500 text-sm" id="email-error"></p>
                    <x-input-error :messages="$errors->get('email')" class="text-red-500 text-sm" />
                </div>
            </div>

            <!-- Password -->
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
                        class="w-full pl-10 pr-10 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[var(--primary)] transition duration-300 ease-in-out"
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
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                            class="bi bi-eye-slash text-gray-400 w-5 h-5 hidden" viewBox="0 0 16 16"
                            stroke="currentColor" stroke-width="0.5" stroke-linecap="round" stroke-linejoin="round">
                            <path
                                d="M13.359 11.238C15.06 9.72 16 8 16 8s-3-5.5-8-5.5a7.028 7.028 0 0 0-2.79.588l.77.771A5.944 5.944 0 0 1 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13 13 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755-.211.135-.52.165-.756.165l.669.669zM2.64 4.762l-.669-.669A7.028 7.028 0 0 0 0 8s3 5.5 8 5.5a7.028 7.028 0 0 0 2.79-.588l-.77-.771A5.944 5.944 0 0 1 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13 13 0 0 1 1.172 8c.058-.087.122-.183.195-.288.335-.48.83-1.12 1.465-1.755.211-.135.52-.165.756-.165zM1.5 1.5l13 13" />
                            <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5z" />
                        </svg>
                    </button>
                </div>
                <div class="min-h-[3px] mt-1">
                    <p class="error-message text-red-500 text-sm" id="password-error"></p>
                    <x-input-error :messages="$errors->get('password')" class="text-red-500 text-sm" />
                </div>
            </div>

            <!-- reCAPTCHA -->
            <div class="relative">
               
                @if(config('services.recaptcha.secret_key'))
                    <div class="relative mt-1">
                    <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"
                        data-callback="onRecaptchaSuccess" data-expired-callback="onRecaptchaExpired"></div>
                    <div class="min-h-[3px] mt-1">
                        <p class="error-message text-red-500 text-sm" id="g-recaptcha-response-error"></p>
                        <x-input-error :messages="$errors->get('g-recaptcha-response')" class="text-red-500 text-sm" />
                    </div>
                </div>
                @endif
            </div>

            <!-- Remember Me and Forgot Password -->
            <div class="flex justify-between items-center mx-1">
                <div class="flex items-center">
                    <input id="remember-me" type="checkbox" value="1" name="remember"
                        class="h-4 w-4 cursor-pointer text-primary focus:ring-[var(--primary)] border-gray-600 hover:border-gray-900 rounded ring-1 ring-gray-600 transition duration-300 ease-in-out" />
                    <label for="remember-me"
                        class="ml-2 block text-sm font-normal text-gray-600 cursor-pointer hover:text-gray-900">Remember
                        me</label>
                </div>
                @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none"
                    href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
                @endif
            </div>
        </div>

        <!-- Submit Button with Loader -->
        <div class="relative mt-8">
            <button type="submit"
                class="login-btn w-full bg-primary text-white font-bold py-3 px-4 rounded-lg transition-colors relative"
                id="submit-button">
                <span id="button-text">Login</span>
                <div id="form-loader" class="hidden absolute inset-0 flex items-center justify-center">
                    <div class="animate-spin rounded-full w-6 h-6 border-t-2 border-b-2 border-white"></div>
                </div>
            </button>
        </div>

        <div class="text-center mt-4">
            <p class="text-[18px] text-[#000000]">
                Don't have an account?
                <a href="{{ route('register') }}" class="font-medium text-primary">Register</a>
            </p>
        </div>
        <div class="flex items-center my-6">
            <div class="flex-grow border-t border-gray-300"></div>
            <span class="flex-shrink mx-4 text-[15px] text-[#000000] font-semibold">Or Sign in with</span>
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
    </form>

    @push('scripts')
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <script>
        // reCAPTCHA callbacks
        function onRecaptchaSuccess(token) {
            // Clear any previous reCAPTCHA errors
            $('#g-recaptcha-response-error').addClass('hidden').text('');
        }

        function onRecaptchaExpired() {
            // Show expiration error via flash message
            window.dispatchEvent(new CustomEvent('show-flash-message', {
                detail: { type: 'error', message: 'reCAPTCHA verification expired. Please try again.' }
            }));
            $('#g-recaptcha-response-error').addClass('hidden').text('');
        }
        $(document).ready(function() {
       
        // Form submission with AJAX
        $('#loginForm').on('submit', function(event) {
            event.preventDefault(); // Prevent default form submission

            const scrollPosition = $(window).scrollTop();

            // Show loader and disable button
            $('#form-loader').removeClass('hidden');
            $('#button-text').addClass('invisible');
            $('#submit-button').prop('disabled', true);

            // Clear previous errors
            $('.error-message').addClass('hidden').text('');

            const formData = $(this).serialize();

            // Perform AJAX submission
            $.ajax({
                url: $(this).attr('action'),
                method: 'POST',
                data: formData,
                success: function(response) {
                    // Clear all error messages on success
                    $('.error-message').addClass('hidden').text('');
                    // Show success message via flash message
                    window.dispatchEvent(new CustomEvent('show-flash-message', {
                        detail: { type: 'success', message: response.message || 'Login successful!' }
                    }));
                    // Redirect to intended URL or home
                    setTimeout(() => {
                        window.location.href = response.redirect || '{{ route('home') }}';
                    }, 1000); // Delay to show flash message
                },
error: function(xhr) {
    // Log server response for debugging
    console.log('Server response:', xhr.responseJSON);

    // Reset reCAPTCHA regardless of the error type
    grecaptcha.reset();

    if (xhr.responseJSON) {
        const response = xhr.responseJSON;

        // A) Handle the "Invalid Credentials" case specifically with a toast
        if (response.message && response.message.includes('These credentials do not match')) {
            window.dispatchEvent(new CustomEvent('show-flash-message', {
                detail: { type: 'error', message: response.message }
            }));
        }

        // B) Handle all other field-level validation errors (including reCAPTCHA)
        if (response.errors) {
            $.each(response.errors, function(field, messages) {
                // Construct the ID for the error message element
                const errorFieldId = `#${field.replace(/[\.\[\]]/g, '-')}-error`;
                const $errorField = $(errorFieldId);
                
                // If a dedicated placeholder for the error exists, use it.
                // This will now correctly find #g-recaptcha-response-error
                if ($errorField.length) {
                    $errorField.removeClass('hidden').text(messages.join(' '));
                } else {
                    // Fallback to a toast if a dedicated error field isn't found
                    // This is good for unexpected errors.
                    window.dispatchEvent(new CustomEvent('show-flash-message', {
                        detail: { type: 'error', message: messages.join(' ') }
                    }));
                }
            });
        }
    } else {
        // Fallback for non-JSON errors or network issues
        window.dispatchEvent(new CustomEvent('show-flash-message', {
            detail: { type: 'error', message: 'An unexpected error occurred. Please try again.' }
        }));
    }
    
    // Restore scroll position
    $(window).scrollTop(scrollPosition);
},
                complete: function() {
                    // Hide loader and re-enable button
                    $('#form-loader').addClass('hidden');
                    $('#button-text').removeClass('invisible');
                    $('#submit-button').prop('disabled', false);
                }
            });
        });

        
    });
    </script>
    @endpush
</x-guest-layout>