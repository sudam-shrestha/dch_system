<x-frontend-layout>
    <x-flash-message position="top-right" />
    <button id="test-toast-button" class="mt-4 bg-yellow-500 text-white py-2 px-4 rounded">
        Test Toast
    </button>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('assets/js/jquery.js') }}"></script>
    <script>
        // Poll for flash message component initialization
        function waitForFlashMessage(callback) {
            let attempts = 0;
            const maxAttempts = 50; // 5 seconds at 100ms intervals
            const interval = 100;

            function checkFlashMessage() {
                const flashMessage = document.getElementById('flash-message');
                if (flashMessage && flashMessage.__x) {
                    console.log('Flash message component found and initialized (polling)');
                    callback(flashMessage);
                } else {
                    attempts++;
                    if (attempts < maxAttempts) {
                        console.log('Waiting for flash message component (attempt ' + attempts + ')');
                        setTimeout(checkFlashMessage, interval);
                    } else {
                        console.log('Flash message component not initialized after max attempts');
                        callback(null);
                    }
                }
            }
            checkFlashMessage();
        }

        $(document).ready(function () {
            console.log('Test page loaded');
            waitForFlashMessage((flashMessage) => {
                if (flashMessage) {
                    console.log('Flash message component found on test page');
                } else {
                    console.log('Flash message component not found on test page', {
                        element: document.getElementById('flash-message'),
                        hasAlpine: document.getElementById('flash-message') ? !!document.getElementById('flash-message').__x : false
                    });
                }

                $('#test-toast-button').on('click', function () {
                    console.log('Testing toast manually');
                    window.dispatchEvent(new CustomEvent('show-toast', {
                        detail: { type: 'success', message: 'This is a test toast!' }
                    }));

                    waitForFlashMessage((flashMessage) => {
                        if (flashMessage) {
                            console.log('Manually updating flash message component (test button)');
                            flashMessage.__x.$data.message = 'This is a test toast!';
                            flashMessage.__x.$data.type = 'success';
                            flashMessage.__x.$data.show = true;
                            setTimeout(() => {
                                if (flashMessage.__x) {
                                    flashMessage.__x.$data.show = false;
                                }
                            }, 5000);
                        } else {
                            console.log('Using SweetAlert2 fallback for test button');
                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: 'success',
                                title: 'This is a test toast!',
                                showConfirmButton: false,
                                timer: 3000,
                                timerProgressBar: true
                            });
                        }
                    });
                });
            });
        });
    </script>
    @endpush
</x-frontend-layout>