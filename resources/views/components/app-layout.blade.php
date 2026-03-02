<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Neighborboard') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen flex flex-col bg-gray-100">
        <!-- Minimal Header with Logo and Back Button -->
        <header class="bg-white border-b border-gray-200 sticky top-0 z-40">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <!-- Back Button (Mobile/Tablet only) -->
                @php
                    $currentRoute = Route::currentRouteName();

                    // Show back button for detail/secondary pages
                    $showBackRoutes = ['posts.show', 'posts.create', 'profile', 'neighbors'];
                    $showBack = in_array($currentRoute, $showBackRoutes);
                @endphp

                @if($showBack)
                    <button onclick="window.history.back()" class="md:hidden text-2xl text-gray-600 hover:text-gray-900 transition">
                        ←
                    </button>
                @else
                    <div class="md:hidden w-8"></div>
                @endif

                <!-- Logo -->
                <a wire:navigate href="{{ route('home') }}" class="text-2xl font-bold text-blue-600">
                    🏘️
                </a>

                <!-- Desktop Links (hidden on mobile) -->
                <div class="hidden md:flex items-center gap-4">
                    @auth
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="text-sm text-gray-600 hover:text-gray-900 transition">Logout</button>
                        </form>
                    @else
                        <a wire:navigate href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-gray-900">Login</a>
                        <a wire:navigate href="{{ route('register') }}" class="text-sm text-blue-600 hover:text-blue-700">Register</a>
                    @endauth
                </div>
            </div>
        </header>

        <!-- Flash Messages -->
        @if(session('message'))
            <div class="max-w-7xl mx-auto mt-4 px-4 w-full">
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm sm:text-base">
                    {{ session('message') }}
                </div>
            </div>
        @endif

        <!-- Page Content with Smooth Transitions -->
        <main class="flex-grow pb-20 md:pb-0" wire:transition>
            {{ $slot }}
        </main>

        <!-- Desktop Footer (visible on md and up) -->
        <footer class="hidden md:block bg-white border-t border-gray-200 mt-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <div class="grid grid-cols-3 gap-8">
                    <!-- About -->
                    <div>
                        <h3 class="text-base font-semibold text-gray-900 mb-4">🏘️ Neighborboard</h3>
                        <p class="text-sm text-gray-600">Connect with your neighbors and build a stronger community.</p>
                    </div>

                    <!-- Community Stats -->
                    <div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-3">Community</h4>
                        <ul class="space-y-2 text-sm text-gray-600">
                            <li>{{ \App\Models\Neighborhood::count() }} Zones</li>
                            <li>{{ \App\Models\User::count() }} Members</li>
                            <li>{{ \App\Models\Post::count() }} Posts</li>
                        </ul>
                    </div>

                    <!-- Quick Links -->
                    <div>
                        <h4 class="text-sm font-semibold text-gray-900 mb-3">Links</h4>
                        <ul class="space-y-2 text-sm text-gray-600">
                            <li><a wire:navigate href="{{ route('home') }}" class="hover:text-blue-600">Home</a></li>
                            @auth
                                <li><a wire:navigate href="{{ route('neighbors') }}" class="hover:text-blue-600">Neighbors</a></li>
                                <li><a wire:navigate href="{{ route('profile') }}" class="hover:text-blue-600">Profile</a></li>
                            @endauth
                        </ul>
                    </div>
                </div>

                <div class="border-t border-gray-200 mt-8 pt-8">
                    <p class="text-xs text-gray-600 text-center">
                        &copy; 2026 Neighborboard. Made with ❤️ using Laravel & Livewire
                    </p>
                </div>
            </div>
        </footer>

        <!-- Bottom Navigation Bar (Mobile App Style) -->
        @auth
        <nav class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 z-50 md:hidden safe-bottom">
            <div class="flex justify-around items-center h-16">
                <!-- Home -->
                <a wire:navigate href="{{ route('home') }}" class="flex flex-col items-center justify-center flex-1 h-16 text-gray-600 hover:text-blue-600 transition {{ request()->routeIs('home') ? 'text-blue-600 border-t-2 border-blue-600' : '' }}">
                    <span class="text-2xl">🏠</span>
                    <span class="text-xs mt-1">Home</span>
                </a>

                <!-- Create Post -->
                <a wire:navigate href="{{ route('posts.create') }}" class="flex flex-col items-center justify-center flex-1 h-16 text-gray-600 hover:text-blue-600 transition {{ request()->routeIs('posts.create') ? 'text-blue-600 border-t-2 border-blue-600' : '' }}">
                    <span class="text-2xl">✏️</span>
                    <span class="text-xs mt-1">Create</span>
                </a>

                <!-- Neighbors -->
                <a wire:navigate href="{{ route('neighbors') }}" class="flex flex-col items-center justify-center flex-1 h-16 text-gray-600 hover:text-blue-600 transition {{ request()->routeIs('neighbors') ? 'text-blue-600 border-t-2 border-blue-600' : '' }}">
                    <span class="text-2xl">👥</span>
                    <span class="text-xs mt-1">Neighbors</span>
                </a>

                <!-- Profile -->
                <a wire:navigate href="{{ route('profile') }}" class="flex flex-col items-center justify-center flex-1 h-16 text-gray-600 hover:text-blue-600 transition {{ request()->routeIs('profile') ? 'text-blue-600 border-t-2 border-blue-600' : '' }}">
                    <span class="text-2xl">👤</span>
                    <span class="text-xs mt-1">Profile</span>
                </a>

                <!-- Logout (separate) -->
                <form action="{{ route('logout') }}" method="POST" class="flex-1 h-16 flex items-center justify-center">
                    @csrf
                    <button type="submit" class="flex flex-col items-center justify-center text-gray-600 hover:text-red-600 transition w-full h-full">
                        <span class="text-2xl">🚪</span>
                        <span class="text-xs mt-1">Logout</span>
                    </button>
                </form>
            </div>
        </nav>
        @else
        <!-- Guest Bottom Navigation (Mobile Only) -->
        <nav class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 z-50 md:hidden safe-bottom">
            <div class="flex justify-center items-center gap-4 h-16">
                <!-- Login -->
                <a wire:navigate href="{{ route('login') }}" class="flex-1 flex items-center justify-center h-16 text-blue-600 hover:text-blue-700 transition font-medium">
                    🔐 Login
                </a>

                <!-- Register -->
                <a wire:navigate href="{{ route('register') }}" class="flex-1 flex items-center justify-center h-16 bg-blue-600 text-white hover:bg-blue-700 transition font-medium">
                    ✨ Join
                </a>
            </div>
        </nav>
        @endauth
    </div>

    @livewireScripts
    <style>
        /* Safe area for notched devices */
        @supports (padding: max(0px)) {
            .safe-bottom {
                padding-bottom: max(0px, env(safe-area-inset-bottom));
            }
        }

        /* Smooth page transitions with wire:transition */
        [wire\:transition],
        [wire\:transition\.fade],
        [wire\:transition\.in] {
            transition: opacity 0.3s ease-in-out;
        }

        [wire\:transition\.enter],
        [wire\:transition\.in\.enter] {
            opacity: 0;
        }

        [wire\:transition\.enterend],
        [wire\:transition\.in\.enter-from] {
            opacity: 1;
        }

        [wire\:transition\.leave],
        [wire\:transition\.out\.leave] {
            opacity: 1;
        }

        [wire\:transition\.leaveend],
        [wire\:transition\.out\.leave-to] {
            opacity: 0;
        }

        /* Fade in animation for content */
        main {
            animation: fadeIn 0.3s ease-in;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
    </style>
</body>
</html>
