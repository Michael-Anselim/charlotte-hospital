<x-layout>
  <x-slot:title>
    Cihas
  </x-slot:title>
  <div class="flex flex-col md:flex-row justify-center gap-5">
    <article class="max-w-3xl bg-[#F8F8F8] border border-gray-200 shadow-md rounded-lg px-4 md:px-6 py-4 hover:shadow-2xl transition-all duration-300 ease-in-out overflow-hidden">
      <img src="images/mision.png" alt="Welcome Note Image" class="size-fit mb-8 mx-auto">
      <x-h2>
        Charlotte Institute od health and allied sciences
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
      </div>
    </article>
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
          <a href="{{ route('our-leaders') }}">
            Who we are
          </a>
        </div>
        <div class="flex gap-x-0.5 md:gap-3 mt-2 hover:text-blue-700 hover:px-1">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
          class="size-5">
            <path fill-rule="evenodd" d="M15.28 9.47a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 1 1-1.06-1.06L13.69 10 9.97 6.28a.75.75 0 0 1 1.06-1.06l4.25 4.25ZM6.03 5.22l4.25 4.25a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 0 1-1.06-1.06L8.69 10 4.97 6.28a.75.75 0 0 1 1.06-1.06Z"
            clip-rule="evenodd" />
          </svg>
          <a href="{{ route('our-leaders') }}">
            Our Management
          </a>
        </div>
      </div>
    </div>
  </div>
</x-layout>