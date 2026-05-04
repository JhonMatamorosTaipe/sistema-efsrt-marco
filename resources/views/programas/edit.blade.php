@extends('layouts.app')

@section('title', 'Editar Programa')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="card p-8">
        <h1 class="text-2xl font-bold mb-6">Editar Programa de Estudio</h1>

        <form method="POST" action="{{ route('programas.update', $programa) }}">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-medium mb-2">Nombre del Programa</label>
                    <input type="text" name="nombre" value="{{ old('nombre', $programa->nombre) }}" 
                           class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:border-[#1e40af]"
                           required>
                    @error('nombre')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Código</label>
                    <input type="text" name="codigo" value="{{ old('codigo', $programa->codigo) }}" 
                           class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:border-[#1e40af]"
                           required>
                    @error('codigo')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Descripción</label>
                    <textarea name="descripcion" rows="4"
                              class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:border-[#1e40af]">{{ old('descripcion', $programa->descripcion) }}</textarea>
                </div>

                <div class="flex gap-4">
                    <button type="submit" class="btn-primary px-8 py-3">
                        Actualizar Programa
                    </button>
                    <a href="{{ route('programas.index') }}" 
                       class="px-8 py-3 border border-gray-300 rounded-xl hover:bg-gray-50">
                        Cancelar
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection