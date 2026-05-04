@extends('layouts.app')

@section('title', 'Nuevo Módulo')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="card p-8">
        <h1 class="text-2xl font-bold mb-6">Nuevo Módulo</h1>

        <form method="POST" action="{{ route('modulos.store') }}">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-2">Programa de Estudio</label>
                    <select name="programa_estudio_id" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                        <option value="">Seleccione un programa...</option>
                        @foreach($programas as $id => $nombre)
                            <option value="{{ $id }}">{{ $nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Nombre del Módulo</label>
                    <input type="text" name="nombre" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Código</label>
                    <input type="text" name="codigo" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Horas</label>
                    <input type="number" name="horas" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Créditos</label>
                    <input type="number" name="creditos" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-2">Descripción</label>
                    <textarea name="descripcion" rows="3" class="w-full border border-gray-300 rounded-xl px-4 py-3"></textarea>
                </div>
            </div>

            <div class="flex gap-4 mt-8">
                <button type="submit" class="btn-primary px-8 py-3">Guardar Módulo</button>
                <a href="{{ route('modulos.index') }}" class="px-8 py-3 border border-gray-300 rounded-xl hover:bg-gray-50">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection