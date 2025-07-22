<section class="bg-primary-footer text-white relative overflow-hidden "
 
>

 <img src="{{ asset('images/front-car1.png') }}"
         alt="Car"
        
         class="absolute  bottom-[-90px] right-[0px] w-auto max-w-none opacity-20 pointer-events-none select-none pt-3" />
    <div class="container mx-auto px-6 py-16 ">
        <div class="grid grid-cols-1 gap-y-12 md:grid-cols-5 md:gap-x-8">
            
            <div class="text-center md:col-span-2 md:text-left">
                <div class="flex justify-center md:justify-start mb-4">
                    <img src="{{ asset('icons/footer_icon_1.png') }}" alt="Logo">
                </div>
                <p class="text-gray-200 max-w-sm mx-auto md:mx-0">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna.
                </p>
            </div>

            <!-- Links Wrapper: 2-col on mobile, becomes part of main grid on md+ -->
            <div class="grid grid-cols-2 gap-8 text-center md:col-span-2 md:contents">
                <div class="md:text-left">
                    <h3 class="font-bold text-lg tracking-wider uppercase whitespace-nowrap">Quick Links</h3>
                    <div class="flex flex-col gap-3 mt-4 text-gray-200">
                        <a href="#" class="hover:text-white">Find Cars</a>
                        <a href="#" class="hover:text-white">Find Drivers</a>
                        <a href="#" class="hover:text-white">Book a Ride</a>
                        <a href="{{ route('about-us') }}" class="hover:text-white">How It Works</a>
                    </div>
                </div>

                <div class="md:text-left">
                    <h3 class="font-bold text-lg tracking-wider uppercase">Company</h3>
                    <div class="flex flex-col gap-3 mt-4 text-gray-200">
                        <a href="#" class="hover:text-white">FAQ's</a>
                        <a href="{{ route('about-us') }}" class="hover:text-white">About Us</a>
                        <a href="#" class="hover:text-white">Careers</a>
                        <a href="#" class="hover:text-white">Contact Us</a>
                    </div>
                </div>
            </div>

            <div class="text-center md:col-span-1 md:text-left">
                <h3 class="font-bold text-lg tracking-wider uppercase">Get In Touch</h3>
                <div class="flex flex-col items-center md:items-start gap-4 mt-4 text-gray-200">
                    <div class="flex items-center gap-2">
                        <img src="{{ asset('icons/telephone.png') }}" alt="Phone Icon" class="w-5 h-5 flex-shrink-0">
                        <p>025-123456 | 98325678</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <img src="{{ asset('icons/email_3x.png') }}" alt="Email Icon" class="w-5 h-5 flex-shrink-0">
                        <p>hirecab.app@gmail.com</p>
                    </div>
                    <div class="flex gap-3 justify-center md:justify-start mt-2">
                        <a href="#"><img src="{{ asset('images/image 22.png') }}" alt="App Store" class="h-10"></a>
                        <a href="#"><img src="{{ asset('images/image 23.png') }}" alt="Google Play" class="h-10"></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="container mx-auto px-6">
        <hr class="border-t border-gray-100">
    </div>

    <div class="container mx-auto px-6 py-6 text-sm text-gray-200">
        <div class="flex flex-col-reverse items-center gap-4 md:flex-row md:justify-between whitespace-nowrap">
            <p class="text-center md:text-left ">Copyright © Cab Hire 2025. All Rights Reserved.</p>
            <div class="flex  justify-center items-center gap-x-4 gap-y-2 ">
                <a href="#" class="hover:text-white">Privacy Policy</a>
                <a href="#" class="hover:text-white">Cookie Policy</a>
                <a href="#" class="hover:text-white">Terms & conditions</a>
            </div>
        </div>
    </div>
  <div class="absolute w-64 h-64 rounded-full border-[20px] border-white -bottom-40 -left-40"></div>


</section>