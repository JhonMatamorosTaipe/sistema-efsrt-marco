<nav class="w-72 bg-white border-r border-gray-200 h-screen overflow-y-auto shadow-sm">
    <div class="p-6 border-b">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-[#1e40af] rounded-xl flex items-center justify-center text-white font-bold text-xl">
                M
            </div>
            <div>
                <h1 class="font-bold text-xl text-[#1e40af]">EFSRT Marco</h1>
                <p class="text-xs text-gray-500">IESTP Marco de Jauja</p>
            </div>
        </div>
    </div>

    <div class="p-4">
        <div class="px-4 py-2 text-xs font-semibold text-gray-500 uppercase tracking-widest mb-2">Menú Principal</div>
        
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-[#1e40af] hover:text-white rounded-xl mb-1 transition-all {{ request()->routeIs('dashboard') ? 'bg-[#1e40af] text-white' : '' }}">
            <i class="fas fa-tachometer-alt w-5"></i>
            <span class="font-medium">Dashboard</span>
        </a>

        <a href="{{ route('programas.index') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-[#1e40af] hover:text-white rounded-xl mb-1 transition-all">
            <i class="fas fa-graduation-cap w-5"></i>
            <span class="font-medium">Programas de Estudio</span>
        </a>

        <a href="{{ route('modulos.index') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-[#1e40af] hover:text-white rounded-xl mb-1 transition-all">
            <i class="fas fa-book w-5"></i>
            <span class="font-medium">Módulos</span>
        </a>

        <a href="{{ route('estudiantes.index') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-[#1e40af] hover:text-white rounded-xl mb-1 transition-all">
            <i class="fas fa-users w-5"></i>
            <span class="font-medium">Estudiantes</span>
        </a>

        <a href="{{ route('empresas.index') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-[#1e40af] hover:text-white rounded-xl mb-1 transition-all">
            <i class="fas fa-building w-5"></i>
            <span class="font-medium">Empresas</span>
        </a>

        <a href="{{ route('practicas.index') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-[#1e40af] hover:text-white rounded-xl mb-1 transition-all">
            <i class="fas fa-briefcase w-5"></i>
            <span class="font-medium">Prácticas EFSRT</span>
        </a>
    </div>

    <div class="absolute bottom-6 w-72 px-6">
        <div class="flex items-center gap-3 px-4 py-3 bg-gray-50 rounded-2xl">
            <div class="w-9 h-9 bg-[#1e40af] text-white rounded-full flex items-center justify-center font-bold">
                {{ substr(auth()->user()->name ?? 'U', 0, 1) }}
            </div>
            <div class="flex-1">
                <p class="font-medium text-sm">{{ auth()->user()->name ?? 'Usuario' }}</p>
                <p class="text-xs text-gray-500">{{ auth()->user()->roles->pluck('name')->first() ?? 'Sin rol' }}</p>
            </div>
        </div>
    </div>
</nav>

@if(auth()->user()->hasRole('Administrador'))
<a href="{{ route('usuarios.index') }}" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-[#1e40af] hover:text-white rounded-xl mb-1 transition-all">
    <i class="fas fa-users-cog w-5"></i>
    <span class="font-medium">Usuarios y Roles</span>
</a>
@endif