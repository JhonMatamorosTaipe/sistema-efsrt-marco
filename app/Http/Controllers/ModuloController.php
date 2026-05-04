<?php

namespace App\Http\Controllers;

use App\Models\Modulo;
use App\Models\ProgramaEstudio;
use Illuminate\Http\Request;

class ModuloController extends Controller
{
    public function index()
    {
        $modulos = Modulo::with('programaEstudio')->latest()->paginate(10);
        return view('modulos.index', compact('modulos'));
    }

    public function create()
    {
        $programas = ProgramaEstudio::where('estado', true)->pluck('nombre', 'id');
        return view('modulos.create', compact('programas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'programa_estudio_id' => 'required|exists:programas_estudios,id',
            'nombre' => 'required|string|max:255',
            'codigo' => 'required|string|unique:modulos,codigo',
            'horas' => 'required|integer|min:1',
            'creditos' => 'required|integer|min:1',
            'descripcion' => 'nullable|string',
        ]);

        Modulo::create($request->all());

        return redirect()->route('modulos.index')
            ->with('success', 'Módulo creado correctamente.');
    }

    public function edit(Modulo $modulo)
    {
        $programas = ProgramaEstudio::where('estado', true)->pluck('nombre', 'id');
        return view('modulos.edit', compact('modulo', 'programas'));
    }

    public function update(Request $request, Modulo $modulo)
    {
        $request->validate([
            'programa_estudio_id' => 'required|exists:programas_estudios,id',
            'nombre' => 'required|string|max:255',
            'codigo' => 'required|string|unique:modulos,codigo,' . $modulo->id,
            'horas' => 'required|integer|min:1',
            'creditos' => 'required|integer|min:1',
            'descripcion' => 'nullable|string',
        ]);

        $modulo->update($request->all());

        return redirect()->route('modulos.index')
            ->with('success', 'Módulo actualizado correctamente.');
    }

    public function destroy(Modulo $modulo)
    {
        if (!auth()->user()->hasRole('Administrador')) {
            abort(403, 'Solo el Administrador puede eliminar registros.');
        }

        $modulo->delete();
        return redirect()->route('modulos.index')
            ->with('success', 'Módulo eliminado correctamente.');
    }
}