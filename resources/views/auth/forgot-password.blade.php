<x-guest-layout>
    
    <form action="{{ route('password.email') }}" method="POST" id="forgotForm">
        @csrf
        <div class="text-center mb-4">
            <h1 class="text-[32px] font-bold  text-[#000000]">
                Welcome To Cab-Hiring
            </h1>
            <p class="text-[32px] font-bold !text-primary text-primary">
                Forgot Password
            </p>
        </div>
           <!-- Session Status -->
        <x-auth-session-status class="mb-4 text-[16px] " :status="session('status')" />
        <p class="text-[16px] text-[#000000] mb-3 text-start">
            {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password
        reset link that will allow you to choose a new one.') }}
        </p>
        <div class="space-y-5">

            <div class="relative">
                <label for="contact" class="font-bold text-[18px] text-[#000000]">Email</label>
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
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>
           

           
        </div>

        <button type="submit"
            class="email-reset-btn w-full bg-primary text-white font-bold py-3 px-4 rounded-lg mt-8  transition-colors">
            Email Password Reset Link
        </button>
      
    </form>
</x-guest-layout>