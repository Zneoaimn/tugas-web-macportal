<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MacPortal')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<!-- Ubah background body jadi warna khas Apple: #f5f5f7 -->
<body class="bg-[#f5f5f7] text-gray-800 flex flex-col min-h-screen font-sans antialiased">

    <!-- Navbar: Hitam transparan efek kaca -->
    <nav class="bg-black/80 backdrop-blur-md shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <!-- Logo text jadi putih -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="text-xl font-bold tracking-tight text-white">
                         MacPortal
                    </a>
                </div>
                
                <!-- Menu Links text jadi abu-abu ke putih -->
                <div class="hidden md:flex space-x-8">
                    <a href="{{ route('home') }}" class="text-gray-300 hover:text-white transition duration-300">Home</a>
                    <a href="{{ route('about') }}" class="text-gray-300 hover:text-white transition duration-300">About</a>
                    <a href="{{ route('blog') }}" class="text-gray-300 hover:text-white transition duration-300">Blog</a>
                    <a href="{{ route('contact') }}" class="text-gray-300 hover:text-white transition duration-300">Contact</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer: Menyatu dengan background body -->
    <footer class="bg-[#f5f5f7] text-gray-500 py-8 text-center text-sm border-t border-gray-200">
        <div class="max-w-7xl mx-auto px-4">
            <p>&copy; 2026 Kelompok 1 Pemrograman Web Lanjut. All rights reserved.</p>
            <p class="mt-2">Didesain dengan <span class="font-medium text-gray-700">Laravel 13</span> & <span class="font-medium text-gray-700">TailwindCSS</span>.</p>
        </div>
    </footer>

</body>
</html>