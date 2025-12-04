<x-layout>
    <div class="mx-auto max-w-7xl py-8 px-4">
        {{-- Header --}}
        <div class="mb-10">
            <h1 class="text-4xl font-extrabold text-gray-900 mb-2">Latest Posts</h1>
            <p class="text-gray-600">Discover the newest content from our community</p>
        </div>

        {{-- Posts Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($posts as $post)
                <article class="bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden border border-gray-100 group">
                    {{-- Image placeholder or featured image --}}
                    @if($post->image)
                        <div class="h-48 overflow-hidden">
                            <img src="{{ asset('storage/' . $post->image) }}" 
                                alt="{{ $post->title }}"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                        </div>
                    @else
                        <div class="h-48 bg-gradient-to-br from-indigo-400 to-purple-500 flex items-center justify-center">
                            <svg class="w-16 h-16 text-white opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                    @endif

                    <div class="p-6">
                        {{-- Title --}}
                        <h2 class="font-bold text-xl text-gray-900 mb-3 line-clamp-2 group-hover:text-indigo-600 transition">
                            {{ $post->title }}
                        </h2>

                        {{-- Author and date --}}
                        <div class="flex items-center gap-2 text-xs text-gray-500 mb-4">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span>{{ $post->created_at->diffForHumans() }}</span>
                        </div>

                        {{-- Body preview --}}
                        <p class="text-gray-600 text-sm leading-relaxed line-clamp-3">
                            {{ Str::words($post->body, 15) }}
                        </p>

                        {{-- Read more link --}}
                        <a href="#" class="inline-flex items-center gap-2 text-indigo-600 font-semibold text-sm mt-4 group-hover:gap-3 transition-all">
                            Read more
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-12">
            {{ $posts->links() }}
        </div>
    </div>
</x-layout>
