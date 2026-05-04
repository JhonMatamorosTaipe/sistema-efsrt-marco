<header class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between shadow-sm">
    <div class="flex items-center gap-4">
        <!-- Botón menú móvil -->
        <button onclick="toggleSidebar()" class="lg:hidden text-gray-600 hover:text-gray-900 mr-4">
            <i class="fas fa-bars text-2xl"></i>
        </button>

        <h2 class="text-2xl font-semibold text-gray-800">@yield('title', 'Dashboard')</h2>
    </div>

    <div class="flex items-center gap-6">
        <!-- Usuario -->
        <div class="flex items-center gap-3">
            <div class="text-right hidden sm:block">
                <p class="font-medium text-sm">{{ auth()->user()->name }}</p>
                <p class="text-xs text-green-600">{{ auth()->user()->roles->pluck('name')->first() ?? 'Usuario' }}</p>
            </div>
            <div
                class="w-9 h-9 bg-[#1e40af] text-white rounded-full flex items-center justify-center font-bold cursor-pointer">
                {{ substr(auth()->user()->name ?? 'U', 0, 1) }}
            </div>
        </div>

        <!-- Logout -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex items-center gap-2 text-red-600 hover:text-red-700 text-sm font-medium">
                <i class="fas fa-sign-out-alt"></i>
                <span class="hidden sm:inline">Salir</span>
            </button>
        </form>
    </div>
</header>

<script>
    function toggleSidebar() {
        const sidebar = document.querySelector('nav');
        sidebar.classList.toggle('-translate-x-full');
    }
</script>