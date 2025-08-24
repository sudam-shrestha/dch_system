
<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4 col-span-full" id="driver-list-skeleton">
    @for ($i = 0; $i < 6; $i++)
        <div class="col-span-1">
            <div class="flex flex-col items-center bg-white rounded-xl shadow-sm border">
                <div class="relative overflow-hidden bg-gray-200 aspect-[5/3] rounded-t-xl w-full animate-pulse"></div>
                <div class="flex flex-col w-full p-4 gap-4 bg-white rounded-b-xl">
                    <div class="flex justify-between w-full">
                        <div class="h-6 w-3/4 mx-1 bg-gray-200 rounded animate-pulse"></div>
                        <div class="h-5 w-20 mx-1 bg-gray-200 rounded-md animate-pulse"></div>
                    </div>
                    <div class="flex justify-between w-full">
                        <div class="flex gap-2">
                            <div class="flex gap-1">
                                @for ($j = 1; $j <= 5; $j++)
                                    <svg class="w-4 h-4 fill-gray-200 animate-pulse" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16">
                                        <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                                    </svg>
                                @endfor
                            </div>
                            <div class="flex gap-2">
                                <div class="h-4 w-8 bg-gray-200 rounded animate-pulse"></div>
                                <div class="h-4 w-12 bg-gray-200 rounded animate-pulse"></div>
                            </div>
                        </div>
                    </div>
                    <div class="flex justify-between items-center w-full">
                        <div class="flex gap-2">
                            <div class="w-4 h-4 bg-gray-200 rounded-full animate-pulse"></div>
                            <div class="h-4 w-16 bg-gray-200 rounded animate-pulse"></div>
                        </div>
                    </div>
                    <div class="flex justify-between items-center w-full">
                        <div class="flex gap-2">
                            <div class="w-4 h-4 bg-gray-200 rounded-full animate-pulse"></div>
                            <div class="h-4 w-24 bg-gray-200 rounded animate-pulse"></div>
                        </div>
                    </div>
                    <div class="flex justify-between items-center w-full">
                        <div class="flex gap-2">
                            <div class="w-4 h-4 bg-gray-200 rounded-full animate-pulse"></div>
                            <div class="h-4 w-32 bg-gray-200 rounded animate-pulse"></div>
                        </div>
                    </div>
                    <div class="flex justify-between items-center w-full">
                        <div class="flex gap-4 w-full">
                            <div class="h-10 w-44 bg-gray-200 rounded-md animate-pulse"></div>
                            <div class="h-10 w-12 bg-gray-200 rounded-md animate-pulse"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endfor
</div>
