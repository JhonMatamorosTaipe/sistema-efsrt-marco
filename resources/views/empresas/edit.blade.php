@extends('layouts.app')

@section('title', 'Editar Empresa')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="card p-8">
        <h1 class="text-2xl font-bold mb-6">Editar Empresa</h1>

        <form method="POST" action="{{ route('empresas.update', $empresa) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium mb-2">RUC</label>
                    <input type="text" name="ruc" value="{{ old('ruc', $empresa->ruc) }}" 
                           class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Razón Social</label>
                    <input type="text" name="razon_social" value="{{ old('razon_social', $empresa->razon_social) }}" 
                           class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-2">Dirección</label>
                    <textarea name="direccion" rows="2" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>{{ old('direccion', $empresa->direccion) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Teléfono</label>
                    <input type="text" name="telefono" value="{{ old('telefono', $empresa->telefono) }}" 
                           class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Correo</label>
                    <input type="email" name="correo" value="{{ old('correo', $empresa->correo) }}" 
                           class="w-full border border-gray-300 rounded-xl px-4 py-3">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Representante</label>
                    <input type="text" name="representante" value="{{ old('representante', $empresa->representante) }}" 
                           class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Rubro / Actividad</label>
                    <input type="text" name="rubro" value="{{ old('rubro', $empresa->rubro) }}" 
                           class="w-full border border-gray-300 rounded-xl px-4 py-3">
                </div>
            </div>

            <div class="flex gap-4 mt-8">
                <button type="submit" class="btn-primary px-8 py-3">Actualizar Empresa</button>
                <a href="{{ route('empresas.index') }}" class="px-8 py-3 border border-gray-300 rounded-xl hover:bg-gray-50">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection