<div class="flex flex-col lg:flex-row justify-center items-center gap-6 px-4 md:px-8 lg:px-10 py-4 bg-[#F8F8F8]">
    <!-- Carousel Column -->
    <div class="w-full lg:w-2/3 shadow-md rounded-lg overflow-hidden">
        <div id="default-carousel" class="relative" data-carousel="slide">
            <!-- Carousel wrapper -->
            <div class="relative h-48 sm:h-64 md:h-80 lg:h-96 overflow-hidden">
                <!-- Carousel items (1-5) -->
                <div class="hidden duration-700 ease-in-out" data-carousel-item>
                    <img src="images/carousel/slider2.png" class=" block w-full h-full object-cover" alt="..."
                        loading="lazy">
                </div>
                <div class="hidden duration-700 ease-in-out" data-carousel-item>
                    <img src="images/carousel/slider3.png" class=" block w-full h-full object-cover" alt="..."
                        loading="lazy">
                </div>
                <div class="hidden duration-700 ease-in-out" data-carousel-item>
                    <img src="images/carousel/slider4.png" class=" block w-full h-full object-cover" alt="..."
                        loading="lazy">
                </div>
                <div class="hidden duration-700 ease-in-out" data-carousel-item>
                    <img src="images/carousel/slider5.png" class=" block w-full h-full object-cover" alt="..."
                        loading="lazy">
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

    <!-- Welcome note Column -->
    <article
        class="max-w-sm bg-[#F8F8F8] border border-gray-200 shadow-md rounded-lg px-4 md:px-6 py-4 hover:shadow-2xl transition-all duration-300 ease-in-out overflow-hidden">
        <img src="images/leaders/manager.png" alt="Welcome Note Image" class="h-48 w-96 object-cover mb-4 "
            loading="lazy">
        <x-h2>
            -Welcome to St. Hildergard Health Center-
        </x-h2>
        <div class="text-sm md:text-base text-justify space-y-1.5">
            <p>
                Lorem ipsum dolor, sit amet consectetur adipisicing elit. Maiores temporibus,
                eos, esse numquam assumenda harum consequatur perferendis quam at rerum
                non in earum sequi.
            </p>
        </div>
    </article>
</div>
