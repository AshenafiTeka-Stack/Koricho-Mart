<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name', 'E-Commerce Store') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

    @filamentStyles

</head>

<body class="bg-amber-50 antialiased">
    <!-- Header -->
    <header class="bg-white shadow-md sticky top-0 z-50">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <!-- Top Bar -->
            <div class="flex items-center justify-between py-4">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="text-3xl font-bold text-amber-900">
                        {{ config('app.name') }}
                    </a>

                </div>
                {{-- <div> <span></span> (ቆሪ ቾ - ገ በ ያ)</div> --}}

                <!-- Search Bar (Desktop) -->
                <div class="hidden flex-1 mx-8 lg:block">
                    <livewire:search-bar />
                </div>

                <!-- Right Side -->
                <div class="flex items-center gap-4">
                    @auth('customer')
                        <a href="{{ route('customer.dashboard') }}" class="text-gray-700 hover:text-blue-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600">
                            Login
                        </a>
                    @endauth

                    <!-- Cart -->
                    <livewire:cart-icon />
                </div>
            </div>

            <!-- Navigation -->
            {{-- <nav class="border-t py-4">
                <ul class="flex items-center gap-8">
                    <li>
                        <a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-600 font-medium">
                            Home
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('products.index') }}" class="text-gray-700 hover:text-blue-600 font-medium">
                            Shop
                        </a>
                    </li>
                    @foreach (\App\Models\Category::active()->sorted()->limit(7)->get() as $category)
                        <li>
                            <a href="{{ route('products.index', ['category' => $category->slug]) }}"
                                class="text-gray-700 hover:text-blue-600">
                                {{ $category->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav> --}}

            <nav x-data="{ open: false }" class="border-t py-4">

                <!-- Top bar -->
                <div class="flex items-center justify-between md:hidden">
                    {{-- <span class="font-semibold text-gray-800">Menu</span> --}}

                    <!-- Hamburger button -->
                    <button @click="open = !open" class="text-gray-700 focus:outline-none">
                        <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>

                        <svg x-show="open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Menu items -->
                <ul :class="open ? 'block' : 'hidden'"
                    class="flex flex-col gap-4 mt-4 md:mt-0 md:flex md:flex-row md:items-center md:gap-8 md:block">
                    <li>
                        <a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-600 font-medium">
                            Home
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('products.index') }}" class="text-gray-700 hover:text-blue-600 font-medium">
                            Shop
                        </a>
                    </li>

                    @foreach (\App\Models\Category::active()->sorted()->limit(7)->get() as $category)
                        <li>
                            <a href="{{ route('products.index', ['category' => $category->slug]) }}"
                                class="text-gray-700 hover:text-blue-600">
                                {{ $category->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        {{ $slot }}
    </main>
    @livewire('notifications')


    <!-- Footer -->
    <footer class="bg-amber-900 text-white mt-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-lg font-bold mb-4">{{ config('app.name') }}</h3>
                    <p class="text-gray-300">Your one-stop shop for quality products.</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('products.index') }}" class="text-gray-300 hover:text-white">Shop</a>
                        </li>
                        <li><a href="#" class="text-gray-300 hover:text-white">About Us</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Customer Service</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-300 hover:text-white">Shipping Info</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white">Returns</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white">FAQ</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">My Account</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('customer.dashboard') }}"
                                class="text-gray-300 hover:text-white">Dashboard</a></li>
                        <li><a href="{{ route('customer.orders') }}" class="text-gray-300 hover:text-white">Orders</a>
                        </li>
                        <li><a href="{{ route('customer.profile') }}"
                                class="text-gray-300 hover:text-white">Profile</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-amber-100 mt-8 pt-8 text-center text-gray-300">
                <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
            </div>
        </div>
    </footer>

    @livewireScripts
    @filamentScripts

</body>

</html>




{{-- <!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Account - Koricho Mart</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <div class="p-6 lg:p-8 bg-white border-b border-gray-200">
                        <h1 class="text-2xl font-bold text-gray-900">
                            Welcome, {{ auth()->guard('customer')->user()->name }}!
                        </h1>
                        <p class="mt-2 text-gray-600">
                            You are now logged in to your customer account. okay.
                        </p>
                    </div>

                    <div class="bg-gray-50 bg-opacity-75 backdrop-blur-sm p-6 lg:p-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="p-6 bg-white rounded-lg shadow">
                                <h2 class="text-lg font-semibold text-gray-900">Account Information</h2>
                                <p class="mt-2 text-gray-600">Email: {{ auth()->guard('customer')->user()->email }}</p>
                                <p class="text-gray-600">Phone:
                                    {{ auth()->guard('customer')->user()->phone ?? 'Not set' }}</p>
                            </div>
                            <div class="p-6 bg-white rounded-lg shadow">
                                <h2 class="text-lg font-semibold text-gray-900">Quick Actions</h2>
                                <div class="mt-4 space-y-2">
                                    <a href="#" class="text-blue-600 hover:text-blue-800">View Orders</a>
                                    <br>
                                    <a href="#" class="text-blue-600 hover:text-blue-800">Update Profile</a>
                                    <br>
                                    <a href="{{ route('logout') }}" class="text-blue-600 hover:text-blue-800"
                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                        style="display: none;">
                                        @csrf
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html> --}}
