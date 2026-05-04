<?php

namespace App\Http\Controllers;

use App\Models\ProgramaEstudio;
use Illuminate\Http\Request;

class ProgramaEstudioController extends Controller
{
    public function index()
    {
        $programas = ProgramaEstudio::latest()->paginate(10);
        return view('programas.index', compact('programas'));
    }

    public function create()
    {
        return view('programas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'codigo' => 'required|string|unique:programas_estudios,codigo',
            'descripcion' => 'nullable|string',
        ]);

        ProgramaEstudio::create($request->all());

        return redirect()->route('programas.index')
            ->with('success', 'Programa de estudio creado correctamente.');
    }

    public function show(ProgramaEstudio $programa)
    {
        return view('programas.show', compact('programa'));
    }

    public function edit(ProgramaEstudio $programa)
    {
        return view('programas.edit', compact('programa'));
    }

    public function update(Request $request, ProgramaEstudio $programa)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'codigo' => 'required|string|unique:programas_estudios,codigo,' . $programa->id,
            'descripcion' => 'nullable|string',
        ]);

        $programa->update($request->all());

        return redirect()->route('programas.index')
            ->with('success', 'Programa actualizado correctamente.');
    }

    public function destroy(ProgramaEstudio $programa)
    {
        if (!auth()->user()->hasRole('Administrador')) {
            abort(403, 'Solo el Administrador puede eliminar.');
        }

        $programa->delete();
        return redirect()->route('programas.index')
            ->with('success', 'Programa eliminado correctamente.');
    }
}