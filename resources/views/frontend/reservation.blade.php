<x-frontend-layout>
      
    <div style="background-color: #F9FAFB">
        <div class="container">
            <div class="py-4">
                <h1 class="text-[32px] font-bold">Reserve a Ride</h1>
                <p class="py-4">Fill in your ride detail and we’ll connect you with the perfect owner.</p>
            </div>
            <div class="grid grid-cols-12">

                <div class="col-span-8">

                    <div>
                        <p class="text-2xl font-bold py-2">Ride Details</p>
                        <form method="POST" action="{{route('reserve')}}">
                            @csrf
                            <div class="mr-[50px]">
                                {{-- name --}}
                                <div>
                                    <div class="py-2"> <label for="name" class="font-medium">Name</label></div>
                                    <div
                                        class="border-1 border-gray-200 rounded-md bg-white py-1 px-4 flex flex-row justify-center items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none">
                                            <path
                                                d="M12 12C14.7614 12 17 9.76142 17 7C17 4.23858 14.7614 2 12 2C9.23858 2 7 4.23858 7 7C7 9.76142 9.23858 12 12 12Z"
                                                stroke="#007BFF" stroke-width="1.5" />
                                            <path
                                                d="M20.59 22C20.59 17.86 16.83 14.5 12 14.5C7.17 14.5 3.41 17.86 3.41 22"
                                                stroke="#007BFF" stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                        </svg>

                                        <input type="text" name="name" id="name"
                                            class="border-0 focus:outline-none focus:ring-0 bg-ambe-100 w-full pl-3"
                                            placeholder="Nima Lama" />
                                    </div>
                                    @error('name')
                                        <div class="text-red-500">{{$message}}</div>
                                    @enderror
                                </div>

                                {{-- phone --}}
                                <div>
                                    <div class="py-2"> <label for="phone" class="font-medium">Phone
                                            Number</label>
                                    </div>
                                    <div
                                        class="border-1 border-gray-200 rounded-md bg-white py-1 px-4 flex flex-row justify-center items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24">
                                            <path fill="#007BFF"
                                                d="M19.95 21q-3.125 0-6.175-1.362t-5.55-3.863t-3.862-5.55T3 4.05q0-.45.3-.75t.75-.3H8.1q.35 0 .625.238t.325.562l.65 3.5q.05.4-.025.675T9.4 8.45L6.975 10.9q.5.925 1.187 1.787t1.513 1.663q.775.775 1.625 1.438T13.1 17l2.35-2.35q.225-.225.588-.337t.712-.063l3.45.7q.35.1.575.363T21 15.9v4.05q0 .45-.3.75t-.75.3M6.025 9l1.65-1.65L7.25 5H5.025q.125 1.025.35 2.025T6.025 9m8.95 8.95q.975.425 1.988.675T19 18.95v-2.2l-2.35-.475zm0 0" />
                                        </svg>

                                        <input type="text" name="phone" id="phone"
                                            class="border-0 focus:outline-none focus:ring-0 bg-ambe-100 w-full pl-3"
                                            placeholder="+977 9809843452" />
                                    </div>
                                     @error('phone')
                                        <div class="text-red-500">{{$message}}</div>
                                    @enderror
                                </div>

                                {{-- source --}}
                                <div>
                                    <div class="py-2"> <label for="source" class="font-medium">Source</label>
                                    </div>
                                    <div
                                        class="border-1 border-gray-200 rounded-md bg-white py-1 px-4 flex flex-row justify-center items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24">
                                            <g fill="none" fill-rule="evenodd">
                                                <path
                                                    d="m12.593 23.258l-.011.002l-.071.035l-.02.004l-.014-.004l-.071-.035q-.016-.005-.024.005l-.004.01l-.017.428l.005.02l.01.013l.104.074l.015.004l.012-.004l.104-.074l.012-.016l.004-.017l-.017-.427q-.004-.016-.017-.018m.265-.113l-.013.002l-.185.093l-.01.01l-.003.011l.018.43l.005.012l.008.007l.201.093q.019.005.029-.008l.004-.014l-.034-.614q-.005-.018-.02-.022m-.715.002a.02.02 0 0 0-.027.006l-.006.014l-.034.614q.001.018.017.024l.015-.002l.201-.093l.01-.008l.004-.011l.017-.43l-.003-.012l-.01-.01z" />
                                                <path fill="#007BFF"
                                                    d="M12 2a9 9 0 0 1 9 9c0 3.074-1.676 5.59-3.442 7.395a20.4 20.4 0 0 1-2.876 2.416l-.426.29l-.2.133l-.377.24l-.336.205l-.416.242a1.87 1.87 0 0 1-1.854 0l-.416-.242l-.52-.32l-.192-.125l-.41-.273a20.6 20.6 0 0 1-3.093-2.566C4.676 16.589 3 14.074 3 11a9 9 0 0 1 9-9m0 2a7 7 0 0 0-7 7c0 2.322 1.272 4.36 2.871 5.996a18 18 0 0 0 2.222 1.91l.458.326q.222.155.427.288l.39.25l.343.209l.289.169l.455-.269l.367-.23q.293-.186.627-.417l.458-.326a18 18 0 0 0 2.222-1.91C17.728 15.361 19 13.322 19 11a7 7 0 0 0-7-7m0 3a4 4 0 1 1 0 8a4 4 0 0 1 0-8m0 2a2 2 0 1 0 0 4a2 2 0 0 0 0-4" />
                                            </g>
                                        </svg>
                                        <input type="text" name="source" id="source"
                                            class="border-0 focus:outline-none focus:ring-0 bg-ambe-100 w-full pl-3"
                                            placeholder="Dharan" />
                                    </div>
                                     @error('source')
                                        <div class="text-red-500">{{$message}}</div>
                                    @enderror
                                </div>

                                {{-- destination --}}
                                <div>
                                    <div class="py-2"> <label for="destination" class="font-medium">Destination</label>
                                    </div>
                                    <div
                                        class="border-1 border-gray-200 rounded-md bg-white py-1 px-4 flex flex-row justify-center items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24">
                                            <g fill="none" fill-rule="evenodd">
                                                <path
                                                    d="m12.593 23.258l-.011.002l-.071.035l-.02.004l-.014-.004l-.071-.035q-.016-.005-.024.005l-.004.01l-.017.428l.005.02l.01.013l.104.074l.015.004l.012-.004l.104-.074l.012-.016l.004-.017l-.017-.427q-.004-.016-.017-.018m.265-.113l-.013.002l-.185.093l-.01.01l-.003.011l.018.43l.005.012l.008.007l.201.093q.019.005.029-.008l.004-.014l-.034-.614q-.005-.018-.02-.022m-.715.002a.02.02 0 0 0-.027.006l-.006.014l-.034.614q.001.018.017.024l.015-.002l.201-.093l.01-.008l.004-.011l.017-.43l-.003-.012l-.01-.01z" />
                                                <path fill="#FF0000"
                                                    d="M12 2a9 9 0 0 1 9 9c0 3.074-1.676 5.59-3.442 7.395a20.4 20.4 0 0 1-2.876 2.416l-.426.29l-.2.133l-.377.24l-.336.205l-.416.242a1.87 1.87 0 0 1-1.854 0l-.416-.242l-.52-.32l-.192-.125l-.41-.273a20.6 20.6 0 0 1-3.093-2.566C4.676 16.589 3 14.074 3 11a9 9 0 0 1 9-9m0 2a7 7 0 0 0-7 7c0 2.322 1.272 4.36 2.871 5.996a18 18 0 0 0 2.222 1.91l.458.326q.222.155.427.288l.39.25l.343.209l.289.169l.455-.269l.367-.23q.293-.186.627-.417l.458-.326a18 18 0 0 0 2.222-1.91C17.728 15.361 19 13.322 19 11a7 7 0 0 0-7-7m0 3a4 4 0 1 1 0 8a4 4 0 0 1 0-8m0 2a2 2 0 1 0 0 4a2 2 0 0 0 0-4" />
                                            </g>
                                        </svg>
                                        <input type="text" name="destination" id="destination"
                                            class="border-0 focus:outline-none focus:ring-0 bg-ambe-100 w-full pl-3"
                                            placeholder="Itahari" />
                                    </div>
                                     @error('destination')
                                        <div class="text-red-500">{{$message}}</div>
                                    @enderror
                                </div>

                                {{-- date and time --}}
                                <div class="flex justify-between">
                                    <div>
                                        <div class="py-2"> <label for="date" class="">Date</label></div>
                                        <div
                                            class="border-1 border-gray-200 rounded-md bg-white py-1 px-4 flex flex-row justify-center items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                viewBox="0 0 16 16">
                                                <path fill="#000"
                                                    d="M14.5 16h-13C.67 16 0 15.33 0 14.5v-12C0 1.67.67 1 1.5 1h13c.83 0 1.5.67 1.5 1.5v12c0 .83-.67 1.5-1.5 1.5M1.5 2c-.28 0-.5.22-.5.5v12c0 .28.22.5.5.5h13c.28 0 .5-.22.5-.5v-12c0-.28-.22-.5-.5-.5z" />
                                                <path fill="#000"
                                                    d="M4.5 4c-.28 0-.5-.22-.5-.5v-3c0-.28.22-.5.5-.5s.5.22.5.5v3c0 .28-.22.5-.5.5m7 0c-.28 0-.5-.22-.5-.5v-3c0-.28.22-.5.5-.5s.5.22.5.5v3c0 .28-.22.5-.5.5m4 2H.5C.22 6 0 5.78 0 5.5S.22 5 .5 5h15c.28 0 .5.22.5.5s-.22.5-.5.5" />
                                            </svg> 
                                            
                                             <input type="text" name="date" id="nepali-datepicker" placeholder="Select Nepali Date"
                                                class="border-0 focus:outline-none focus:ring-0  bg-ambe-100 w-full pl-3"
                                                 />
                                        </div>
                                         @error('date')
                                        <div class="text-red-500">{{$message}}</div>
                                    @enderror
                                    </div>
                                    <div>
                                        <div class="py-2"> <label for="time" class="">Time</label></div>
                                        <div
                                            class="border-1 border-gray-200 rounded-md bg-white py-1 px-4 flex flex-row justify-center items-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                viewBox="0 0 16 16">
                                                <path fill="#000"
                                                    d="M8 15c-3.86 0-7-3.14-7-7s3.14-7 7-7s7 3.14 7 7s-3.14 7-7 7M8 2C4.69 2 2 4.69 2 8s2.69 6 6 6s6-2.69 6-6s-2.69-6-6-6" />
                                                <path fill="#000"
                                                    d="M10 10.5c-.09 0-.18-.02-.26-.07l-2.5-1.5A.5.5 0 0 1 7 8.5v-4c0-.28.22-.5.5-.5s.5.22.5.5v3.72l2.26 1.35a.502.502 0 0 1-.26.93" />
                                            </svg>
                                            <input type="time" name="time" id="time"
                                                class="border-0 focus:outline-none focus:ring-0 bg-ambe-100 w-full pl-3"
                                                placeholder="5:00 o'clock" />
                                        </div>
                                         @error('time<: [
                                         NMO]')
                                        <div class="text-red-500">{{$message}}</div>
                                    @enderror
                                    </div>
                                </div>
                            </div>

                            {{-- vehicle details --}}
                            <div>
                                <div class="py-2"> <label for="to" class="font-medium">Vechile
                                        type</label>
                                </div>
                                <div x-data = "{selected: null}" class="grid grid-cols-12 gap-12">
                                    <label class="inline-flex items-center col-span-3">
                                        <input type="radio" name="vehicle" value="11" class="hidden" />
                                        <div @click="selected = 1"
                                            :class="selected === 1 ? 'bg-blue-500 text-white' : 'bg-white'"
                                            class="p-4 rounded-2xl justify-center items-center flex flex-col">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80"
                                                viewBox="0 0 512 512">
                                                <path fill="currentColor"
                                                    d="M135.2 117.4L109.1 192h293.8l-26.1-74.6c-4.5-12.8-16.6-21.4-30.2-21.4H165.4c-13.6 0-25.7 8.6-30.2 21.4m-95.6 79.4L74.8 96.3C88.3 57.8 124.6 32 165.4 32h181.2c40.8 0 77.1 25.8 90.6 64.3l35.2 100.5c23.2 9.6 39.6 32.5 39.6 59.2v192c0 17.7-14.3 32-32 32h-32c-17.7 0-32-14.3-32-32v-48H96v48c0 17.7-14.3 32-32 32H32c-17.7 0-32-14.3-32-32V256c0-26.7 16.4-49.6 39.6-59.2M128 288a32 32 0 1 0-64 0a32 32 0 1 0 64 0m288 32a32 32 0 1 0 0-64a32 32 0 1 0 0 64" />
                                            </svg>
                                            <p class="text-center font-bold">Sedan</p>
                                            <p class="text-center py-1">up to 4 people</p>
                                            <p class="text-center py-1">Rs850 to Rs 1050</p>
                                        </div>
                                    </label>
                                    <label class="inline-flex items-center col-span-3">
                                        <input type="radio" name="vehicle" value="2" class="hidden" />
                                        <div @click="selected = 2"
                                            :class="selected === 2 ? 'bg-blue-500 text-white' : 'bg-white'"
                                            class="p-4 rounded-2xl justify-center items-center flex flex-col">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80"
                                                viewBox="0 0 512 512">
                                                <path fill="currentColor"
                                                    d="M165.4 96h181.2c13.6 0 25.7 8.6 30.2 21.4l26.1 74.6H109.1l26.1-74.6c4.5-12.8 16.6-21.4 30.2-21.4m-90.6.3L39.6 196.8C16.4 206.4 0 229.3 0 256v80c0 23.7 12.9 44.4 32 55.4V448c0 17.7 14.3 32 32 32h32c17.7 0 32-14.3 32-32v-48h256v48c0 17.7 14.3 32 32 32h32c17.7 0 32-14.3 32-32v-56.6c19.1-11.1 32-31.7 32-55.4v-80c0-26.7-16.4-49.6-39.6-59.2L437.2 96.3C423.7 57.8 387.4 32 346.6 32H165.4c-40.8 0-77.1 25.8-90.6 64.3M208 272h96c8.8 0 16 7.2 16 16v32c0 8.8-7.2 16-16 16h-96c-8.8 0-16-7.2-16-16v-32c0-8.8 7.2-16 16-16m-160 8c0-13.3 10.7-24 24-24h32c13.3 0 24 10.7 24 24s-10.7 24-24 24H72c-13.3 0-24-10.7-24-24m360-24h32c13.3 0 24 10.7 24 24s-10.7 24-24 24h-32c-13.3 0-24-10.7-24-24s10.7-24 24-24" />
                                            </svg>
                                            <p class="text-center font-bold">Sedan</p>
                                            <p class="text-center py-1">up to 4 people</p>
                                            <p class="text-center py-1">Rs850 to Rs 1050</p>
                                        </div>
                                    </label>
                                    <label class="inline-flex items-center col-span-3">
                                        <input type="radio" name="vehicle" value="3" class="hidden" />
                                        <div @click="selected = 3"
                                            :class="selected === 3 ? 'bg-blue-500 text-white' : 'bg-white'"
                                            class="p-4 rounded-2xl justify-center items-center flex flex-col">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80"
                                                viewBox="0 0 100 100">
                                                <path fill="currentColor"
                                                    d="M49.369 11.228c-11.647-.171-27.826.079-31.157 9.027l-8.184 19.204a2.84 2.84 0 0 0-1.37-.865l-3.295-.927a2.86 2.86 0 0 0-3.535 1.983L.109 45.754a2.86 2.86 0 0 0 1.983 3.534l3.296.928c.11.03.22.04.33.058c-.63 1.57-1.022 3.296-1.022 4.323v22.32c0 1.144.48 1.674 1.242 1.922v5.946a4.01 4.01 0 0 0 4.017 4.017h10.777a4.01 4.01 0 0 0 4.017-4.017v-5.728h50.503v5.728a4.01 4.01 0 0 0 4.018 4.017h10.775a4.01 4.01 0 0 0 4.019-4.017V78.84c.763-.248 1.24-.778 1.24-1.922v-22.32c0-1.027-.393-2.753-1.022-4.323c.11-.017.22-.027.33-.058l3.297-.928a2.86 2.86 0 0 0 1.982-3.534l-1.717-6.104a2.86 2.86 0 0 0-3.536-1.983l-3.295.927a2.86 2.86 0 0 0-1.371.865l-8.184-19.204c-3.57-9.084-20.773-8.856-32.42-9.027m33.357 29.444c.194.576-.386.96-.993.995c0 0-1.984.168-4.72.389c-2.082-4.864-6.92-8.292-12.525-8.292c-6.151 0-11.373 4.13-13.048 9.754c-.464.006-1.003.026-1.434.026c-10.597 0-31.739-1.877-31.739-1.877c-.606-.036-1.187-.42-.993-.995c8.142-24.821 8.385-22.955 32.276-22.694c23.89.26 24.029-1.513 33.176 22.694m-18.238-2.217a8.89 8.89 0 0 1 7.447 3.991c-4.785.355-10.292.718-15.424.929a8.88 8.88 0 0 1 7.977-4.92M9.407 46.51c.072.107.142.214.222.317h-.31zm5.294 6.234c2.096-.034 13.348 3.753 13.348 3.753c1.405.396 2.642 3.052 2.635 4.512c-.021 4.917-12.709 3.21-17.86 3.23a2.63 2.63 0 0 1-2.635-2.634V55.38c0-1.46 2.416-2.6 4.512-2.636m70.598 0c2.096.035 4.512 1.176 4.512 2.636v6.225a2.63 2.63 0 0 1-2.635 2.635c-5.15-.02-17.839 1.686-17.86-3.231c-.007-1.46 1.23-4.116 2.635-4.512c0 0 11.252-3.787 13.348-3.753"
                                                    color="currentColor" />
                                            </svg>
                                            <p class="text-center font-bold">Luxury</p>
                                            <p class="text-center py-1">up to 4 people</p>
                                            <p class="text-center py-1">Rs850 to Rs 1050</p>
                                        </div>
                                    </label>
                                    <label class="inline-flex items-center col-span-3">
                                        <input type="radio" name="vehicle" value="4" class="hidden" />
                                        <div @click="selected = 4"
                                            :class="selected === 4 ? 'bg-blue-500 text-white' : 'bg-white'"
                                            class="p-4 rounded-2xl justify-center items-center flex flex-col">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80"
                                                viewBox="0 0 640 512">
                                                <path fill="currentColor"
                                                    d="M64 104v88h96V96H72c-4.4 0-8 3.6-8 8m482 88l-80.9-96H384v96zm-226 0V96h-96v96zm272 192h-16c0 53-43 96-96 96s-96-43-96-96H256c0 53-43 96-96 96s-96-43-96-96H48c-26.5 0-48-21.5-48-48V104c0-39.8 32.2-72 72-72h393.1c18.9 0 36.8 8.3 49 22.8L625 186.5c9.7 11.5 15 26.1 15 41.2V336c0 26.5-21.5 48-48 48m-64 0a48 48 0 1 0-96 0a48 48 0 1 0 96 0m-368 48a48 48 0 1 0 0-96a48 48 0 1 0 0 96" />
                                            </svg>
                                            <p class="text-center font-bold">Van</p>
                                            <p class="text-center py-1">up to 4 people</p>
                                            <p class="text-center py-1">Rs850 to Rs 1050</p>
                                        </div>
                                    </label>


                                </div>
                            </div>

                            {{-- addtional requirments --}}
                            <div>
                                <p class="font-semibold py-4">Additional requirements</p>
                                <div class="flex justify-between">
                                    <div class="flex flex-col">
                                        <p class="py-4">Number of Passenger</p>

                                        <div x-data="{ count: 0 }"
                                            class="bg-white py-1 px-2 rounded-lg w-[130px] text-center">
                                            <button @click.prevent ="count ++" id="increase"><i
                                                    class="fa-solid fa-plus bg-gray-200 p-2 rounded-lg"></i>
                                            </button><input type="number" x-model="count" id="counter"
                                                name="no_of_passenger"
                                                class="w-[40px] focus:ring-0 border-none focus:outline-none" /><button
                                                id="decrease"><i
                                                    class="fa-solid fa-minus bg-gray-200 p-2 rounded-lg"></i></button>
                                        </div>
                                    </div>

                                    <div class="flex items-center  flex-col">
                                        <p class="py-4">Luggage/Bags</p>
                                        <div class="bg-white py-1 px-2 rounded-lg">
                                            <button id="increase"><i
                                                class="fa-solid fa-plus bg-gray-200 p-2 rounded-lg"></i>
                                            </button><input type="number" value="0" id="counter"
                                                class="w-[40px] focus:ring-0 border-none focus:outline-none" /><button
                                                id="decrease"><i
                                                    class="fa-solid fa-minus bg-gray-200 p-2 rounded-lg"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            
                        
                    </div>
                </div>


                <div class="col-span-4">
                    <div class="px-[100px]">
                        <div class="flex flex-col items-center">
                            <div class=" bg-gray-600 aspect-w-4 aspect-h-3 rounded-t-4xl">
                                <img class="w-full  h-full object-cover rounded-t-4xl"
                                    src="https://content.jdmagicbox.com/v2/comp/delhi/s4/011pxx11.xx11.170810090017.w9s4/catalogue/driver-job-provider-paschim-vihar-delhi-driver-service-agents-lkuyl.jpg"
                                    alt="driver-image">
                            </div>

                            <div
                                class="flex flex-col justify-between w-full p-[10px] gap-[20px] bg-[#FFFFFF] rounded-b-xl">
                                <div class="flex justify-between w-full">
                                    <h2 class="font-semibold text-lg">Prajwal Maharjan</h2>
                                    <div
                                        class="inline-flex self-start items-center bg-[#0BBB2B] p-[5px] text-[12px] font-medium text-[#FFFFFF]  rounded-md leading-none tracking-tight mt-2 ">
                                        <span>Online</span>
                                    </div>
                                </div>
                                {{-- Trips Part --}}
                                <div class="flex justify-between w-full">
                                    {{-- Svg Stars --}}
                                    <div class="flex gap-[6px]">
                                        @for ($i = 0; $i < 5; $i++)
                                            <svg class="block fill-[#F6A926]" xmlns="http://www.w3.org/2000/svg"
                                                width="16" height="16" fill="currentColor"
                                                class="bi bi-star-fill" viewBox="0 0 16 16">
                                                <path
                                                    d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                                            </svg>
                                        @endfor
                                        {{-- End Svg Stars --}}
                                        <div class="flex gap-[6px]">
                                            <p class="text-[12px] font-medium text-[#000000]">5.0</p>
                                            <p class="text-[12px] font-medium text-[#000000]">(200 trips)</p>
                                        </div>
                                    </div>
                                </div>
                                {{-- End Trips Part --}}

                                {{-- Experience Part --}}
                                <div class="flex justify-between items-center w-full">
                                    <div class="flex gap-[6px] items-center ">

                                        <div class="flex gap-[6px]">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                viewBox="0 0 24 24">
                                                <g fill="none">
                                                    <path
                                                        d="m12.593 23.258l-.011.002l-.071.035l-.02.004l-.014-.004l-.071-.035q-.016-.005-.024.005l-.004.01l-.017.428l.005.02l.01.013l.104.074l.015.004l.012-.004l.104-.074l.012-.016l.004-.017l-.017-.427q-.004-.016-.017-.018m.265-.113l-.013.002l-.185.093l-.01.01l-.003.011l.018.43l.005.012l.008.007l.201.093q.019.005.029-.008l.004-.014l-.034-.614q-.005-.018-.02-.022m-.715.002a.02.02 0 0 0-.027.006l-.006.014l-.034.614q.001.018.017.024l.015-.002l.201-.093l.01-.008l.004-.011l.017-.43l-.003-.012l-.01-.01z" />
                                                    <path fill="currentColor"
                                                        d="M12 2c5.523 0 10 4.477 10 10s-4.477 10-10 10S2 17.523 2 12S6.477 2 12 2m0 2a8 8 0 1 0 0 16a8 8 0 0 0 0-16m0 2a1 1 0 0 1 .993.883L13 7v4.586l2.707 2.707a1 1 0 0 1-1.32 1.497l-.094-.083l-3-3a1 1 0 0 1-.284-.576L11 12V7a1 1 0 0 1 1-1" />
                                                </g>
                                            </svg>
                                            <p class="text-[12px] font-medium text-[#000000]">7 years of experience</p>
                                        </div>
                                    </div>
                                </div>
                                {{-- End Experience Part --}}


                                {{-- Loaction Part --}}
                                <div class="flex justify-between items-center w-full">
                                    <div class="flex gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            viewBox="0 0 24 24">
                                            <g fill="none" fill-rule="evenodd">
                                                <path
                                                    d="m12.593 23.258l-.011.002l-.071.035l-.02.004l-.014-.004l-.071-.035q-.016-.005-.024.005l-.004.01l-.017.428l.005.02l.01.013l.104.074l.015.004l.012-.004l.104-.074l.012-.016l.004-.017l-.017-.427q-.004-.016-.017-.018m.265-.113l-.013.002l-.185.093l-.01.01l-.003.011l.018.43l.005.012l.008.007l.201.093q.019.005.029-.008l.004-.014l-.034-.614q-.005-.018-.02-.022m-.715.002a.02.02 0 0 0-.027.006l-.006.014l-.034.614q.001.018.017.024l.015-.002l.201-.093l.01-.008l.004-.011l.017-.43l-.003-.012l-.01-.01z" />
                                                <path fill="currentColor"
                                                    d="M12 2a9 9 0 0 1 9 9c0 3.074-1.676 5.59-3.442 7.395a20.4 20.4 0 0 1-2.876 2.416l-.426.29l-.2.133l-.377.24l-.336.205l-.416.242a1.87 1.87 0 0 1-1.854 0l-.416-.242l-.52-.32l-.192-.125l-.41-.273a20.6 20.6 0 0 1-3.093-2.566C4.676 16.589 3 14.074 3 11a9 9 0 0 1 9-9m0 2a7 7 0 0 0-7 7c0 2.322 1.272 4.36 2.871 5.996a18 18 0 0 0 2.222 1.91l.458.326q.222.155.427.288l.39.25l.343.209l.289.169l.455-.269l.367-.23q.293-.186.627-.417l.458-.326a18 18 0 0 0 2.222-1.91C17.728 15.361 19 13.322 19 11a7 7 0 0 0-7-7m0 3a4 4 0 1 1 0 8a4 4 0 0 1 0-8m0 2a2 2 0 1 0 0 4a2 2 0 0 0 0-4" />
                                            </g>
                                        </svg>
                                          <p class="text-[12px] font-medium text-[#000000]">Itahari, Nepal</p>
                                    </div>
                                </div>
                                {{-- End Location Part  --}}



                            </div>
                        </div>
                    </div>

                    
                    {{-- price estimate --}}
                    <div class="pl-10">
                        {{-- <p class="font-bold text-xl py-4">Price Estimate</p>
                        <div class="bg-white">
                            <div class="border-b-2 border-gray-200 ">
                                <div class="flex justify-between p-3">
                                    <p>Distance</p>
                                    <div>200 KM</div>
                                </div>
                                <div class="flex justify-between p-3">
                                    <p>Estimate time</p>
                                    <div>24 HR</div>
                                </div>
                            </div>
                            <div class="border-b-2 border-gray-200">
                                <div class="flex justify-between p-3">
                                    <p>Car rent fee</p>
                                    <div>Rs 200</div>
                                </div>
                                <div class="flex justify-between p-3">
                                    <p>Driver fee</p>
                                    <div>Rs 400</div>
                                </div>
                                <div class="flex justify-between p-3">
                                    <p>Service fee</p>
                                    <div>Rs 200</div>
                                </div>

                            </div>

                            <div class="flex justify-between p-3">
                                <p>Total</p>
                                <div>Rs 950</div>
                            </div>
                        </div> --}}
                        <div class="pl-2">
                            {{-- payment methods --}}
                            <p class="py-4 font-medium">Payment method</p>

                            <div x-data = "{payment: null}">
                                <label class="">
                                    <input type="radio" name="payment" value="cash" class="hidden" />
                                    <div @click="payment = 5"
                                        :class="payment === 5 ? 'bg-blue-500 text-white' : 'bg-white'"
                                        class="my-2 border border-gray-200 rounded-md p-6"> <i
                                            class="fa-regular fa-money-bill-1 mr-2"></i> Cash
                                    </div>
                                </label>
                                <label class="">
                                    <input type="radio" name="payment" value="online" class="hidden" />
                                    <div @click="payment = 6"
                                        :class="payment === 6 ? 'bg-blue-500 text-white' : 'bg-white'"
                                        class="my-2 border border-gray-200 rounded-md p-6 flex"><svg
                                            xmlns="http://www.w3.org/2000/svg" class="mr-2" width="24"
                                            height="24" viewBox="0 0 24 24">
                                            <path fill="currentColor"
                                                d="M7.616 22q-.667 0-1.141-.475T6 20.386V3.615q0-.69.463-1.152T7.616 2h8.846q.666 0 1.14.475t.475 1.14v3.216q.373.04.648.31q.275.269.275.648v1.769q0 .379-.275.648t-.648.31v9.869q0 .666-.475 1.14t-1.14.475zm0-1h8.846q.269 0 .442-.173t.173-.442V3.615q0-.269-.173-.442T16.462 3H7.616q-.27 0-.443.173T7 3.616v16.769q0 .269.173.442t.443.173M7 21V3zm2.463-5.616h5.083q.36 0 .6-.243q.239-.243.239-.603v-1.433q0-.107-.071-.192q-.072-.086-.197-.117q-.257-.083-.418-.293t-.16-.502t.16-.503t.418-.294q.131-.031.2-.117t.068-.192V9.461q0-.359-.244-.602t-.603-.244H9.454q-.36 0-.6.244q-.238.243-.238.603v1.433q0 .107.07.193q.072.085.197.116q.257.084.418.293q.16.21.16.502t-.16.506t-.42.299q-.129.042-.197.127q-.069.085-.069.191v1.423q0 .36.244.6q.243.24.603.24M12 14.115q-.18 0-.302-.12q-.121-.122-.121-.303t.121-.301t.302-.122t.302.122t.121.301t-.121.302q-.121.122-.302.122m0-1.693q-.18 0-.302-.121q-.121-.121-.121-.302t.121-.302t.302-.121t.302.121t.121.302t-.121.302t-.302.121m0-1.692q-.18 0-.302-.121q-.121-.121-.121-.302t.121-.302t.302-.121t.302.12t.121.303t-.121.302q-.121.12-.302.12" />
                                        </svg> Online
                                    </div>
                                </label>
                                @error('payment')
                                    <div class="text-red-500">payment invalid !!</div>
                                @enderror
                            </div>
                            
                            
                            <button type="submit"
                                class="mt-5 mb-10 w-full bg-primary text-white rounded-[10px] px-[12px] py-[8px]  font-normal text-[16px]  transition duration-150 ease-in-out gap-2 text-[#FFFFFF]']) }}">
                                Reserve Driver
                            </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<script src="/assets/js/nepali_date.js" type="text/javascript"></script>
<script type="text/javascript">
 window.onload = function() {
 var mainInput = document.getElementById("nepali-datepicker");
 mainInput.NepaliDatePicker();
 };
 </script>
</x-frontend-layout>