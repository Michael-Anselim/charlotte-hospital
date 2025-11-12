<x-layout>
    <x-slot:title>
        About Us
    </x-slot:title>
    <div class="flex flex-col lg:flex-row justify-around gap-6 px-4 md:px-8 lg:px-10 bg-[#F8F8F8] pt-8">
        <!-- Carousel Column -->
        <div class="w-full shadow-md rounded-lg overflow-hidden">
            <div id="default-carousel" class="relative" data-carousel="slide">
                <!-- Carousel wrapper -->
                <div class="relative h-48 sm:h-64 md:h-80 lg:h-96 overflow-hidden">
                    <!-- Carousel items (1-5) -->
                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <img src="images/logo.png" class="absolute block w-full h-full object-contain" alt="...">
                    </div>
                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <img src="images/logo.png" class="absolute block w-full h-full object-contain" alt="...">
                    </div>
                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <img src="images/logo.png" class="absolute block w-full h-full object-contain" alt="...">
                    </div>
                    <div class="hidden duration-700 ease-in-out" data-carousel-item>
                        <img src="images/logo.png" class="absolute block w-full h-full object-contain" alt="...">
                    </div>
                </div>
                <!-- Carousel controls-->
                <div class="absolute z-30 flex -translate-x-1/2 bottom-5 left-1/2 space-x-3">
                    <!-- Indicators -->
                </div>
                <button type="button" class="absolute top-0 start-0 z-30 flex items-center justify-center h-full px-4"
                    data-carousel-prev>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m18.75 4.5-7.5 7.5 7.5 7.5m-6-15L5.25 12l7.5 7.5" />
                    </svg>
                </button>
                <button type="button" class="absolute top-0 end-0 z-30 flex items-center justify-center h-full px-4"
                    data-carousel-next>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m5.25 4.5 7.5 7.5-7.5 7.5m6-15 7.5 7.5-7.5 7.5" />
                    </svg>
                </button>
            </div>
        </div>
        <!-- Welcome Column -->
        <article
            class="bg-[#F8F8F8] border border-gray-200 shadow-md rounded-lg px-4 md:px-6 py-4 hover:shadow-2xl transition-all duration-300 ease-in-out overflow-hidden max-w-2xl">
            <x-h2>
                All You need To Know about St. Hildergard Health Center
            </x-h2>
            <div class="text-sm md:text-base text-justify space-y-3">
                <p>
                    Lorem ipsum dolor, sit amet consectetur adipisicing elit. Maiores temporibus,
                    eos, esse numquam assumenda harum consequatur perferendis quam at rerum
                    non in earum sequi. Lorem ipsum dolor, sit amet consectetur adipisicing
                    elit. Maiores temporibus, eos, esse numquam assumenda harum consequatur
                    perferendis quam at rerum non in earum sequi. Lorem ipsum dolor, sit amet
                    consectetur adipisicing elit. Maiores temporibus, eos, esse numquam assumenda
                    harum consequatur perferendis quam at rerum non in earum sequi. Lorem ipsum
                    dolor, sit amet consectetur adipisicing elit. Maiores temporibus, eos,
                    esse numquam assumenda harum consequatur perferendis quam at rerum non
                    in earum sequi. Lorem ipsum dolor, sit amet consectetur adipisicing elit.
                    Maiores temporibus, eos, esse numquam assumenda harum consequatur perferendis
                    quam at rerum non in earum sequi. Lorem ipsum dolor, sit amet consectetur
                    adipisicing elit. Maiores temporibus, eos, esse numquam assumenda harum
                    consequatur perferendis quam at rerum non in earum sequi. Lorem ipsum dolor,
                    sit amet consectetur adipisicing elit. Maiores temporibus, eos, esse numquam
                    assumenda harum consequatur perferendis quam at rerum non in earum sequi.
                    Lorem ipsum dolor, sit amet consectetur adipisicing elit. Maiores temporibus,
                    eos, esse numquam assumenda harum consequatur perferendis quam at rerum
                    non in earum sequi.
                </p>
                <p>
                    Quidem maxime voluptates dolores enim tempore consequatur perferendis
                    quam at rerum non in earum sequi.
                </p>
            </div>
        </article>
        <!--Quick Links-->
        <div class=" min-w-60 bg-[#F8F8F8]  px-6 md:px-4 py-4 text-sm text-green-600">
            <div>
                <h3 class="font-semibold text-lg mb-3 text-green-900">
                    Quick Links
                </h3>
                <div class="flex gap-x-0.5 md:gap-3 mt-2 hover:text-blue-700 hover:px-1">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                        <path fill-rule="evenodd"
                            d="M15.28 9.47a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 1 1-1.06-1.06L13.69 10 9.97 6.28a.75.75 0 0 1 1.06-1.06l4.25 4.25ZM6.03 5.22l4.25 4.25a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 0 1-1.06-1.06L8.69 10 4.97 6.28a.75.75 0 0 1 1.06-1.06Z"
                            clip-rule="evenodd" />
                    </svg>
                    <a href="{{ route('our-leaders') }}">
                        Our Management
                    </a>
                </div>
                <div class="flex gap-x-0.5 md:gap-3 mt-2 hover:text-blue-700 hover:px-1">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                        <path fill-rule="evenodd"
                            d="M15.28 9.47a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 1 1-1.06-1.06L13.69 10 9.97 6.28a.75.75 0 0 1 1.06-1.06l4.25 4.25ZM6.03 5.22l4.25 4.25a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 0 1-1.06-1.06L8.69 10 4.97 6.28a.75.75 0 0 1 1.06-1.06Z"
                            clip-rule="evenodd" />
                    </svg>
                    <a href="{{ route('cihas') }}">
                        CIHAS
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-layout>
