<section id="contact" class="relative bg-white selection:bg-[var(--primary)] selection:text-white my-5 md:my-10 md:py-5 mx-3 md:mx-5">
  <!-- This is a decorative background element using absolute positioning and clip-path -->
 
  
  <div class="mx-auto max-w-2xl text-center">
    <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">Contact<span class="text-primary"> Us</span></h2>
    <p class="mt-2 text-lg leading-8 text-gray-600">
      Have a question or want to work together? Fill out the form below and we'll get back to you as soon as possible.
    </p>
  </div>
  
  <form action="{{ route('contact-us') }}" method="POST" class="mx-auto mt-16 max-w-2xl shadow-md rounded-lg px-6 py-8 sm:mt-10">
    @csrf 
    
    <div class="grid grid-cols-1 gap-x-8 gap-y-6 sm:grid-cols-2">
      <!-- First Name -->
      <div>
        <label for="first-name" class="block text-sm font-semibold leading-6 text-gray-900">First name</label>
        <div class="mt-2.5">
          <input type="text" name="first_name" id="first-name" autocomplete="given-name" class="block w-full rounded-md border-0 px-3.5 py-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary sm:text-sm sm:leading-6">
          @error('first_name')
            <p class="error-message text-red-500 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>
      </div>
      
      <!-- Last Name -->
      <div>
        <label for="last-name" class="block text-sm font-semibold leading-6 text-gray-900">Last name</label>
        <div class="mt-2.5">
          <input type="text" name="last_name" id="last-name" autocomplete="family-name" class="block w-full rounded-md border-0 px-3.5 py-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary sm:text-sm sm:leading-6">
           @error('last_name')
            <p class="error-message text-red-500 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>
      </div>
      
      <!-- Email -->
      <div class="sm:col-span-2">
        <label for="email" class="block text-sm font-semibold leading-6 text-gray-900">Email</label>
        <div class="mt-2.5">
          <input type="email" name="email" id="email" autocomplete="email" class="block w-full rounded-md border-0 px-3.5 py-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary sm:text-sm sm:leading-6">
           @error('email')
            <p class="error-message text-red-500 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>
      </div>
      
     

      <!-- Message -->
      <div class="sm:col-span-2">
        <label for="message" class="block text-sm font-semibold leading-6 text-gray-900">Message</label>
        <div class="mt-2.5">
          <textarea name="message" id="message" rows="4" class="block w-full rounded-md border-0 px-3.5 py-2 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary sm:text-sm sm:leading-6"></textarea>
           @error('message')
            <p class="error-message text-red-500 text-sm mt-1">{{ $message }}</p>
          @enderror
        </div>
      </div>
    </div>
    
    <div class="mt-10">
      <button type="submit" class="block w-full rounded-md bg-primary px-3.5 py-2.5 text-center text-sm font-semibold text-white shadow-sm hover:bg-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
        Send Message
      </button>
    </div>
  </form>
</section>