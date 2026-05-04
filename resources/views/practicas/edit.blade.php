@extends('layouts.app')

@section('title', 'Editar Práctica')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="card p-8">
        <h1 class="text-2xl font-bold mb-6">Editar Práctica</h1>

        <form method="POST" action="{{ route('practicas.update', $practica) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-2">Estudiante</label>
                    <select name="estudiante_id" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                        @foreach($estudiantes as $id => $nombre)
                            <option value="{{ $id }}" {{ $practica->estudiante_id == $id ? 'selected' : '' }}>{{ $nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-2">Empresa</label>
                    <select name="empresa_id" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                        @foreach($empresas as $id => $nombre)
                            <option value="{{ $id }}" {{ $practica->empresa_id == $id ? 'selected' : '' }}>{{ $nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Fecha de Inicio</label>
                    <input type="date" name="fecha_inicio" value="{{ old('fecha_inicio', $practica->fecha_inicio) }}" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Fecha de Fin</label>
                    <input type="date" name="fecha_fin" value="{{ old('fecha_fin', $practica->fecha_fin) }}" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Horas Realizadas</label>
                    <input type="number" name="horas_realizadas" value="{{ old('horas_realizadas', $practica->horas_realizadas) }}" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Nota Final</label>
                    <input type="number" step="0.01" name="nota_final" value="{{ old('nota_final', $practica->nota_final) }}" class="w-full border border-gray-300 rounded-xl px-4 py-3" min="0" max="20">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Condición</label>
                    <select name="condicion" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                        <option value="pendiente" {{ $practica->condicion == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                        <option value="en_proceso" {{ $practica->condicion == 'en_proceso' ? 'selected' : '' }}>En Proceso</option>
                        <option value="culminada" {{ $practica->condicion == 'culminada' ? 'selected' : '' }}>Culminada</option>
                        <option value="desaprobada" {{ $practica->condicion == 'desaprobada' ? 'selected' : '' }}>Desaprobada</option>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-2">Supervisor</label>
                    <input type="text" name="supervisor" value="{{ old('supervisor', $practica->supervisor) }}" class="w-full border border-gray-300 rounded-xl px-4 py-3">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-2">Módulos Relacionados</label>
                    <select name="modulos[]" multiple class="w-full border border-gray-300 rounded-xl px-4 py-3 h-40">
                        @foreach($modulos as $id => $nombre)
                            <option value="{{ $id }}" {{ in_array($id, $practica->modulos->pluck('id')->toArray()) ? 'selected' : '' }}>
                                {{ $nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-2">Observaciones</label>
                    <textarea name="observaciones" rows="4" class="w-full border border-gray-300 rounded-xl px-4 py-3">{{ old('observaciones', $practica->observaciones) }}</textarea>
                </div>
            </div>

            <div class="flex gap-4 mt-8">
                <button type="submit" class="btn-primary px-8 py-3">Actualizar Práctica</button>
                <a href="{{ route('practicas.index') }}" class="px-8 py-3 border border-gray-300 rounded-xl hover:bg-gray-50">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection