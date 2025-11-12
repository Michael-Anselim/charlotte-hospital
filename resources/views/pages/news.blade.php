<x-layout>
    <x-slot:title>News</x-slot:title>
    <h1 class="text-2xl font-semibold text-gray-800 text-center py-4">Current News and Events</h1>
    <div class="flex flex-col md:flex-row justify-center gap-20">
        {{-- Look if there is any added post --}}
        @if ($posts->count() > 0)
            <div>
                <article
                    class="bg-[#F8F8F8]  shadow-sm hover:shadow-md transition-all duration-300 overflow-hidden max-w-xl">
                    <img src="{{ asset('storage/' . $posts[0]->image) }}" alt="{{ $posts[0]->title }}"
                        class="size-fit mx-auto" loading="lazy">
                    <div class="p-5">
                        <div class="flex items-center text-gray-500 text-sm mb-2">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                                class="w-4 h-4 mr-1">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm.75-13a.75.75 0 0 0-1.5 0v5c0 .414.336.75.75.75h4a.75.75 0 0 0 0-1.5h-3.25V5Z"
                                    clip-rule="evenodd" />
                            </svg>
                            <time datetime="2025-07-25">
                                {{ $posts[0]->time }}
                            </time>
                        </div>
                        <h2 class="font-semibold mb-3 line-clamp-2 hover:text-green-700">
                            <p>
                                {{ $posts[0]->title }}
                            </p>
                        </h2>
                        <p class="text-justify">
                            {{ $posts[0]->description }}
                        </p>
                    </div>
                </article>
            </div>
        @endif

        <!--Current News Summary Links-->
        <div class="bg-[#F8F8F8] max-w-lg px-6">
            @foreach ($posts->skip(1) as $post)
                <div class="border-b border-gray-200/70 pt-4">
                    <h2 class="font-semibold text-justify mb-3 line-clamp-3 hover:text-green-700 ">
                        <a href="{{ $post->id }}">
                            {{ $post->title }}
                        </a>
                    </h2>
                    <div class="flex items-center justify-end text-gray-400 text-sm mb-1">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                            class="w-4 h-4 mr-1">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm.75-13a.75.75 0 0 0-1.5 0v5c0 .414.336.75.75.75h4a.75.75 0 0 0 0-1.5h-3.25V5Z"
                                clip-rule="evenodd" />
                        </svg>
                        <time datetime="{{ $post->time }}">
                            {{ $post->time }}
                        </time>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-layout>
