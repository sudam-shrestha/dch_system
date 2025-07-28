<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>
          <!-- Success Alert -->
                @if(Session::has('success-session'))
                <div x-data="{ show: true }" x-show="show"
                    class="relative bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    <span>{{ Session::get('success-session') }}</span>
                    <button @click="show = false"
                        class="absolute top-0 right-2 mt-2 ml-3 mb-2  mr-3 text-green-700 hover:text-green-900 text-lg font-bold">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            class="bi bi-x-lg" viewBox="0 0 16 16">
                            <path
                                d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z" />
                        </svg>
                    </button>
                </div>
                @endif

                <!-- Error Alert -->
                @if(Session::has('error-session'))
                <div x-data="{ show: true }" x-show="show"
                    class="relative bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <span>{{ Session::get('error-session') }}</span>
                    <button @click="show = false"
                        class="absolute top-0 -right-2 mt-2 mb-2  ml-3 mr-3 text-red-700 hover:text-red-900 text-lg font-bold">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            class="bi bi-x-lg" viewBox="0 0 16 16">
                            <path
                                d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z" />
                        </svg>
                    </button>
                </div>
                @endif
    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6" enctype="multipart/form-data">
        @csrf
        @method('patch')
         <div x-data="{photoName: null, photoPreview: null}" class="col-span-6 sm:col-span-4">
    <!-- Profile Photo File Input -->
    <input type="file" name="profile_picture" accept="image/*" id="profile_picture" class="hidden"
           x-ref="photo"
           @change="
               photoName = $refs.photo.files[0].name;
               const reader = new FileReader();
               reader.onload = (e) => {
                   photoPreview = e.target.result;
               };
               reader.readAsDataURL($refs.photo.files[0]);
           " />

    <x-input-label for="profile_picture" :value="__('Photo')" />

    <!-- Current Profile Photo -->
    <div class="mt-2" x-show="! photoPreview">
        <img src="{{ $user->profile_picture ? asset(Storage::url($user->profile_picture)) : 'https://via.placeholder.com/1200x600.png/EBF4FF/7F9CF5?text=Driver' }}" alt="{{ $user->name }}" class="rounded-full h-20 w-20 object-cover">
    </div>

    <!-- New Profile Photo Preview -->
    <div class="mt-2" x-show="photoPreview" style="display: none;">
        <span class="block rounded-full w-20 h-20 bg-cover bg-no-repeat bg-center"
              x-bind:style="'background-image: url(\'' + photoPreview + '\');'">
        </span>
    </div>

    <x-secondary-button class="mt-2 mr-2" type="button" @click.prevent="$refs.photo.click()">
        {{ __('Select A New Photo') }}
    </x-secondary-button>

    {{-- This correctly displays the error for the 'profile_picture' field --}}
    <x-input-error :messages="$errors->get('profile_picture')" class="mt-2" />
</div>

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>
    
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
