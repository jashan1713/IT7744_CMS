<x-layout>
    <div class="mx-auto max-w-6xl py-8 px-4">
        {{-- Header Section --}}
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-4xl font-extrabold text-gray-900">
                        Hey, {{ auth()->user()->username }}! 
                    </h1>
                    <p class="text-gray-600 mt-2">
                        <span class="font-semibold text-indigo-600">{{ $posts->total() }}</span> posts and counting
                    </p>
                </div>
            </div>
        </div>

        {{-- Flash message --}}
        @if (session('success'))
            <x-flashMsg msg="{{ session('success') }}" />
        @elseif (session('delete'))
            <x-flashMsg msg="{{ session('delete') }}" bg="bg-red-500" />
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Create Post Form - Takes 2 columns --}}
            <div class="lg:col-span-2">
                <div class="bg-gradient-to-br from-indigo-50 to-purple-50 rounded-2xl p-8 shadow-lg border border-indigo-100">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 bg-indigo-600 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900">Create New Post</h2>
                    </div>

                    <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                        @csrf

                        {{-- Title --}}
                        <div>
                            <label for="title" class="block text-sm font-bold text-gray-700 mb-2">Title</label>
                            <input id="title"
                                type="text"
                                name="title"
                                value="{{ old('title') }}"
                                placeholder="What's your post about?"
                                class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition @error('title') border-red-400 @enderror">
                            @error('title') <p class="text-red-600 text-sm mt-2 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                </svg>
                                {{ $message }}
                            </p> @enderror
                        </div>

                        {{-- Body --}}
                        <div>
                            <label for="body" class="block text-sm font-bold text-gray-700 mb-2">Content</label>
                            <textarea id="body"
                                name="body"
                                rows="6"
                                placeholder="Share your thoughts..."
                                class="w-full px-4 py-3 bg-white border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition resize-none @error('body') border-red-400 @enderror">{{ old('body') }}</textarea>
                            @error('body') <p class="text-red-600 text-sm mt-2 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                </svg>
                                {{ $message }}
                            </p> @enderror
                        </div>

                        {{-- Featured image --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Featured Image</label>
                            <div class="relative">
                                <input type="file" 
                                    name="image" 
                                    class="block w-full text-sm text-gray-600 file:mr-4 file:py-3 file:px-6 file:rounded-lg file:border-0 file:bg-indigo-600 file:text-white file:font-semibold hover:file:bg-indigo-700 cursor-pointer">
                            </div>
                            @error('image') <p class="text-red-600 text-sm mt-2 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                </svg>
                                {{ $message }}
                            </p> @enderror
                        </div>

                        <button type="submit" class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold py-3 px-6 rounded-xl hover:from-indigo-700 hover:to-purple-700 transform hover:scale-[1.02] transition shadow-lg">
                            Publish Post
                        </button>
                    </form>
                </div>
            </div>

            {{-- Quick Stats Sidebar --}}
            <div class="space-y-6">
                <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100">
                    <h3 class="font-bold text-gray-900 mb-4">Quick Stats</h3>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600">Total Posts</span>
                            <span class="font-bold text-2xl text-indigo-600">{{ $posts->total() }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Show user's posts --}}
        <div class="mt-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-6">Your Posts</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($posts as $post)
                    <div class="bg-white rounded-xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden border border-gray-100 group">
                        <x-postCard :post="$post">
                            <div class="flex gap-2 p-4 bg-gray-50 border-t">
                                <a href="{{route('posts.edit', $post)}}"
                                   class="flex-1 text-center bg-emerald-500 hover:bg-emerald-600 text-white font-semibold py-2 px-4 rounded-lg transition transform hover:scale-105">
                                    Edit
                                </a>
                                <form action="{{ route('posts.destroy', $post) }}" method="post" class="flex-1">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full bg-rose-500 hover:bg-rose-600 text-white font-semibold py-2 px-4 rounded-lg transition transform hover:scale-105">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </x-postCard>
                    </div>
                @endforeach
            </div>

            <div class="mt-10">
                {{ $posts->links() }}
            </div>
        </div>
    </div>
</x-layout>
