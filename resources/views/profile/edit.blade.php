<x-frontend-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-8 px-4 sm:px-0">Account Settings</h1>

            <div x-data="{ 
                    activeTab: sessionStorage.getItem('profileActiveTab') || 'profile',
                    setActiveTab(tab) {
                        this.activeTab = tab;
                        sessionStorage.setItem('profileActiveTab', tab);
                    }
                 }"
                 x-init="() => {
                    @if ($errors->updatePassword->any())
                        setActiveTab('password');
                    @endif
                    @if ($errors->userDeletion->any())
                        setActiveTab('delete');
                    @endif
                 }"
                 class="grid grid-cols-1 lg:grid-cols-4 gap-8">

                <!-- Left Column: Navigation Sidebar -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-lg shadow-md p-4 sticky top-8">
                        <nav class="space-y-1">
                            <button @click="setActiveTab('profile')" :class="{ 'bg-primary text-white': activeTab === 'profile', 'text-gray-600 hover:bg-gray-100 hover:text-gray-900': activeTab !== 'profile' }" class="w-full flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-md transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" /></svg>
                                <span>Profile Information</span>
                            </button>   
                            <button @click="setActiveTab('password')" :class="{ 'bg-primary text-white': activeTab === 'password', 'text-gray-600 hover:bg-gray-100 hover:text-gray-900': activeTab !== 'password' }" class="w-full flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-md transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 8a6 6 0 01-7.743 5.743L10 14l-1 1-1 1H6v2H2v-4l4.257-4.257A6 6 0 1118 8zm-6-4a1 1 0 100 2 2 2 0 012 2 1 1 0 102 0 4 4 0 00-4-4z" clip-rule="evenodd" /></svg>
                                <span>Update Password</span>
                            </button>
                            <button @click="setActiveTab('delete')" :class="{ 'bg-red-600 text-white': activeTab === 'delete', 'text-gray-600 hover:bg-gray-100 hover:text-gray-900': activeTab !== 'delete' }" class="w-full flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-md transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" /></svg>
                                <span>Delete Account</span>
                            </button>
                        </nav>
                    </div>
                </div>

                <!-- Right Column: Content Area -->
                <div class="lg:col-span-3">
                    <div class="space-y-6">
                        <div x-show="activeTab === 'profile'" x-cloak class="p-4 sm:p-8 bg-white shadow sm:rounded-lg"><div class="max-w-xl">@include('profile.partials.update-profile-information-form')</div></div>
                        <div x-show="activeTab === 'password'" x-cloak class="p-4 sm:p-8 bg-white shadow sm:rounded-lg"><div class="max-w-xl">@include('profile.partials.update-password-form')</div></div>
                        <div x-show="activeTab === 'delete'" x-cloak class="p-4 sm:p-8 bg-white shadow sm:rounded-lg"><div class="max-w-xl">@include('profile.partials.delete-user-form')</div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@push('scripts')
<script>
$(document).ready(function () {
    // Helper function to clear validation errors
    function clearErrors(form) {
        $(form).find('[id$="_error"]').html('');
    }

    // --- Profile Information Update ---
    $('#profile-update-form').on('submit', function (e) {
        e.preventDefault();
        var form = this;
        var formData = new FormData(form);
        var submitButton = $(form).find('button[type="submit"]');
        var originalButtonText = submitButton.html();

        $.ajax({
            url: $(form).attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: function () {
                clearErrors(form);
                submitButton.prop('disabled', true).html('Saving...');
            },
            success: function (response) {
                showToast('success', response.message || 'Profile updated successfully!');
                if (response.profile_picture) {
                    $('#profile-picture-display').attr('src', response.profile_picture);
                }
                $('#profile_picture').val(''); // Clear the file input

                 const event = new CustomEvent('profileUpdated', { 
                    detail: {
                        name: formData.get('name'),
                        profilePictureUrl: response.profile_picture
                    }
                });
                document.dispatchEvent(event);
                
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    var errors = xhr.responseJSON.errors;
                    $.each(errors, function (key, messages) {
                        $('#' + key + '_error').html(messages.join('<br>'));
                    });
                    showToast('error', errors[Object.keys(errors)[0]][0] || 'Please correct the errors in the form.');
                } else {
                    showToast('error', xhr.responseJSON.message || 'An error occurred.');
                }
            },
            complete: function () {
                submitButton.prop('disabled', false).html(originalButtonText);
            }
        });
    });

      // --- Password Update --- (ROBUST AND CORRECTED VERSION)
    $('#password-update-form').on('submit', function (e) {
        // 1. Prevent the default form submission (page reload)
        console.log('Password form submit handler triggered');
        e.preventDefault();

        var form = this;
        var formData = new FormData(form);
        var submitButton = $(form).find('button[type="submit"]');
        var originalButtonText = submitButton.html();

        // 2. Add the PUT method for Laravel's routing. This is crucial.
        formData.append('_method', 'PUT');

        $.ajax({
            url: $(form).attr('action'),
            // 3. The HTTP method must be POST for FormData to work with method spoofing.
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // Add CSRF token
    },
            beforeSend: function () {
                // Clear any previous errors to avoid confusion
                $(form).find('[id$="_error"]').html('');
                // Provide user feedback (loading state)
                submitButton.prop('disabled', true).html('Saving...');
            },
            success: function (response) {
                // Reset the form fields on success
                $(form)[0].reset();
                // Show a success toast
                showToast('success', response.message || 'Password updated successfully!');
            },
            error: function (xhr) {
                // Check if it's a validation error
                if (xhr.status === 422) {
                    var errors = xhr.responseJSON.errors;
                    
                    // 4. Correctly map Laravel's validation keys to the element IDs
                    // Laravel key: 'current_password' -> Element ID: 'current_password_error'
                    // Laravel key: 'password' -> Element ID: 'password_error'
                    if (errors.current_password) {
                        $('#current_password_error').html(errors.current_password.join('<br>'));
                    }
                    if (errors.password) {
                        $('#password_error').html(errors.password.join('<br>'));
                    }
                    // The password confirmation error is part of the 'password' key message
                    // so no separate check is needed for 'password_confirmation'.

                    showToast('error', 'Please correct the errors in the form.');
                } else {
                    // Handle other server errors (500, 403, etc.)
                    showToast('error', xhr.responseJSON.message || 'An error occurred while updating the password.');
                }
            },
            complete: function () {
                // Always re-enable the button after the request is complete
                submitButton.prop('disabled', false).html(originalButtonText);
            }
        });
    });

    // --- Account Deletion ---
    $('#delete-account-form').on('submit', function(e) {
        e.preventDefault();
        var form = this;
        var formData = new FormData(form);
        var submitButton = $(form).find('button[type="submit"]');
        var originalButtonText = submitButton.html();

        $.ajax({
            url: $(form).attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: function () {
                clearErrors(form);
                submitButton.prop('disabled', true).html('Deleting...');
            },
            success: function (response) {
                showToast('success', response.message || 'Account deleted successfully.');
                // Redirect after a short delay to allow user to see the toast
                setTimeout(function() {
                    window.location.href = '/';
                }, 2000);
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                     var errors = xhr.responseJSON.errors;
                     $.each(errors, function (key, messages) {
                        $('#delete_' + key + '_error').html(messages.join('<br>'));
                    });
                    showToast('error', 'Please enter your correct password.');
                } else {
                    showToast('error', xhr.responseJSON.message || 'An error occurred.');
                }
            },
            complete: function() {
                 submitButton.prop('disabled', false).html(originalButtonText);
            }
        });
    });

});
</script>
@endpush
</x-frontend-layout>