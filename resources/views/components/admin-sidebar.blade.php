            <nav id="page-sidebar"
                class="fixed start-0 top-0 bottom-0 z-50 flex h-full w-full flex-col border-gray-200 bg-white transition-transform duration-300 ease-out lg:w-64 ltr:border-r rtl:border-l"
                x-bind:class="{
                    'ltr:-translate-x-full rtl:translate-x-full': !mobileSidebarOpen,
                    'translate-x-0': mobileSidebarOpen,
                    'lg:ltr:-translate-x-full lg:rtl:translate-x-full': !desktopSidebarOpen,
                    'lg:ltr:translate-x-0 lg:rtl:translate-x-0': desktopSidebarOpen,
                }"
                aria-label="Main Sidebar Navigation">
                <!-- Sidebar Header -->
                <div class="flex h-16 w-full flex-none items-center justify-between px-5 shadow-xs">
                    <!-- Brand -->
                    <a href="javascript:void(0)"
                        class="group inline-flex items-center gap-2 font-semibold text-gray-800 hover:text-gray-600">
                        <span>Admin Panel</span>
                    </a>
                    <!-- END Brand -->

                    <!-- Extra Actions -->
                    <div class="flex items-center">
                        <!-- Close Sidebar on Mobile -->
                        <button type="button"
                            class="ms-3 inline-flex items-center justify-center leading-5 text-gray-800 hover:text-green-600 focus:outline-none active:text-green-800 lg:hidden"
                            x-on:click="mobileSidebarOpen = false">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="hi-solid hi-x-mark inline-block size-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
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
                            <a href="{{ route('admin') }}"
                                class="group flex items-center gap-2 border-r-4 border-green-400 bg-green-50 px-5 py-0.5 text-sm font-medium text-green-900">
                                <span class="flex flex-none items-center opacity-75">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                                    </svg>

                                </span>
                                <span class="grow py-2">Dashboard</span>
                            </a>
                            <a href="{{ route('add-news') }}"
                                class="group flex items-center gap-2 px-5 py-0.5 text-sm font-medium text-gray-700 hover:bg-green-50 hover:text-green-900 active:bg-gray-50">
                                <span class="flex flex-none items-center opacity-75">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" s troke-linejoin="round"
                                            d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>
                                </span>
                                <span class="grow py-2">Create</span>
                            </a>
                            <a href="{{ route('homepage') }}"
                                class="group flex items-center gap-2 px-5 py-0.5 text-sm font-medium text-gray-700 hover:bg-green-50 hover:text-green-900 active:bg-gray-50">
                                <span class="flex flex-none items-center opacity-75">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor"
                                        class="hi-outline hi-home inline-block size-6 text-gray-600">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                                    </svg>
                                </span>
                                <span class="grow py-2">Back to website</span>
                            </a>
                        </nav>
                    </div>
                </div>
                <!-- END Sidebar Navigation -->
            </nav>
