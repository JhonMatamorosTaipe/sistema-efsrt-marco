@extends('layouts.app')

@section('title', 'Empresas')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold">Empresas</h1>
    <a href="{{ route('empresas.create') }}" class="btn-primary flex items-center gap-2">
        <i class="fas fa-plus"></i> Nueva Empresa
    </a>
</div>

<div class="card">
    <table class="w-full">
        <thead>
            <tr class="bg-gray-50">
                <th class="text-left p-4">RUC</th>
                <th class="text-left p-4">Razón Social</th>
                <th class="text-left p-4">Representante</th>
                <th class="text-left p-4">Teléfono</th>
                <th class="text-center p-4">Estado</th>
                <th class="text-center p-4">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @foreach($empresas as $empresa)
            <tr>
                <td class="p-4">{{ $empresa->ruc }}</td>
                <td class="p-4">{{ $empresa->razon_social }}</td>
                <td class="p-4">{{ $empresa->representante }}</td>
                <td class="p-4">{{ $empresa->telefono }}</td>
                <td class="p-4 text-center">
                    <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs">Activo</span>
                </td>
                <td class="p-4 text-center space-x-3">
                    <a href="{{ route('empresas.edit', $empresa) }}" class="text-blue-600">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form method="POST" action="{{ route('empresas.destroy', $empresa) }}" class="inline" onsubmit="return confirm('Eliminar?')">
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