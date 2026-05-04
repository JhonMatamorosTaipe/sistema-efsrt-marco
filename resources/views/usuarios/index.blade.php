@extends('layouts.app')

@section('title', 'Usuarios')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold">Gestión de Usuarios</h1>
    <a href="{{ route('usuarios.create') }}" class="btn-primary flex items-center gap-2">
        <i class="fas fa-plus"></i> Nuevo Usuario
    </a>
</div>

<div class="card">
    <table class="w-full">
        <thead>
            <tr class="bg-gray-50">
                <th class="text-left p-4">Nombre</th>
                <th class="text-left p-4">Correo</th>
                <th class="text-left p-4">Roles</th>
                <th class="text-center p-4">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @foreach($users as $user)
            <tr>
                <td class="p-4">{{ $user->name }}</td>
                <td class="p-4">{{ $user->email }}</td>
                <td class="p-4">
                    @foreach($user->roles as $role)
                        <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs mr-1">{{ $role->name }}</span>
                    @endforeach
                </td>
                <td class="p-4 text-center space-x-3">
                    <a href="{{ route('usuarios.edit', $user) }}" class="text-blue-600">
                        <i class="fas fa-edit"></i>
                    </a>
                    @if($user->id !== 1)
                    <form method="POST" action="{{ route('usuarios.destroy', $user) }}" class="inline" onsubmit="return confirm('¿Eliminar usuario?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection