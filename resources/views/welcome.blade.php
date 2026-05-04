@extends('layouts.guest')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-[#1e40af] to-[#1e3a8a] flex items-center justify-center p-6">
    <div class="max-w-md w-full">
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
            <!-- Header -->
            <div class="bg-[#1e40af] text-white p-10 text-center">
                <div class="flex justify-center mb-6">
                    <div class="w-24 h-24 bg-white rounded-3xl flex items-center justify-center text-6xl font-bold text-[#1e40af]">
                        M
                    </div>
                </div>
                <h1 class="text-4xl font-bold">IESTP Marco de Jauja</h1>
                <p class="text-blue-200 mt-2">Instituto de Educación Superior Tecnológico Público</p>
            </div>

            <!-- Contenido -->
            <div class="p-10">
                <h2 class="text-3xl font-bold text-gray-900 text-center mb-2">Bienvenido</h2>
                <p class="text-gray-600 text-center mb-10">Inicia sesión para acceder al sistema de prácticas EFSRT</p>

                <a href="{{ route('login') }}" 
                   class="block w-full bg-[#1e40af] hover:bg-[#1e3a8a] text-white text-center py-5 rounded-2xl font-semibold text-xl transition-all mb-8">
                    Iniciar Sesión
                </a>

                <div class="text-center text-sm text-gray-500">
                    ¿Olvidaste tu contraseña? 
                    <a href="#" class="text-[#1e40af] hover:underline">Recuperar</a>
                </div>
            </div>
        </div>

        <p class="text-center text-white/70 text-sm mt-8">
            © 2026 IESTP Marco de Jauja - Todos los derechos reservados
        </p>
    </div>
</div>
@endsection