@extends('layouts.app')

@section('title', 'Estudiantes')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold">Estudiantes</h1>
    <a href="{{ route('estudiantes.create') }}" class="btn-primary flex items-center gap-2">
        <i class="fas fa-plus"></i> Nuevo Estudiante
    </a>
</div>

<div class="card">
    <table class="w-full">
        <thead>
            <tr class="bg-gray-50">
                <th class="text-left p-4">DNI</th>
                <th class="text-left p-4">Nombres</th>
                <th class="text-left p-4">Programa</th>
                <th class="text-left p-4">Correo</th>
                <th class="text-center p-4">Estado</th>
                <th class="text-center p-4">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @foreach($estudiantes as $estudiante)
            <tr>
                <td class="p-4">{{ $estudiante->dni }}</td>
                <td class="p-4">{{ $estudiante->nombres }} {{ $estudiante->apellidos }}</td>
                <td class="p-4">{{ $estudiante->programaEstudio->nombre ?? 'N/A' }}</td>
                <td class="p-4">{{ $estudiante->correo }}</td>
                <td class="p-4 text-center">
                    <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs">Activo</span>
                </td>
                <td class="p-4 text-center space-x-3">
                    <a href="{{ route('estudiantes.edit', $estudiante) }}" class="text-blue-600">
                        <i class="fas fa-edit"></i>
                    </a>
                    <a href="{{ route('estudiantes.constancia-general', $estudiante) }}" target="_blank" class="text-red-600">
    <i class="fas fa-file-pdf"></i> Constancia General
</a>
                    <form method="POST" action="{{ route('estudiantes.destroy', $estudiante) }}" class="inline" onsubmit="return confirm('Eliminar?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection