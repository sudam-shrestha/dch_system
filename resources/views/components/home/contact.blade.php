<section id="contact" class="relative bg-white selection:bg-[var(--primary)] selection:text-white my-5 md:my-10 md:py-5 mx-3 md:mx-5">
  <div class="mx-auto max-w-2xl text-center">
    <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">Contact<span class="text-primary"> Us</span></h2>
    <p class="mt-2 text-lg leading-8 text-gray-600">
      Have a question or want to work together? Fill out the form below and we'll get back to you as soon as possible.
    </p>
  </div>

  <form id="contact-form" action="{{ route('contact-us') }}" method="POST" class="mx-auto mt-16 max-w-2xl shadow-md rounded-lg px-6 py-6 sm:mt-10">
    @csrf

    <div class="grid grid-cols-1 gap-x-8 gap-y-2 sm:grid-cols-2">
      <!-- First Name -->
      <div>
        <label for="first-name" class="block text-sm font-semibold leading-6 text-gray-900">First name <span class="text-red-500">*</span></label>
        <div class="mt-2.5">
          <input type="text"  name="first_name" id="first-name" autocomplete="given-name" class="block w-full rounded-md border-0 px-3.5 py-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary sm:text-sm sm:leading-6">
          <div class="min-h-[15px] mt-2">
            <p class="error-message text-red-500 text-sm hidden" id="first_name-error"></p>
            @error('first_name')
              <p class="error-message text-red-500 text-sm">{{ $message }}</p>
            @enderror
          </div>
        </div>
      </div>

      <!-- Last Name -->
      <div>
        <label for="last-name" class="block text-sm font-semibold leading-6 text-gray-900">Last name <span class="text-red-500">*</span></label>
        <div class="mt-2.5">
          <input type="text" name="last_name" id="last-name" autocomplete="family-name" class="block w-full rounded-md border-0 px-3.5 py-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary sm:text-sm sm:leading-6">
          <div class="min-h-[15px] mt-2">
            <p class="error-message text-red-500 text-sm hidden" id="last_name-error"></p>
            @error('last_name')
              <p class="error-message text-red-500 text-sm">{{ $message }}</p>
            @enderror
          </div>
        </div>
      </div>

      <!-- Email -->
      <div class="sm:col-span-2">
        <label for="email" class="block text-sm font-semibold leading-6 text-gray-900">Email <span class="text-red-500">*</span></label>
        <div class="mt-2.5">
          <input type="email" name="email" id="email" autocomplete="email" class="block w-full rounded-md border-0 px-3.5 py-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary sm:text-sm sm:leading-6">
          <div class="min-h-[15px] mt-2">
            <p class="error-message text-red-500 text-sm hidden" id="email-error"></p>
            @error('email')
              <p class="error-message text-red-500 text-sm">{{ $message }}</p>
            @enderror
          </div>
        </div>
      </div>

      <!-- Message -->
      <div class="sm:col-span-2">
        <label for="message" class="block text-sm font-semibold leading-6 text-gray-900">Message <span class="text-red-500">*</span></label>
        <div class="mt-2.5">
          <textarea name="message" id="message" rows="4" class="block w-full rounded-md border-0 px-3.5 py-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary sm:text-sm sm:leading-6"></textarea>
          <div class="min-h-[15px] mt-2">
            <p class="error-message text-red-500 text-sm hidden" id="message-error"></p>
            @error('message')
              <p class="error-message text-red-500 text-sm">{{ $message }}</p>
            @enderror
          </div>
        </div>
      </div>
    </div>

    <div class="mt-10 relative">
      <button type="submit" class="block w-full rounded-md bg-primary px-3.5 py-2.5 text-center text-sm font-semibold text-white shadow-sm hover:bg-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary relative" id="submit-button">
        <span id="button-text">Send Message</span>
        <div id="form-loader" class="hidden absolute inset-0 flex items-center justify-center">
          <div class="animate-spin rounded-full w-6 h-6 border-t-2 border-b-2 border-white"></div>
        </div>
      </button>
    </div>
    <div id="form-success" class="min-h-[15px] mt-4 text-center text-green-500 hidden"></div>
  </form>

  @push('scripts')
  <script>
    $(document).ready(function() {
      $('#contact-form').on('submit', function(event) {
        event.preventDefault(); // Prevent default form submission

        // Store current scroll position
        const scrollPosition = $(window).scrollTop();

        // Show loader, hide button text, and disable button
        $('#form-loader').removeClass('hidden');
        $('#button-text').addClass('invisible');
        $('#submit-button').prop('disabled', true);

        // Clear previous messages
        $('.error-message').addClass('hidden').text('');
        $('#form-success').addClass('hidden').text('');

        // Collect form data
        const formData = $(this).serialize();

        // Perform AJAX submission
        $.ajax({
          url: $(this).attr('action'),
          method: 'POST',
          data: formData,
          success: function(response) {
            // Clear form and error messages
            $('.error-message').addClass('hidden').text('');
            $('#contact-form')[0].reset();

            // Trigger flash message using Alpine.js event
            const flashMessage = response.message || 'Message sent successfully!';
            window.dispatchEvent(new CustomEvent('show-flash-message', {
              detail: { type: 'success', message: flashMessage }
            }));

            // Restore scroll position
            $(window).scrollTop(scrollPosition);
          },
          error: function(xhr) {
            // Clear previous error messages
            $('.error-message').addClass('hidden').text('');

            // Log server response for debugging
            console.log('Server response:', xhr.responseJSON);

            // Handle errors
            if (xhr.responseJSON && xhr.responseJSON.errors) {
              // Display errors below respective fields
              $.each(xhr.responseJSON.errors, function(field, messages) {
                const errorField = `#${field.replace('.', '-')}-error`;
                if ($(errorField).length) {
                  $(errorField).removeClass('hidden').text(messages.join(' '));
                } else {
                  // Fallback: trigger flash message for general errors
                  window.dispatchEvent(new CustomEvent('show-flash-message', {
                    detail: { type: 'error', message: messages.join(' ') }
                  }));
                }
              });
            } else {
              // General error via flash message
              const errorMessage = xhr.responseJSON?.message || 'An error occurred. Please try again.';
              window.dispatchEvent(new CustomEvent('show-flash-message', {
                detail: { type: 'error', message: errorMessage }
              }));
            }
            // Restore scroll position
            $(window).scrollTop(scrollPosition);
          },
          complete: function() {
            // Hide loader, show button text, and re-enable button
            $('#form-loader').addClass('hidden');
            $('#button-text').removeClass('invisible');
            $('#submit-button').prop('disabled', false);
          }
        });
      });

      // Listen for flash message events
      window.addEventListener('show-flash-message', function(event) {
        const { type, message } = event.detail;
        const flashComponent = document.querySelector('[x-data="{ show: false, type: \'\', message: \'\' }"]');
        if (flashComponent) {
          const alpineInstance = Alpine.$data(flashComponent);
          alpineInstance.show = false; // Hide first to reset transition
          alpineInstance.type = type;
          alpineInstance.message = message;
          setTimeout(() => {
            alpineInstance.show = true;
            setTimeout(() => alpineInstance.show = false, 3000);
          }, 100);
        }
      });
    });
  </script>
  @endpush
</section>