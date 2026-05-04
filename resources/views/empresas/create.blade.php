@extends('layouts.app')

@section('title', 'Nueva Empresa')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="card p-8">
        <h1 class="text-2xl font-bold mb-6">Registrar Nueva Empresa</h1>

        <form method="POST" action="{{ route('empresas.store') }}">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium mb-2">RUC</label>
                    <input type="text" name="ruc" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Razón Social</label>
                    <input type="text" name="razon_social" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-2">Dirección</label>
                    <textarea name="direccion" rows="2" class="w-full border border-gray-300 rounded-xl px-4 py-3" required></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Teléfono</label>
                    <input type="text" name="telefono" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Correo</label>
                    <input type="email" name="correo" class="w-full border border-gray-300 rounded-xl px-4 py-3">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Representante</label>
                    <input type="text" name="representante" class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Rubro / Actividad</label>
                    <input type="text" name="rubro" class="w-full border border-gray-300 rounded-xl px-4 py-3">
                </div>
            </div>

            <div class="flex gap-4 mt-8">
                <button type="submit" class="btn-primary px-8 py-3">Guardar Empresa</button>
                <a href="{{ route('empresas.index') }}" class="px-8 py-3 border border-gray-300 rounded-xl hover:bg-gray-50">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection 