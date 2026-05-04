@extends('layouts.guest')

@section('title', 'Iniciar Sesión')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-[#1e40af] to-[#1e3a8a] flex items-center justify-center p-6">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-3xl shadow-2xl p-10">
            <div class="text-center mb-10">
                <div class="flex justify-center mb-6">
                    <div class="w-20 h-20 bg-[#1e40af] rounded-2xl flex items-center justify-center text-5xl font-bold text-white">
                        M
                    </div>
                </div>
                <h1 class="text-3xl font-bold text-gray-900">IESTP Marco de Jauja</h1>
                <p class="text-gray-600 mt-2">Inicia sesión</p>
            </div>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Correo Electrónico</label>
                        <input type="email" name="email" value="{{ old('email') }}" 
                               class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:outline-none focus:border-[#1e40af]" required autofocus>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Contraseña</label>
                        <input type="password" name="password" 
                               class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:outline-none focus:border-[#1e40af]" required>
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" name="remember" id="remember" class="w-4 h-4">
                        <label for="remember" class="ml-2 text-sm text-gray-600">Recordarme</label>
                    </div>

                    <button type="submit" 
                            class="w-full bg-[#1e40af] hover:bg-[#1e3a8a] text-white py-4 rounded-2xl font-semibold text-lg transition-all">
                        Iniciar Sesión
                    </button>
                </div>
            </form>

            <div class="text-center mt-8 text-sm text-gray-500">
                ¿Olvidaste tu contraseña? 
                <a href="{{ route('password.request') }}" class="text-[#1e40af] hover:underline">Recuperar</a>
            </div>
        </div>

        <p class="text-center text-white/70 text-sm mt-8">
            © 2026 IESTP Marco de Jauja
        </p>
    </div>
</div>
@endsection