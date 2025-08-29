<header x-data="{ sidebarOpen: false, scrolled: false, showProfileMenu: false, sidebarProfileMenu: false }"
    x-init="window.addEventListener('scroll', () => scrolled = window.scrollY > 0);" :class="{ 'shadow-md': scrolled }"
    class="bg-white sticky top-0 z-[9999] transition duration-300 ease-in-out w-full">
    <nav>
        <div class="container !max-w-[1145px] w-full flex justify-between md:grid grid-cols-4 h-[81px] py-5 gap-2 items-center">
            <a href="{{ route('home') }}"
                class="col-span-1 text-[1.3rem] font-bold md:text-2xl text-primary whitespace-nowrap">
                Cab Hiring System
            </a>
            <div
                class="hidden navigation-menu md:flex overflow-x-auto scrollbar-hide md:items-center whitespace-nowrap gap-[29px] col-span-2">
                <a href="{{ route('home') }}" class="{{ Route::is('home') ? 'text-primary' : '' }}">Home</a>
                <a href="{{ route('cars.index') }}" class="{{ Route::is('cars.index') ? 'text-primary' : '' }}">List of vehicles</a>
                <a href="{{ route('drivers.index') }}" class="{{ Route::is('drivers.index') ? 'text-primary' : '' }}">List of Drivers</a>
                <a href="{{ route('about-us') }}" class="{{ Route::is('about-us') ? 'text-primary' : '' }}">How it works</a>
                <a href="{{ route('terms') }}" class="{{ Route::is('terms') ? 'text-primary' : '' }}">Terms and Conditions</a>
                <a href="{{ route('privacy-policy') }}"
                    class="{{ Route::is('privacy-policy') ? 'text-primary' : '' }}">Privacy Policy</a>
            </div>
            <div class="col-span-1 relative hidden md:flex justify-end items-center md:pl-14 gap-1 md:gap-4">
                @auth
                <i class="fa-regular fa-bell text-md md:text-xl"></i>
                <div class="w-[2px] h-9 bg-primary"></div>
                <button class="flex items-center gap-2 w-full whitespace-nowrap"
                    @click="showProfileMenu = !showProfileMenu">
                    <img id="header-profile-picture" class="w-[40px] h-[40px] rounded-full"
                        src="{{ auth()->user()->profile_picture ? Storage::url(auth()->user()->profile_picture) : asset('images/default-avatar.webp') }}"
                        alt="user-image">
                    <h2 id="header-user-name" class="font-normal text-[16px]">{{ auth()->user()->name }}</h2>
                </button>
                @else
                <x-main-button href="{{ route('login') }}" class="!w-[200px] !gap-2 !whitespace-nowrap">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor"
                        class="bi bi-box-arrow-in-right" viewBox="0 0 16 16">
                        <path fill-rule="evenodd"
                            d="M6 3.5a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v9a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-2a.5.5 0 0 0-1 0v2A1.5 1.5 0 0 0 6.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-9A1.5 1.5 0 0 0 14.5 2h-8A1.5 1.5 0 0 0 5 3.5v2a.5.5 0 0 0 1 0z" />
                        <path fill-rule="evenodd"
                            d="M11.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5H1.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708z" />
                    </svg>
                    <h3 class="font-medium">Login</h3>
                </x-main-button>
                <x-main-button href="{{ route('register') }}" class="!w-[200px] !gap-2 !whitespace-nowrap">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor"
                        class="bi bi-person-add font-semibold" viewBox="0 0 16 16">
                        <path
                            d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7m.5-5v1h1a.5.5 0 0 1 0 1h-1v1a.5.5 0 0 1-1 0v-1h-1a.5.5 0 0 1 0-1h1v-1a.5.5 0 0 1 1 0m-2-6a3 3 0 1 1-6 0 3 3 0 0 1 6 0M8 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4" />
                        <path
                            d="M8.256 14a4.5 4.5 0 0 1-.229-1.004H3c.001-.246.154-.986.832-1.664C4.484 10.68 5.711 10 8 10q.39 0 .74.025c.226-.341.496-.65.804-.918Q8.844 9.002 8 9c-5 0-6 3-6 4s1 1 1 1z" />
                    </svg>
                    <p class="inline-block font-medium">Register</p>
                </x-main-button>
                @endauth

                <!-- Profile Dropdown -->
                <div class="relative">
                    <div @click.outside="showProfileMenu = false" x-show="showProfileMenu"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="transform opacity-0 scale-95"
                        x-transition:enter-end="transform opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-75"
                        x-transition:leave-start="transform opacity-100 scale-100"
                        x-transition:leave-end="transform opacity-0 scale-95"
                        class="absolute -right-16 top-3 mt-2 w-40 rounded-md shadow-lg py-1 bg-white"
                        style="display: none;">
                        @auth
                        @if(Auth::user()->role != 'driver' && Auth::user()->role != 'car_owner')
                        <a href="{{ route('my-dashboard.main') }}"
                            class="flex gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">
                            <div class="flex gap-2 justify-center items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                </svg>
                                <h4 class="font-semibold">Dashboard</h4>
                            </div>
                        </a>
                        <a href="{{ route('profile.edit') }}"
                            class="flex gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">
                            <div class="flex gap-2 justify-center items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                </svg>
                                <h4 class="font-semibold">My Profile</h4>
                            </div>
                        </a>
                        @endif
                        <form id="user-logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                            @csrf
                        </form>
                        <a href="#"
                            onclick="event.preventDefault(); document.querySelector('#user-logout-form').submit();"
                            class="flex px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">
                            <div class="flex gap-2 justify-center items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                                </svg>
                                <h3 class="font-semibold">Logout</h3>
                            </div>
                        </a>
                        @else
                        <a href="{{ route('login') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                            role="menuitem">Sign in</a>
                        <a href="{{ route('register') }}"
                            class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">Sign up</a>
                        @endauth
                    </div>
                </div>
                <!-- End Profile Dropdown -->
            </div>
            <!-- Mobile Sidebar btn -->
            <div @click="sidebarOpen = true"
                class="flex justify-end md:hidden cursor-pointer px-3 ml-20 py-2 bg-primary text-white rounded hover:bg-indigo-700 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </div>
            <!-- End Mobile Sidebar btn -->

            <!-- Sidebar -->
            <div class="relative min-h-screen" :class="{ 'block': sidebarOpen, 'hidden': !sidebarOpen }">
                <div class="fixed inset-y-0 right-0 w-60 sm:w-80 bg-white text-black transform transition-transform duration-300 ease-in-out z-50 overflow-y-auto"
                    :class="{ 'translate-x-full': !sidebarOpen, 'translate-x-0': sidebarOpen }" x-cloak>
                    <div class="p-4 border-b border-gray-200 flex justify-between items-center">
                        <h2 class="font-bold text-lg text-primary">🚕 Cab Hire App</h2>
                        <button @click="sidebarOpen = false" class="text-black hover:text-primary">
                            ✕
                        </button>
                    </div>

                    <nav class="p-4 space-y-2">
                        <!-- Profile Section -->
                        <div x-data="{ open: false }">
                            @auth
                            <button @click="open = !open"
                                class="w-full flex justify-between items-center px-2 py-3 hover:bg-blue-50 rounded text-base font-semibold">
                                <div class="flex items-center gap-2">
                                    <img class="w-[32px] h-[32px] rounded-full"
                                        src="{{ auth()->user()->profile_picture ? Storage::url(auth()->user()->profile_picture) : asset('images/default-avatar.webp') }}"
                                        alt="user-image">
                                    <span>{{ auth()->user()->name }}</span>
                                </div>
                                <svg :class="{ 'rotate-90': open }" class="h-4 w-4 transition-transform" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                            <div x-show="open" class="ml-4 mt-1 space-y-1 border-l-2 border-[var(--primary)]"
                                x-transition>
                                @if(Auth::user()->role != 'driver' && Auth::user()->role != 'car_owner')
                                <a href="{{ route('my-dashboard.main') }}"
                                    class="flex gap-2 px-2 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                    </svg>
                                    <span>Dashboard</span>
                                </a>
                                <a href="{{ route('profile.edit') }}"
                                    class="flex gap-2 px-2 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                    </svg>
                                    <span>My Profile</span>
                                </a>
                                @endif
                                <form id="sidebar-logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                                    @csrf
                                </form>
                                <a href="#"
                                    onclick="event.preventDefault(); document.querySelector('#sidebar-logout-form').submit();"
                                    class="flex gap-2 px-2 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                                    </svg>
                                    <span>Logout</span>
                                </a>
                            </div>
                            @else
                            <div class="px-2 py-3 space-y-2">
                                <a href="{{ route('login') }}"
                                    class="flex gap-2 px-2 py-2 text-sm text-gray-700 hover:bg-blue-50 rounded">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor"
                                        class="bi bi-box-arrow-in-right" viewBox="0 0 16 16">
                                        <path fill-rule="evenodd"
                                            d="M6 3.5a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v9a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-2a.5.5 0 0 0-1 0v2A1.5 1.5 0 0 0 6.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-9A1.5 1.5 0 0 0 14.5 2h-8A1.5 1.5 0 0 0 5 3.5v2a.5.5 0 0 0 1 0z" />
                                        <path fill-rule="evenodd"
                                            d="M11.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5H1.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708z" />
                                    </svg>
                                    <span>Sign in</span>
                                </a>
                                <a href="{{ route('register') }}"
                                    class="flex gap-2 px-2 py-2 text-sm text-gray-700 hover:bg-blue-50 rounded">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor"
                                        class="bi bi-person-add" viewBox="0 0 16 16">
                                        <path
                                            d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7m.5-5v1h1a.5.5 0 0 1 0 1h-1v1a.5.5 0 0 1-1 0v-1h-1a.5.5 0 0 1 0-1h1v-1a.5.5 0 0 1 1 0m-2-6a3 3 0 1 1-6 0 3 3 0 0 1 6 0M8 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4" />
                                        <path
                                            d="M8.256 14a4.5 4.5 0 0 1-.229-1.004H3c.001-.246.154-.986.832-1.664C4.484 10.68 5.711 10 8 10q.39 0 .74.025c.226-.341.496-.65.804-.918Q8.844 9.002 8 9c-5 0-6 3-6 4s1 1 1 1z" />
                                    </svg>
                                    <span>Sign up</span>
                                </a>
                            </div>
                            @endauth
                        </div>

                        <!-- Main Navigation Links (Mirroring Desktop Navbar) -->
                        <a href="{{ route('home') }}"
                            class="block px-2 py-3 text-base font-semibold hover:bg-blue-50 rounded {{ Route::is('home') ? 'text-primary' : '' }}">Home</a>
                        <a href="{{ route('cars.index') }}"
                            class="block px-2 py-3 text-base font-semibold hover:bg-blue-50 rounded {{ Route::is('cars.index') ? 'text-primary' : '' }}">List of vehicles</a>
                        <a href="{{ route('drivers.index') }}"
                            class="block px-2 py-3 text-base font-semibold hover:bg-blue-50 rounded {{ Route::is('drivers.index') ? 'text-primary' : '' }}">List of Drivers</a>
                        <a href="{{ route('about-us') }}"
                            class="block px-2 py-3 text-base font-semibold hover:bg-blue-50 rounded {{ Route::is('about-us') ? 'text-primary' : '' }}">How it works</a>
                        <a href="{{ route('terms') }}"
                            class="block px-2 py-3 text-base font-semibold hover:bg-blue-50 rounded {{ Route::is('terms') ? 'text-primary' : '' }}">Terms and Conditions</a>
                        <a href="{{ route('privacy-policy') }}"
                            class="block px-2 py-3 text-base font-semibold hover:bg-blue-50 rounded {{ Route::is('privacy-policy') ? 'text-primary' : '' }}">Privacy Policy</a>

                        <!-- Book a Ride with Submenu -->
                        <div x-data="{ open: false }">
                            <button @click="open = !open"
                                class="w-full text-base flex justify-between items-center font-semibold px-2 py-3 hover:bg-blue-50 rounded">
                                <span>Book a Ride</span>
                                <svg :class="{ 'rotate-90': open }" class="h-4 w-4 transition-transform" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                            <div x-show="open" class="ml-4 mt-1 space-y-1 border-l-2 border-[var(--primary)]"
                                x-transition>
                                <a href="{{ route('drivers.index') }}" class="block text-sm hover:text-primary p-2">Driver Ride</a>
                                 <a href="{{ route('cars.index') }}" class="block text-sm hover:text-primary p-2">Vehicle Ride</a>
                       
                            </div>
                        </div>

                        <!-- Wallet with Submenu -->
                        {{-- <div x-data="{ open: false }">
                            <button @click="open = !open"
                                class="w-full flex justify-between items-center px-2 text-base font-semibold py-3 hover:bg-blue-50 rounded">
                                <span>Wallet</span>
                                <svg :class="{ 'rotate-90': open }" class="h-4 w-4 transition-transform" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                            <div x-show="open" class="ml-4 mt-1 space-y-1 border-l-2 border-[var(--primary)]"
                                x-transition>
                                <a href="#" class="block text-sm hover:text-primary p-2">View Balance</a>
                                <a href="#" class="block text-sm hover:text-primary p-2">Payment Methods</a>
                                <a href="#" class="block text-sm hover:text-primary p-2">Transaction History</a>
                            </div>
                        </div> --}}

                        <!-- Other Menu Items -->
                        <div class="{{ Auth::user() && Auth::user()->role=='passenger' ? 'block':'hidden'}}">
                            <a href="{{ route('my-dashboard.main') }}" class="block px-2 text-base py-3 hover:bg-blue-50 rounded font-semibold">My Rides</a>
                        <a href="#" class="block px-2 text-base py-3 hover:bg-blue-50 rounded font-semibold">Support</a>
                        </div>

                        <!-- Settings with Submenu (Security Only to Avoid Redundancy) -->
                        <div x-data="{ open: false }">
                            <button @click="open = !open"
                                class="w-full flex justify-between items-center px-2 py-3 hover:bg-blue-50 rounded text-base font-semibold">
                                <span>Settings</span>
                                <svg :class="{ 'rotate-90': open }" class="h-4 w-4 transition-transform" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                            <div x-show="open" class="ml-4 mt-1 space-y-1 border-l-2 border-[var(--primary)]"
                                x-transition>
                                <a href="#" class="block text-sm hover:text-primary p-2">Security</a>
                            </div>
                        </div>
                    </nav>
                </div>

                <!-- Overlay -->
                <div class="fixed inset-0 bg-black bg-opacity-30 z-40 transition-opacity" x-show="sidebarOpen"
                    x-transition.opacity @click="sidebarOpen = false"></div>
            </div>
        </div>
    </nav>
</header>