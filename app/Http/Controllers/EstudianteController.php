<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use App\Models\ProgramaEstudio;
use Illuminate\Http\Request;

class EstudianteController extends Controller
{
    public function index()
    {
        $estudiantes = Estudiante::with('programaEstudio')->latest()->paginate(10);
        return view('estudiantes.index', compact('estudiantes'));
    }

    public function create()
    {
        $programas = ProgramaEstudio::where('estado', true)->pluck('nombre', 'id');
        return view('estudiantes.create', compact('programas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'programa_estudio_id' => 'required|exists:programas_estudios,id',
            'dni' => 'required|string|unique:estudiantes,dni',
            'nombres' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'correo' => 'required|email|unique:estudiantes,correo',
            'telefono' => 'nullable|string',
            'direccion' => 'nullable|string',
            'fecha_nacimiento' => 'nullable|date',
        ]);

        Estudiante::create($request->all());

        return redirect()->route('estudiantes.index')
            ->with('success', 'Estudiante registrado correctamente.');
    }

    public function edit(Estudiante $estudiante)
    {
        $programas = ProgramaEstudio::where('estado', true)->pluck('nombre', 'id');
        return view('estudiantes.edit', compact('estudiante', 'programas'));
    }

    public function update(Request $request, Estudiante $estudiante)
    {
        $request->validate([
            'programa_estudio_id' => 'required|exists:programas_estudios,id',
            'dni' => 'required|string|unique:estudiantes,dni,' . $estudiante->id,
            'nombres' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'correo' => 'required|email|unique:estudiantes,correo,' . $estudiante->id,
            'telefono' => 'nullable|string',
            'direccion' => 'nullable|string',
            'fecha_nacimiento' => 'nullable|date',
        ]);

        $estudiante->update($request->all());

        return redirect()->route('estudiantes.index')
            ->with('success', 'Estudiante actualizado correctamente.');
    }

    public function destroy(Estudiante $estudiante)
    {
        if (!auth()->user()->hasRole('Administrador')) {
            abort(403, 'Solo el Administrador puede eliminar registros.');
        }

        $estudiante->delete();
        return redirect()->route('estudiantes.index')
            ->with('success', 'Estudiante eliminado correctamente.');
    }
    //PDF
    public function constanciaGeneral(Estudiante $estudiante)
    {
        $estudiante->load(['practicas.empresa', 'practicas.modulos', 'programaEstudio']);

        $pdf = \PDF::loadView('estudiantes.constancia-general', compact('estudiante'));
        $pdf->setPaper('a4', 'portrait');

        return $pdf->download('constancia-general-' . $estudiante->dni . '.pdf');
    }
}