<nav class="fixed bg-[#F8F8F8] border-b border-gray-200 shadow-md top-0 z-50 w-full transition-all duration-200">
    <!--Desktop Menu-->
    <div class="hidden 2xl:flex space-x-50 justify-center px-2 py-4">
        <div class="flex gap-4 items-center">
            <img src="images/logo.png" alt="Logo" class="h-9" loading="lazy">
            <span class="text-2xl text-gray-900 font-bold">
                St. Hildergard Health Center
            </span>
        </div>
        <div class="flex gap-5 items-center text-sm font-medium text-gray-800">
            <a href="/" class="hover:text-green-700">
                Home
            </a>
            <!--About Us Drop down-->
            <div class="group relative cursor-pointer">
                <div>
                    <a>
                        About Us
                    </a>
                </div>
                <div
                    class="invisible absolute bg-white group-hover:visible w-50 text-sm font-normal pt-8 mx-auto transition-all duration-300 rounded-md shadow-md z-30">
                    <a href="{{ route('who-we-are') }}"
                        class="block mb-4 hover:bg-gray-200 px-4 border-b border-gray-300">
                        Who We Are
                    </a>
                    <a href="{{ route('our-leaders') }}"
                        class="block mb-4 hover:bg-gray-200 px-4 border-b border-gray-300">
                        Our Management
                    </a>
                    <a href="{{ route('cihas') }}" class="block mb-4 hover:bg-gray-200 px-4 border-b border-gray-300">
                        CIHAS
                    </a>
                </div>
            </div>
            <!--Our Services Div-->
            <div class="group relative cursor-pointer">
                <div>
                    <a>
                        Our Services
                    </a>
                </div>
                <div
                    class="invisible absolute bg-white group-hover:visible w-50 text-sm font-normal pt-8 mx-auto transition-all duration-200 rounded-md shadow-md z-30">
                    <a href="{{ route('opd-ipd') }}" class="block mb-4 hover:bg-gray-200 px-4 border-b border-gray-300">
                        OPD & IPD Services
                    </a>
                    <a href="{{ route('clinics') }}" class="block mb-4 hover:bg-gray-200 px-4 border-b border-gray-300">
                        Clinics
                    </a>
                    <a href="{{ route('specialist-clinics') }}"
                        class="block mb-4 hover:bg-gray-200 px-4 border-b border-gray-300">
                        Specialist Clinics
                    </a>
                </div>
            </div>
            <a href="{{ route('news') }}" class="hover:text-green-700">
                News & Events
            </a>
            <a href="{{ route('internships') }}" class="hover:text-green-700">
                Internships
            </a>
            <a href="{{ route('contact') }}" class="hover:text-green-700">
                Contact Us
            </a>
            <a href="{{ route('donate') }}">
                <button class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 font-semibold">
                    Get Involved through Donation
                </button>
            </a>
        </div>
    </div>
    <!--Small screen menu-->
    <div class="2xl:hidden  max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4">
        <a href="#" class="flex items-center space-x-3 rtl:space-x-reverse">
            <img src="images/logo.png" class="h-8" alt="Logo" loading="lazy" />
            <span class="self-center text-1xl font-semibold whitespace-nowrapwhite">
                St. Hildergard Health Center
            </span>
        </a>
        <button data-collapse-toggle="navbar-hamburger" type="button"
            class="inline-flex items-center justify-center p-2 w-10 h-10 text-sm text-gray-500 rounded-lg hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200"
            aria-controls="navbar-hamburger" aria-expanded="false">
            <span class="sr-only">
                Open main menu
            </span>
            <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 17 14">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M1 1h15M1 7h15M1 13h15" />
            </svg>
        </button>
        <div id="navbar-hamburger" class="hidden w-full flex-col items-center text-sm font-medium text-gray-700 mt-3">
            <ul class="px-6 font-semibold">
                <li class="mb-3">
                    <a href="/" class="hover:text-green-700">
                        Home
                    </a>
                </li>
                <li class="mb-3">
                    <button id="dropdownNavbarLink" data-dropdown-toggle="dropdownNavbar"
                        class="flex gap-3 justify-center">
                        About Us
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4">
                            <path fill-rule="evenodd"
                                d="M4.22 6.22a.75.75 0 0 1 1.06 0L8 8.94l2.72-2.72a.75.75 0 1 1 1.06 1.06l-3.25 3.25a.75.75 0 0 1-1.06 0L4.22 7.28a.75.75 0 0 1 0-1.06Z"
                                clip-rule="evenodd" />
                        </svg>
                    </button>
                    <div id="dropdownNavbar"
                        class="hidden text-center divided-gray-200 bg-white z-20 text-xs w-full pt-4">
                        <a href="{{ route('who-we-are') }}" class="block mb-3 hover:bg-gray-200 px-6">
                            Who we are
                        </a>
                        <a href="{{ route('our-leaders') }}" class="block mb-3 hover:bg-gray-200 px-6">
                            Our Management
                        </a>
                        <a href="{{ route('cihas') }}" class="block mb-3 hover:bg-gray-200 px-6">
                            CIHAS
                        </a>
                    </div>
                </li>
                <li class="mb-3">
                    <button id="dropdownNavbarLink" data-dropdown-toggle="dropdownNavbar2"
                        class="flex gap-3 justify-center">
                        Our Services
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4">
                            <path fill-rule="evenodd"
                                d="M4.22 6.22a.75.75 0 0 1 1.06 0L8 8.94l2.72-2.72a.75.75 0 1 1 1.06 1.06l-3.25 3.25a.75.75 0 0 1-1.06 0L4.22 7.28a.75.75 0 0 1 0-1.06Z"
                                clip-rule="evenodd" />
                        </svg>
                    </button>
                    <div id="dropdownNavbar2"
                        class="hidden text-center divided-gray-200 bg-white z-20 text-xs w-full pt-4">
                        <a href="{{ route('opd-ipd') }}" class="block mb-3 hover:bg-gray-200 px-6">
                            OPD & IPD Services
                        </a>
                        <a href="{{ route('clinics') }}" class="block mb-3 hover:bg-gray-200 px-6">
                            Clinics
                        </a>
                        <a href="{{ route('specialist-clinics') }}" class="block mb-3 hover:bg-gray-200 px-6">
                            Specialist Clinics
                        </a>
                    </div>
                </li>
                <li class="mb-3">
                    <a href="{{ route('news') }}" class="hover:text-green-700">
                        News & Events
                    </a>
                </li>
                <li class="mb-3">
                    <a href="{{ route('internships') }}" class="hover:text-green-700">
                        Internships
                    </a>
                </li>
                <li class="mb-3">
                    <a href="{{ route('contact') }}" class="hover:text-green-700">
                        Contact
                    </a>
                </li>
                <li>
                    <a href="{{ route('donate') }}">
                        <button
                            class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 w-full font-semibold">
                            Get Involved through Donation
                        </button>
                    </a>
                </li>
            </ul>
        </div>
</nav>
