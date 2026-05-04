@extends('layouts.app')

@section('title', 'Nuevo Estudiante')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="card p-8">
        <h1 class="text-2xl font-bold mb-6">Registrar Nuevo Estudiante</h1>

        <form method="POST" action="{{ route('estudiantes.store') }}">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-2">Programa de Estudio</label>
                    <select name="programa_estudio_id" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                        <option value="">Seleccione programa...</option>
                        @foreach($programas as $id => $nombre)
                            <option value="{{ $id }}">{{ $nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">DNI</label>
                    <input type="text" name="dni" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Nombres</label>
                    <input type="text" name="nombres" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Apellidos</label>
                    <input type="text" name="apellidos" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Correo Electrónico</label>
                    <input type="email" name="correo" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Teléfono</label>
                    <input type="text" name="telefono" class="w-full border border-gray-300 rounded-xl px-4 py-3">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-2">Dirección</label>
                    <textarea name="direccion" rows="2" class="w-full border border-gray-300 rounded-xl px-4 py-3"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Fecha de Nacimiento</label>
                    <input type="date" name="fecha_nacimiento" class="w-full border border-gray-300 rounded-xl px-4 py-3">
                </div>
            </div>

            <div class="flex gap-4 mt-8">
                <button type="submit" class="btn-primary px-8 py-3">Guardar Estudiante</button>
                <a href="{{ route('estudiantes.index') }}" class="px-8 py-3 border border-gray-300 rounded-xl hover:bg-gray-50">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection