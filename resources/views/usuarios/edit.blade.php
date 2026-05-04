@extends('layouts.app')

@section('title', 'Editar Usuario')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="card p-8">
        <h1 class="text-2xl font-bold mb-6">Editar Usuario</h1>

        <form method="POST" action="{{ route('usuarios.update', $user) }}">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-medium mb-2">Nombre Completo</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" 
                           class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Correo Electrónico</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" 
                           class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Nueva Contraseña (dejar en blanco si no quieres cambiar)</label>
                    <input type="password" name="password" class="w-full border border-gray-300 rounded-xl px-4 py-3" minlength="8">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Roles</label>
                    <div class="grid grid-cols-2 gap-4">
                        @foreach($roles as $role)
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="roles[]" value="{{ $role->name }}" 
                                   {{ $user->hasRole($role->name) ? 'checked' : '' }} class="w-4 h-4">
                            <span>{{ $role->name }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <div class="flex gap-4">
                    <button type="submit" class="btn-primary px-8 py-3">Actualizar Usuario</button>
                    <a href="{{ route('usuarios.index') }}" class="px-8 py-3 border border-gray-300 rounded-xl hover:bg-gray-50">Cancelar</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection