@extends('layouts.app')

@section('title', 'Prácticas EFSRT')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold">Prácticas Profesionales</h1>
    <a href="{{ route('practicas.create') }}" class="btn-primary flex items-center gap-2">
        <i class="fas fa-plus"></i> Nueva Práctica
    </a>
</div>

<div class="card">
    <table class="w-full">
        <thead>
            <tr class="bg-gray-50">
                <th class="text-left p-4">Estudiante</th>
                <th class="text-left p-4">Empresa</th>
                <th class="text-left p-4">Fechas</th>
                <th class="text-center p-4">Horas</th>
                <th class="text-center p-4">Nota</th>
                <th class="text-center p-4">Condición</th>
                <th class="text-center p-4">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @foreach($practicas as $practica)
            <tr>
                <td class="p-4">{{ $practica->estudiante->nombres ?? 'N/A' }}</td>
                <td class="p-4">{{ $practica->empresa->razon_social ?? 'N/A' }}</td>
                <td class="p-4 text-sm">
                    {{ $practica->fecha_inicio }} → {{ $practica->fecha_fin }}
                </td>
                <td class="p-4 text-center">{{ $practica->horas_realizadas }}</td>
                <td class="p-4 text-center font-bold">{{ $practica->nota_final ?? '-' }}</td>
                <td class="p-4 text-center">
                    <span class="px-3 py-1 text-xs rounded-full 
                        {{ $practica->condicion == 'culminada' ? 'bg-emerald-100 text-emerald-700' : 
                           ($practica->condicion == 'en_proceso' ? 'bg-amber-100 text-amber-700' : 'bg-gray-100 text-gray-700') }}">
                        {{ ucfirst($practica->condicion) }}
                    </span>
                </td>
                <td class="p-4 text-center space-x-3">
                    <a href="{{ route('practicas.edit', $practica) }}" class="text-blue-600">
                        <i class="fas fa-edit"></i>
                    </a>
                    <a href="{{ route('practicas.constancia', $practica) }}" class="text-blue-600" target="_blank">
    <i class="fas fa-file-pdf"></i>
</a>
                    <form method="POST" action="{{ route('practicas.destroy', $practica) }}" class="inline" onsubmit="return confirm('¿Eliminar esta práctica?')">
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