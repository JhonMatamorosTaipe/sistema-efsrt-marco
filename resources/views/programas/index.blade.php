@extends('layouts.app')

@section('title', 'Programas de Estudio')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold">Programas de Estudio</h1>
    <a href="{{ route('programas.create') }}" class="btn-primary flex items-center gap-2">
        <i class="fas fa-plus"></i> Nuevo Programa
    </a>
</div>

<div class="card">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50">
                    <th class="text-left p-4">Código</th>
                    <th class="text-left p-4">Nombre</th>
                    <th class="text-left p-4">Descripción</th>
                    <th class="text-center p-4">Estado</th>
                    <th class="text-center p-4">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($programas as $programa)
                <tr class="hover:bg-gray-50">
                    <td class="p-4 font-medium">{{ $programa->codigo }}</td>
                    <td class="p-4">{{ $programa->nombre }}</td>
                    <td class="p-4 text-gray-600">{{ Str::limit($programa->descripcion, 60) }}</td>
                    <td class="p-4 text-center">
                        @if($programa->estado)
                            <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs">Activo</span>
                        @else
                            <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-xs">Inactivo</span>
                        @endif
                    </td>
                    <td class="p-4 text-center space-x-2">
                        <a href="{{ route('programas.edit', $programa) }}" class="text-blue-600 hover:text-blue-800">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form method="POST" action="{{ route('programas.destroy', $programa) }}" class="inline" onsubmit="return confirm('¿Eliminar este programa?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection