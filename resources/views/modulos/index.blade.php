@extends('layouts.app')

@section('title', 'Módulos')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold">Módulos</h1>
    <a href="{{ route('modulos.create') }}" class="btn-primary flex items-center gap-2">
        <i class="fas fa-plus"></i> Nuevo Módulo
    </a>
</div>

<div class="card">
    <table class="w-full">
        <thead>
            <tr class="bg-gray-50">
                <th class="text-left p-4">Código</th>
                <th class="text-left p-4">Nombre</th>
                <th class="text-left p-4">Programa</th>
                <th class="text-center p-4">Horas</th>
                <th class="text-center p-4">Créditos</th>
                <th class="text-center p-4">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @foreach($modulos as $modulo)
            <tr>
                <td class="p-4">{{ $modulo->codigo }}</td>
                <td class="p-4">{{ $modulo->nombre }}</td>
                <td class="p-4">{{ $modulo->programaEstudio->nombre ?? 'N/A' }}</td>
                <td class="p-4 text-center">{{ $modulo->horas }}</td>
                <td class="p-4 text-center">{{ $modulo->creditos }}</td>
                <td class="p-4 text-center space-x-3">
                    <a href="{{ route('modulos.edit', $modulo) }}" class="text-blue-600">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form method="POST" action="{{ route('modulos.destroy', $modulo) }}" class="inline" onsubmit="return confirm('Eliminar?')">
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