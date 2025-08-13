<x-layout>
  <x-slot:title>
    Our Leaders
  </x-slot:title>
  <div class="flex justify-center items-center pt-8 px-4">
    <h1 class="text-md font-semibold text-center md:text-xl lg:text-2xl">
      Our Facility is Under these dedicated Leaders
    </h1>
  </div>
  <div class="flex flex-col md:flex-row justify-center gap-6 mt-5 text-sm">
    <div class="bg-[#F8F8F8] border border-gray-200 shadow-md rounded-lg px-6 md:px-4 py-4 hover:shadow-2xl">
      <div class="flex flex-col md:flex-row gap-5">
        <div class="flex gap-5 items-end border-b border-r p-2 border-gray-300 mb-3">
          <img src="images/logo.png" alt="" class="h-40 mx-auto border-2 border-gray-400 rounded-md p-2">
          <span>
            Name Of a Leader | Position
          </span>
        </div>
        <div class="flex gap-5 items-end border-b border-r p-2 border-gray-300 mb-3">
          <img src="images/logo.png" alt="" class="h-40 mx-auto border-2 border-gray-400 rounded-md p-2">
          <span>
            Name Of a Leader | Position
          </span>
        </div>
      </div>
      <div class="flex flex-col md:flex-row gap-5">
        <div class="flex gap-5 items-end border-b border-r p-2 border-gray-300 mb-3">
          <img src="images/logo.png" alt="" class="h-40 mx-auto border-2 border-gray-400 rounded-md p-2">
          <span>
            Name Of a Leader | Position
          </span>
        </div>
        <div class="flex gap-5 items-end border-b border-r p-2 border-gray-300 mb-3">
          <img src="images/logo.png" alt="" class="h-40 mx-auto border-2 border-gray-400 rounded-md p-2">
          <span>
            Name Of a Leader | Position
          </span>
        </div>
      </div>
      <div class="flex flex-col md:flex-row gap-5">
        <div class="flex gap-5 items-end border-b border-r p-2 border-gray-300 mb-3">
          <img src="images/logo.png" alt="" class="h-40 mx-auto border-2 border-gray-400 rounded-md p-2">
          <span>
            Name Of a Leader | Position
          </span>
        </div>
        <div class="flex gap-5 items-end border-b border-r p-2 border-gray-300 mb-3">
          <img src="images/logo.png" alt="" class="h-40 mx-auto border-2 border-gray-400 rounded-md p-2">
          <span>
            Name Of a Leader | Position
          </span>
        </div>
      </div>
    </div>
    <div>
      <!--Quick Links-->
      <div class=" min-w-60 bg-[#F8F8F8]  px-6 md:px-4 py-4 text-sm text-green-600">
        <div>
          <h3 class="font-semibold text-lg mb-3 text-green-900">
            Quick Links
          </h3>
          <div class="flex gap-x-0.5 md:gap-3 mt-2 hover:text-blue-700 hover:px-1">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
            class="size-5">
              <path fill-rule="evenodd" d="M15.28 9.47a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 1 1-1.06-1.06L13.69 10 9.97 6.28a.75.75 0 0 1 1.06-1.06l4.25 4.25ZM6.03 5.22l4.25 4.25a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 0 1-1.06-1.06L8.69 10 4.97 6.28a.75.75 0 0 1 1.06-1.06Z"
              clip-rule="evenodd" />
            </svg>
            <a href="{{ route('who-we-are') }}">
              Who we are
            </a>
          </div>
          <div class="flex gap-x-0.5 md:gap-3 mt-2 hover:text-blue-700 hover:px-1">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
            class="size-5">
              <path fill-rule="evenodd" d="M15.28 9.47a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 1 1-1.06-1.06L13.69 10 9.97 6.28a.75.75 0 0 1 1.06-1.06l4.25 4.25ZM6.03 5.22l4.25 4.25a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 0 1-1.06-1.06L8.69 10 4.97 6.28a.75.75 0 0 1 1.06-1.06Z"
              clip-rule="evenodd" />
            </svg>
            <a href="{{ route('cihas') }}">
              CIHAS
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</x-layout>