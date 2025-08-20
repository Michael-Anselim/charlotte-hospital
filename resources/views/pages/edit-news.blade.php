<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <title>Edit News & Events</title>
</head>
<body>
<div
  x-data="{ mobileSidebarOpen: false, desktopSidebarOpen: true, darkMode: false, userDropdownOpen: false }"
  x-bind:class="{ 'dark': darkMode }"
>
  <!-- Page Container -->
  <div
    id="page-container"
    class="mx-auto flex min-h-screen w-full min-w-[320px] flex-col bg-gray-100 transition-all duration-300 ease-out lg:ps-64"
    x-bind:class="{ 'lg:ps-64': desktopSidebarOpen }"
  >
    <!-- Page Sidebar -->
    <nav
      id="page-sidebar"
      class="fixed start-0 top-0 bottom-0 z-50 flex h-full w-full flex-col border-gray-200 bg-white transition-transform duration-300 ease-out lg:w-64 ltr:border-r rtl:border-l"
      x-bind:class="{
        'ltr:-translate-x-full rtl:translate-x-full': !mobileSidebarOpen,
        'translate-x-0': mobileSidebarOpen,
        'lg:ltr:-translate-x-full lg:rtl:translate-x-full': !desktopSidebarOpen,
        'lg:ltr:translate-x-0 lg:rtl:translate-x-0': desktopSidebarOpen,
      }"
      aria-label="Main Sidebar Navigation"
    >
      <!-- Sidebar Header -->
      <div
        class="flex h-16 w-full flex-none items-center justify-between px-5 shadow-xs"
      >
        <!-- Brand -->
        <a
          href="javascript:void(0)"
          class="group inline-flex items-center gap-2 font-semibold text-gray-800 hover:text-gray-600"
        >
          <span>Admin Panel</span>
        </a>
        <!-- END Brand -->

        <!-- Extra Actions -->
        <div class="flex items-center">
          <!-- Close Sidebar on Mobile -->
          <button
            type="button"
            class="ms-3 inline-flex items-center justify-center leading-5 text-gray-800 hover:text-green-600 focus:outline-none active:text-green-800 lg:hidden"
            x-on:click="mobileSidebarOpen = false"
          >
            <svg
              xmlns="http://www.w3.org/2000/svg"
              fill="none"
              viewBox="0 0 24 24"
              stroke-width="1.5"
              stroke="currentColor"
              class="hi-solid hi-x-mark inline-block size-5"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M6 18L18 6M6 6l12 12"
              />
            </svg>
          </button>
          <!-- END Close Sidebar on Mobile -->
        </div>
        <!-- END Extra Actions -->
      </div>
      <!-- END Sidebar Header -->

      <!-- Sidebar Navigation -->
      <div class="overflow-y-auto">
        <div class="w-full py-4">
          <nav class="space-y-1">
            <a
              href="{{route('admin')}}"
              class="group flex items-center gap-2 border-r-4 border-green-400 active:bg-green-50 px-5 py-0.5 text-sm font-medium text-green-900"
            >
              <span class="flex flex-none items-center opacity-75">
                <svg
                  xmlns="http://www.w3.org/2000/svg"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke-width="1.5"
                  stroke="currentColor"
                  class="hi-outline hi-home inline-block size-6 text-green-600 "
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"
                  />
                </svg>
              </span>
              <span class="grow py-2">Home</span>
            </a>
            <a
              href="{{route('add-news')}}"
              class="group flex items-center gap-2 border-r-4 border-green-400 active:bg-green-50 px-5 py-0.5 text-sm font-medium text-green-900"
            >
              <span class="flex flex-none items-center opacity-75">
                <svg 
                  xmlns="http://www.w3.org/2000/svg" 
                  fill="none" viewBox="0 0 24 24" 
                  stroke-width="1.5" 
                  stroke="currentColor" 
                  class="size-6">
                  <path stroke-linecap="round" s
                    troke-linejoin="round" 
                    d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" 
                    />
                </svg>
              </span>
              <span class="grow py-2">Create</span>
            </a>
          </nav>
        </div>
      </div>
      <!-- END Sidebar Navigation -->
    </nav>
    <!-- Page Sidebar -->

    <!-- Page Header -->
    <header
      id="page-header"
      class="fixed start-0 end-0 top-0 z-30 flex h-16 flex-none items-center bg-white shadow-xs transition-all duration-300 ease-out lg:ps-64"
      x-bind:class="{ 'lg:ps-64': desktopSidebarOpen }"
    >
      <div
        class="mx-auto flex w-full max-w-7xl justify-between px-4 lg:px-8"
      >
        <!-- Left Section -->
        <div class="flex items-center">
          <!-- Toggle Sidebar on Mobile -->
          <div class="me-2 lg:hidden">
            <button
              type="button"
              class="inline-flex items-center justify-center gap-2 rounded-sm border border-gray-300 bg-white px-3 py-2 leading-6 font-semibold text-gray-800 shadow-xs hover:border-gray-300 hover:bg-gray-100 hover:text-gray-800 hover:shadow-sm focus:ring-3 focus:ring-gray-500/25 focus:outline-none active:border-white active:bg-white active:shadow-none"
              x-on:click="mobileSidebarOpen = true"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 20 20"
                fill="currentColor"
                class="hi-solid hi-menu-alt-1 inline-block size-5"
              >
                <path
                  fill-rule="evenodd"
                  d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5a.75.75 0 01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10z"
                  clip-rule="evenodd"
                />
              </svg>
            </button>
          </div>
          <!-- END Toggle Sidebar on Mobile -->

          <!-- Toggle Sidebar on Desktop -->
          <div class="hidden lg:block">
            <button
              type="button"
              class="inline-flex items-center justify-center gap-2 rounded-sm border border-gray-300 bg-white px-3 py-2 leading-6 font-semibold text-gray-800 shadow-xs hover:border-gray-300 hover:bg-gray-100 hover:text-gray-800 hover:shadow-sm focus:ring-3 focus:ring-gray-500/25 focus:outline-none active:border-white active:bg-white active:shadow-none"
              x-on:click="desktopSidebarOpen = !desktopSidebarOpen"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 20 20"
                fill="currentColor"
                class="hi-solid hi-menu-alt-1 inline-block size-5"
              >
                <path
                  fill-rule="evenodd"
                  d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5a.75.75 0 01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10z"
                  clip-rule="evenodd"
                />
              </svg>
            </button>
          </div>
          <!-- END Toggle Sidebar on Desktop -->
        </div>
        <!-- END Left Section -->

        <!-- Main Section -->
        <div class="flex items-center">
          <!-- Brand -->
          <a
            href="javascript:void(0)"
            class="group inline-flex items-center gap-2 font-semibold text-gray-800 hover:text-gray-600 sm:hidden"
          >
            <svg
              xmlns="http://www.w3.org/2000/svg"
              fill="none"
              viewBox="0 0 24 24"
              stroke-width="1.5"
              stroke="currentColor"
              class="hi-outline hi-video-camera inline-block size-6 text-green-500 transition group-hover:scale-110"
            >
              <path
                stroke-linecap="round"
                d="M15.75 10.5l4.72-4.72a.75.75 0 011.28.53v11.38a.75.75 0 01-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 002.25-2.25v-9a2.25 2.25 0 00-2.25-2.25h-9A2.25 2.25 0 002.25 7.5v9a2.25 2.25 0 002.25 2.25z"
              />
            </svg>
          </a>
          <!-- END Brand -->
        </div>
        <!-- END Main Section -->

        <!-- Right Section -->
        <div class="flex items-center gap-2">
          <!-- User Dropdown -->
          <div class="relative inline-block">
            <!-- Dropdown Toggle Button -->
            <button
              type="button"
              class="inline-flex items-center justify-center rounded-sm border border-gray-300 bg-white px-3 py-2 text-sm leading-5 font-semibold text-gray-800 shadow-xs hover:border-gray-300 hover:bg-gray-100 hover:text-gray-800 hover:shadow-sm focus:ring-3 focus:ring-gray-500/25 focus:outline-none active:border-white active:bg-white active:shadow-none"
              id="tk-dropdown-layouts-user"
              aria-haspopup="true"
              x-bind:aria-expanded="userDropdownOpen"
              x-on:click="userDropdownOpen = true"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 20 20"
                fill="currentColor"
                class="hi-solid hi-user-circle inline-block size-5 sm:hidden"
              >
                <path
                  fill-rule="evenodd"
                  d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-5.5-2.5a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0zM10 12a5.99 5.99 0 00-4.793 2.39A6.483 6.483 0 0010 16.5a6.483 6.483 0 004.793-2.11A5.99 5.99 0 0010 12z"
                  clip-rule="evenodd"
                />
              </svg>
              <span class="hidden sm:inline">User</span>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 20 20"
                fill="currentColor"
                class="hi-solid hi-chevron-down ms-1 hidden size-5 opacity-50 sm:inline-block"
              >
                <path
                  fill-rule="evenodd"
                  d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z"
                  clip-rule="evenodd"
                />
              </svg>
            </button>
            <!-- END Dropdown Toggle Button -->

            <!-- Dropdown -->
            <div
              x-cloak
              x-show="userDropdownOpen"
              x-transition:enter="transition ease-out duration-150"
              x-transition:enter-start="opacity-0 scale-75"
              x-transition:enter-end="opacity-100 scale-100"
              x-transition:leave="transition ease-in duration-100"
              x-transition:leave-start="opacity-100 scale-100"
              x-transition:leave-end="opacity-0 scale-75"
              x-on:click.outside="userDropdownOpen = false"
              role="menu"
              aria-labelledby="tk-dropdown-layouts-user"
              class="absolute end-0 z-1 mt-2 w-48 rounded-sm shadow-xl ltr:origin-top-right rtl:origin-top-left"
            >
              <div
                class="divide-y divide-gray-100 rounded-sm bg-white ring-1 ring-black/5"
              >
                <div class="space-y-1 p-2">
                </div>
                <div class="space-y-1 p-2">
                  <form onsubmit="return false;">
                    <button
                      type="submit"
                      role="menuitem"
                      class="flex w-full items-center gap-2 rounded-sm px-3 py-2 text-start text-sm font-medium text-gray-600 hover:bg-gray-100 hover:text-gray-700 focus:bg-gray-100 focus:text-gray-700 focus:outline-none"
                    >
                      <span>Sign out</span>
                    </button>
                  </form>
                </div>
              </div>
            </div>
            <!-- END Dropdown -->
          </div>
          <!-- END User Dropdown -->
        </div>
        <!-- END Right Section -->
      </div>
    </header>
    <!-- END Page Header -->

    <!-- Page Content -->
    <main
      id="page-content"
      class="flex max-w-full flex-auto flex-col pt-16"
    >
    <div class="px-4 mx-auto pt-8">
      <h1 class="text-2xl font-semibold text-center">Edit New News & Events</h1>
      <p class="text-md pt-4 mb-6 text-center font-medium">Fill the form below to Edit News & Events</p>
      <form action="{{ route('update-news', $post->id) }}"  method="POST" enctype="multipart/form-data" class="shadow-md px-8 py-4 bg-gray-50">
        @csrf
        @method('PUT')
          <div class="flex flex-col md:flex-row items-center gap-6">
            <div class="mb-3">
              <label for="title" class="block mb-3 font-medium">Title</label>
              <input type="text" name="title" id="title" accept="image/*" class="block bg-gray-100 w-xs md:w-sm rounded-md px-3 py-1.5 border border-gray-300" value="{{ $post->title }}">
              @error('title')
                <p class="text-red-600">{{$message}}</p>
              @enderror
            </div>
            <div class="mb-3">
              <label for="image" class="block mb-3 font-medium">Image</label>
              <input type="file" name="image" id="image" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100" value="{{ old($post->image) }}">
                @error('image')
                  <p class="text-red-600">{{$message}}</p>
                @enderror
            </div>
            <div class="mb-3">
              <label for="date" class="block mb-3 font-medium">Time</label>
              <input type="date" name="date" id="date" class="block bg-gray-100 w-xs md:w-sm rounded-lg text-gray-700 px-6 py-1.5 text-sm font-medium border border-gray-300" value="{{  $post->date }}">
              @error('date')
                <p class="text-red-600">{{$message}}</p>
              @enderror
            </div>
          </div>
          <div class="mb-3">
            <label for="description" class="block mb-3 font-medium">Description</label>
            <textarea name="description" id="description" cols="36" rows="10" class="w-sm md:w-7xl border border-gray-300 rounded-md" value="{{ old($post->description) }}"></textarea>
              @error('description')
                <p class="text-red-600">{{$message}}</p>
              @enderror
          </div>
          <div class="mb-3 flex justify-center">
            <button type="submit" class="bg-green-600 px-4 py-2 text-gray-100 font-semibold rounded-md w-sm hover:bg-green-700">Submit</button>
          </div>
      </form>
    </div>
      <!-- END Page Section -->
    </main>
    <!-- END Page Content -->
  </div>
  <!-- END Page Container -->
  <script
  defer
  src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"
></script>
</div>
</body>
</html>