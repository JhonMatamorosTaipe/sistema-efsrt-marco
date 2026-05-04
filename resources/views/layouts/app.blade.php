<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - {{ config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-gray-50 font-sans">
    <div class="flex h-screen overflow-hidden">
        <!-- Overlay para móvil -->
        <div id="overlay" onclick="toggleSidebar()" class="hidden lg:hidden fixed inset-0 bg-black/50 z-40"></div>

        <!-- Sidebar -->
        <div id="sidebar" class="w-72 bg-white border-r border-gray-200 h-screen overflow-y-auto shadow-sm fixed lg:static z-50 -translate-x-full lg:translate-x-0 transition-transform duration-300">
            <x-sidebar />
        </div>

        <!-- Contenido Principal -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <x-navbar />

            <main class="flex-1 overflow-auto p-4 lg:p-8 bg-gray-50">
                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-xl mb-6">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-6 py-4 rounded-xl mb-6">{{ session('error') }}</div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }
    </script>
</body>
</html>