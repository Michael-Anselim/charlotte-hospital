<x-layout> 
  <x-slot:title>News</x-slot:title>
    <h1 class="text-2xl font-bold text-gray-800 text-center mb-8">Current News and Events</h1>
    <div class="flex flex-col md:flex-row justify-center gap-20">
      <div>
        <article class="bg-[#F8F8F8]  shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden max-w-xl">
          <img src="images/mision.png" alt="Mission related news" class="size-fit mx-auto"
            loading="lazy">
              <div class="p-5">
                <div class="flex items-center text-gray-500 text-sm mb-2">
                  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                  class="w-4 h-4 mr-1">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm.75-13a.75.75 0 0 0-1.5 0v5c0 .414.336.75.75.75h4a.75.75 0 0 0 0-1.5h-3.25V5Z"
                    clip-rule="evenodd" />
                  </svg>
                  <time datetime="2025-07-25">
                    July 25, 2025
                  </time>
                </div>
                <h2 class="font-semibold mb-3 line-clamp-2 hover:text-green-700">
                  <a href="#">
                    News title One News title One News title One News title One...
                  </a>
                </h2>
                <p class="text-justify">
                  quam at rerum non in earum sequi. Lorem ipsum dolor, sit amet consectetur
                  adipisicing elit. Maiores temporibus, eos, esse numquam assumenda harum
                  consequatur perferendis quam at rerum non in earum sequi. Lorem ipsum dolor,
                  sit amet consectetur adipisicing elit. Maiores temporibus, eos, esse numquam
                  assumenda harum consequatur perferendis quam at rerum non in earum sequi.
                  Lorem ipsum dolor, sit amet consectetur adipisicing elit. Maiores temporibus,
                  eos, esse numquam assumenda harum consequatur perferendis quam at rerum
                </p>
              </div>
            </article>
      </div>
      <!--Current News Summary Links-->
      <div class="bg-[#F8F8F8] max-w-lg px-6">
        <div class="border-b border-gray-200/70 pt-4">
          <h2 class="font-semibold text-justify mb-3 line-clamp-3 hover:text-green-700 ">
            <a href="#">
              News title One News title One News title One News title One title One News title One News title One...
            </a>
          </h2>
          <div class="flex items-center justify-end text-gray-400 text-sm mb-1">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
              class="w-4 h-4 mr-1">
              <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm.75-13a.75.75 0 0 0-1.5 0v5c0 .414.336.75.75.75h4a.75.75 0 0 0 0-1.5h-3.25V5Z"
              clip-rule="evenodd" />
            </svg>
            <time datetime="2025-07-25">
              July 25, 2025
            </time>
          </div>
        </div>
        <div class="border-b border-gray-200/70 pt-4">
          <h2 class="font-semibold text-justify mb-3 line-clamp-3 hover:text-green-700 ">
            <a href="#">
              News title One News title One News title One News title One title One News title One News title One...
            </a>
          </h2>
          <div class="flex items-center justify-end text-gray-400 text-sm mb-1">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
              class="w-4 h-4 mr-1">
              <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm.75-13a.75.75 0 0 0-1.5 0v5c0 .414.336.75.75.75h4a.75.75 0 0 0 0-1.5h-3.25V5Z"
              clip-rule="evenodd" />
            </svg>
            <time datetime="2025-07-25">
              July 25, 2025
            </time>
          </div>
        </div>
        <div class="border-b border-gray-200/70 pt-4">
          <h2 class="font-semibold text-justify mb-3 line-clamp-3 hover:text-green-700 ">
            <a href="#">
              News title One News title One News title One News title One title One News title One News title One...
            </a>
          </h2>
          <div class="flex items-center justify-end text-gray-400 text-sm mb-1">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
              class="w-4 h-4 mr-1">
              <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm.75-13a.75.75 0 0 0-1.5 0v5c0 .414.336.75.75.75h4a.75.75 0 0 0 0-1.5h-3.25V5Z"
              clip-rule="evenodd" />
            </svg>
            <time datetime="2025-07-25">
              July 25, 2025
            </time>
          </div>
        </div>
      </div>
    </div>
</x-layout>