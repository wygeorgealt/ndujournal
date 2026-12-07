<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Niger Delta University Law Journal')</title>
    
    <!-- Favicons -->
    <link rel="icon" type="image/x-icon" href="/favicon/favicon.ico">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon/favicon-16x16.png">
    <link rel="apple-touch-icon" href="/favicon/apple-touch-icon.png">
    <link rel="manifest" href="/favicon/site.webmanifest">
    <meta name="theme-color" content="#ffffff">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    @stack('styles')
</head>
<body class="bg-gray-50">
    <div id="scroll-progress" aria-hidden="true"></div>
    <!-- Navigation -->
    <nav x-data="{ mobileMenuOpen: false, searchOpen: false }" class="sticky top-0 z-50 bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <a href="/" class="flex items-center space-x-3">
                    <img src="/logo.png" alt="NDU Law Journal Logo" class="w-10 h-10">
                    <div>
                        <h1 class="font-bold text-gray-900 text-base">NDU Law Journal</h1>
                    </div>
                </a>

                <!-- Main Navigation (Desktop) -->
                <div class="hidden lg:flex items-center space-x-8">
                    <a href="/" class="text-blue-600 font-medium hover:text-blue-700 transition">Home</a>
                    <a href="/current-issue" class="text-gray-700 hover:text-blue-600 transition">Current Issue</a>
                    <a href="/archives" class="text-gray-700 hover:text-blue-600 transition">Archives</a>
                    <a href="/page/editorial-board" class="text-gray-700 hover:text-blue-600 transition">Editorial Board</a>
                    <a href="/page/submission-guidelines" class="text-gray-700 hover:text-blue-600 transition">Submission</a>
                </div>

                <!-- Search and Auth -->
                <div class="flex items-center space-x-4">
                    <!-- Search (Desktop) -->
                    <div class="hidden md:block">
                        <form method="GET" action="/search" class="relative">
                            <input 
                                type="text" 
                                name="q"
                                placeholder="Search articles..." 
                                class="w-64 pl-10 pr-4 py-2 border border-gray-300 rounded-full text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                            >
                            <button type="submit" class="absolute left-0 top-0 p-2">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </button>
                        </form>
                    </div>

                    <!-- Search Button (Mobile) -->
                    <div class="md:hidden flex items-center">
                        <button @click="searchOpen = !searchOpen" class="p-2 text-gray-600 hover:text-blue-600 transition">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </button>
                    </div>

                    <div class="flex items-center space-x-2">
                    @auth
                        <div class="flex items-center space-x-3">
                            <span class="text-sm text-gray-700 hidden lg:block">{{ Auth::user()->initials }}</span>
                            <a href="/profile" class="px-3 py-1.5 md:px-4 md:py-2 bg-blue-600 text-white text-sm font-medium rounded-full hover:bg-blue-700 transition">
                                Profile
                            </a>
                        </div>
                    @endauth
                    
                    @guest
                        <a href="/login" class="text-gray-700 hover:text-blue-600 text-sm font-medium transition hidden sm:block">Login</a>
                        <a href="/register" class="px-3 py-1.5 md:px-4 md:py-2 bg-blue-600 text-white text-sm font-medium rounded-full hover:bg-blue-700 transition">
                            Register
                        </a>
                    @endguest

                    <!-- Mobile Menu Button -->
                    <div class="lg:hidden flex items-center">
                        <button @click="mobileMenuOpen = !mobileMenuOpen" class="p-2 text-gray-600 hover:text-blue-600 transition">
                            <svg class="w-6 h-6" x-show="!mobileMenuOpen" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                            </svg>
                            <svg class="w-6 h-6" x-show="mobileMenuOpen" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    </div>
                </div>
            </div>

            <!-- Mobile Search Bar -->
            <div x-show="searchOpen" 
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="md:hidden pb-4" 
                 style="display: none;"
            >
                <form method="GET" action="/search" class="relative">
                    <input 
                        type="text" 
                        name="q"
                        placeholder="Search articles..." 
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-full text-sm focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                    >
                    <button type="submit" class="absolute left-0 top-0 p-2">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </button>
                </form>
            </div>

            <!-- Mobile Navigation Menu -->
            <div x-show="mobileMenuOpen" 
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="lg:hidden py-4 border-t border-gray-100 space-y-2" 
                 style="display: none;"
            >
                <a href="/" class="block px-4 py-2 text-blue-600 font-medium bg-blue-50 rounded-lg">Home</a>
                <a href="/current-issue" class="block px-4 py-2 text-gray-700 hover:bg-gray-50 rounded-lg transition">Current Issue</a>
                <a href="/archives" class="block px-4 py-2 text-gray-700 hover:bg-gray-50 rounded-lg transition">Archives</a>
                <a href="/page/editorial-board" class="block px-4 py-2 text-gray-700 hover:bg-gray-50 rounded-lg transition">Editorial Board</a>
                <a href="/page/submission-guidelines" class="block px-4 py-2 text-gray-700 hover:bg-gray-50 rounded-lg transition">Submission</a>
                @auth
                    <div class="pt-4 mt-4 border-t border-gray-100">
                        <form method="POST" action="{{ route('logout') }}" class="block">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 text-gray-700 hover:text-red-600 transition">
                                Logout
                            </button>
                        </form>
                    </div>
                @endauth
                @guest
                    <a href="/login" class="block sm:hidden px-4 py-2 text-gray-700 hover:bg-gray-50 rounded-lg transition">Login</a>
                @endguest
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12">
        @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl">
                <div class="flex">
                    <svg class="w-5 h-5 text-red-500 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div>
                        <h3 class="font-semibold text-red-900 mb-2">Errors:</h3>
                        <ul class="list-disc list-inside text-red-700 text-sm space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        @if(session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-xl flex items-start">
                <svg class="w-5 h-5 text-green-500 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <p class="text-green-700 text-sm">{{ session('success') }}</p>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl flex items-start">
                <svg class="w-5 h-5 text-red-500 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <p class="text-red-700 text-sm">{{ session('error') }}</p>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <div>
                    <div class="flex items-center space-x-3 mb-4">
                        <img src="/logo.png" alt="NDU Law Journal Logo" class="w-10 h-10 rounded-lg">
                        <span class="font-bold text-lg">NDU Law Journal</span>
                    </div>
                    <p class="text-sm text-gray-400 leading-relaxed">
                        The official peer-reviewed journal of the Faculty of Law, Niger Delta University
                    </p>
                </div>
                
                <div>
                    <h3 class="font-bold mb-4 text-white">Journal</h3>
                    <ul class="text-sm text-gray-400 space-y-2">
                        <li><a href="/" class="hover:text-white transition">Home</a></li>
                        <li><a href="/current-issue" class="hover:text-white transition">Current Issue</a></li>
                        <li><a href="/archives" class="hover:text-white transition">Archives</a></li>
                        <li><a href="/page/about" class="hover:text-white transition">About</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="font-bold mb-4 text-white">Information</h3>
                    <ul class="text-sm text-gray-400 space-y-2">
                        <li><a href="/page/editorial-board" class="hover:text-white transition">Editorial Board</a></li>
                        <li><a href="/page/submission-guidelines" class="hover:text-white transition">Submission Guidelines</a></li>
                        <li><a href="/page/peer-review" class="hover:text-white transition">Peer Review</a></li>
                        <li><a href="/page/contact" class="hover:text-white transition">Contact Us</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="font-bold mb-4 text-white">Contact</h3>
                    <div class="text-sm text-gray-400 space-y-2">
                        <p>Niger Delta University <br>Wilberforce Island,<br>Bayelsa State, Nigeria</p>
                        <p>Email: journal@ndu.edu.ng</p>
                        <p>Phone: +2348033036092</p>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-sm text-gray-400 mb-4 md:mb-0">
                    © {{ date('Y') }} Niger Delta University Law Journal. All rights reserved.
                </p>
                <div class="flex space-x-6 text-sm text-gray-400">
                    <a href="#" class="hover:text-white transition">Powered By Kantrol Works</a>
                </div>
            </div>
        </div>
    </footer>

    <button id="back-to-top" type="button" aria-label="Back to top">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path>
        </svg>
    </button>

    @livewireScripts
    @stack('scripts')
</body>
</html>