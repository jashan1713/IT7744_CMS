<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ env('APP_NAME') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gradient-to-br from-slate-50 to-slate-100 text-slate-900 min-h-screen">
    <header class="bg-white border-b border-slate-200 sticky top-0 z-50 backdrop-blur-sm bg-white/95">
        <nav class="p-4 max-w-7xl mx-auto">
            <div class="flex items-center justify-between">
                {{-- Logo/Brand --}}
                <a href="{{ route('posts.index') }}" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-xl flex items-center justify-center transform group-hover:scale-110 transition shadow-lg">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                    </div>
                    <span class="text-xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                       CMS
                    </span>
                </a>

                {{-- Guest Links --}}
                @guest
                <div class="flex items-center gap-3">
                    <a href="{{ route('login') }}" class="px-5 py-2 text-slate-700 font-semibold hover:text-indigo-600 transition">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="px-5 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-semibold rounded-xl hover:from-indigo-700 hover:to-purple-700 transform hover:scale-105 transition shadow-lg">
                        Get Started
                    </a>
                </div>
                @endguest

                {{-- Authenticated User Menu --}}
                @auth
                <div x-data="{ open: false }" class="relative">
                    {{-- Profile Button --}}
                    <button @click="open = !open" 
                            @click.outside="open = false" 
                            class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-slate-100 transition group">
                        <div class="text-right hidden sm:block">
                            <p class="text-sm font-semibold text-slate-900">{{ Auth::user()->username }}</p>
                            <p class="text-xs text-slate-500">{{ ucfirst(Auth::user()->role ?? 'user') }}</p>
                        </div>
                        <div class="relative">
                            <img src="{{ auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : asset('img/img_avatar2.png') }}"
                                 alt="Profile"
                                 class="w-10 h-10 rounded-full object-cover border-2 border-indigo-100 group-hover:border-indigo-300 transition ring-2 ring-transparent group-hover:ring-indigo-100">
                            <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-emerald-500 border-2 border-white rounded-full"></div>
                        </div>
                        <svg class="w-5 h-5 text-slate-400 transform transition" 
                             :class="{ 'rotate-180': open }"
                             fill="none" 
                             stroke="currentColor" 
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    {{-- Dropdown Menu --}}
                    <div x-show="open" 
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         class="absolute right-0 mt-3 w-64 bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden"
                         style="display: none;">
                        
                        {{-- User Info Header --}}
                        <div class="bg-gradient-to-br from-indigo-50 to-purple-50 px-5 py-4 border-b border-slate-200">
                            <p class="font-bold text-slate-900">{{ Auth::user()->username }}</p>
                            <p class="text-sm text-slate-600">{{ Auth::user()->email }}</p>
                        </div>

                        {{-- Menu Items --}}
                        <div class="py-2">
                            @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-5 py-3 hover:bg-indigo-50 transition group">
                                <div class="w-8 h-8 bg-indigo-100 rounded-lg flex items-center justify-center group-hover:bg-indigo-200 transition">
                                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-900">Admin Panel</p>
                                    <p class="text-xs text-slate-500">Manage site settings</p>
                                </div>
                            </a>
                            @endif

                            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-5 py-3 hover:bg-slate-50 transition group">
                                <div class="w-8 h-8 bg-slate-100 rounded-lg flex items-center justify-center group-hover:bg-slate-200 transition">
                                    <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-900">Dashboard</p>
                                    <p class="text-xs text-slate-500">View your posts</p>
                                </div>
                            </a>

                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-5 py-3 hover:bg-slate-50 transition group">
                                <div class="w-8 h-8 bg-slate-100 rounded-lg flex items-center justify-center group-hover:bg-slate-200 transition">
                                    <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-900">Edit Profile</p>
                                    <p class="text-xs text-slate-500">Update your info</p>
                                </div>
                            </a>
                        </div>

                        {{-- Logout --}}
                        <div class="border-t border-slate-200">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button class="w-full flex items-center gap-3 px-5 py-3 hover:bg-red-50 transition group text-left">
                                    <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center group-hover:bg-red-200 transition">
                                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-red-600">Logout</p>
                                        <p class="text-xs text-red-500">Sign out of your account</p>
                                    </div>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endauth
            </div>
        </nav>
    </header>

    <main class="py-8 px-4 mx-auto max-w-7xl">
        {{ $slot }}
    </main>

    {{-- Footer --}}
    <footer class="bg-white border-t border-slate-200 mt-20">
        <div class="max-w-7xl mx-auto px-4 py-8">
            <div class="text-center text-slate-600 text-sm">
                <p>&copy; {{ date('Y') }} {{ env('APP_NAME', 'App') }}. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>
