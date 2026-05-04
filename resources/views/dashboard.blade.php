@extends('layouts.app')

@section('title', 'Dashboard')
@if(auth()->user()->hasRole('Administrador'))
<div class="flex justify-end mb-6">
    <a href="{{ route('usuarios.index') }}" class="bg-[#1e40af] text-white px-6 py-3 rounded-xl hover:bg-[#1e3a8a] flex items-center gap-2">
        <i class="fas fa-user-plus"></i>
        Gestionar Usuarios
    </a>
</div>
@endif
@section('content')
<div class="space-y-8">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>
        <p class="text-gray-600">Bienvenido al Sistema de Gestión de Prácticas EFSRT</p>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-2xl shadow p-6">
            <div class="flex justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Estudiantes</p>
                    <p class="text-4xl font-bold text-[#1e40af] mt-2">{{ \App\Models\Estudiante::count() }}</p>
                </div>
                <i class="fas fa-users text-5xl text-[#1e40af]/10"></i>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow p-6">
            <div class="flex justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Empresas</p>
                    <p class="text-4xl font-bold text-emerald-600 mt-2">{{ \App\Models\Empresa::count() }}</p>
                </div>
                <i class="fas fa-building text-5xl text-emerald-600/10"></i>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow p-6">
            <div class="flex justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Prácticas Activas</p>
                    <p class="text-4xl font-bold text-amber-600 mt-2">
                        {{ \App\Models\Practica::where('condicion', 'en_proceso')->count() }}
                    </p>
                </div>
                <i class="fas fa-briefcase text-5xl text-amber-600/10"></i>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow p-6">
            <div class="flex justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Prácticas Culminadas</p>
                    <p class="text-4xl font-bold text-emerald-600 mt-2">
                        {{ \App\Models\Practica::where('condicion', 'culminada')->count() }}
                    </p>
                </div>
                <i class="fas fa-check-circle text-5xl text-emerald-600/10"></i>
            </div>
        </div>
    </div>

    <!-- Gráficos -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl shadow p-6">
            <h3 class="font-semibold mb-4">Prácticas por Estado</h3>
            <canvas id="practicasChart" height="120"></canvas>
        </div>
        <div class="bg-white rounded-2xl shadow p-6">
            <h3 class="font-semibold mb-4">Estudiantes por Programa</h3>
            <canvas id="programasChart" height="120"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Charts...
</script>
@endsection

