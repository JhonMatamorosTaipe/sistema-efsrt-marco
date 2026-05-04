@extends('layouts.app')

@section('title', 'Nueva Práctica')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="card p-8">
        <h1 class="text-2xl font-bold mb-6">Registrar Nueva Práctica</h1>

        <form method="POST" action="{{ route('practicas.store') }}">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Estudiante -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-2">Estudiante</label>
                    <select name="estudiante_id" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                        <option value="">Seleccione estudiante...</option>
                        @foreach($estudiantes as $id => $nombre)
                            <option value="{{ $id }}">{{ $nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Empresa -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-2">Empresa</label>
                    <select name="empresa_id" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                        <option value="">Seleccione empresa...</option>
                        @foreach($empresas as $id => $nombre)
                            <option value="{{ $id }}">{{ $nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Fechas -->
                <div>
                    <label class="block text-sm font-medium mb-2">Fecha de Inicio</label>
                    <input type="date" name="fecha_inicio" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Fecha de Fin</label>
                    <input type="date" name="fecha_fin" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Horas Realizadas</label>
                    <input type="number" name="horas_realizadas" value="0" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Nota Final</label>
                    <input type="number" step="0.01" name="nota_final" class="w-full border border-gray-300 rounded-xl px-4 py-3" min="0" max="20">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Condición</label>
                    <select name="condicion" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                        <option value="pendiente">Pendiente</option>
                        <option value="en_proceso">En Proceso</option>
                        <option value="culminada">Culminada</option>
                        <option value="desaprobada">Desaprobada</option>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-2">Supervisor</label>
                    <input type="text" name="supervisor" class="w-full border border-gray-300 rounded-xl px-4 py-3">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-2">Módulos Relacionados (mantén Ctrl para seleccionar varios)</label>
                    <select name="modulos[]" multiple class="w-full border border-gray-300 rounded-xl px-4 py-3 h-40">
                        @foreach($modulos as $id => $nombre)
                            <option value="{{ $id }}">{{ $nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-2">Observaciones</label>
                    <textarea name="observaciones" rows="4" class="w-full border border-gray-300 rounded-xl px-4 py-3"></textarea>
                </div>
            </div>

            <div class="flex gap-4 mt-8">
                <button type="submit" class="btn-primary px-8 py-3">Guardar Práctica</button>
                <a href="{{ route('practicas.index') }}" class="px-8 py-3 border border-gray-300 rounded-xl hover:bg-gray-50">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection