<?php

namespace App\Http\Controllers;

use App\Models\Practica;
use App\Models\Estudiante;
use App\Models\Empresa;
use App\Models\Modulo;
use Illuminate\Http\Request;

class PracticaController extends Controller
{
    public function index()
    {
        $practicas = Practica::with(['estudiante', 'empresa'])->latest()->paginate(10);
        return view('practicas.index', compact('practicas'));
    }

    public function create()
    {
        $estudiantes = Estudiante::pluck('nombres', 'id')->map(function ($nombre, $id) {
            return $nombre . ' - DNI: ' . Estudiante::find($id)->dni;
        });
        $empresas = Empresa::pluck('razon_social', 'id');
        $modulos = Modulo::pluck('nombre', 'id');
        return view('practicas.create', compact('estudiantes', 'empresas', 'modulos'));
    }

    public function store(Request $request)
    {
        // Debug temporal
        // dd($request->all());

        $validated = $request->validate([
            'estudiante_id' => 'required|exists:estudiantes,id',
            'empresa_id' => 'required|exists:empresas,id',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after:fecha_inicio',
            'horas_realizadas' => 'required|integer|min:1',
            'nota_final' => 'nullable|numeric|between:0,20',
            'condicion' => 'required|in:pendiente,en_proceso,culminada,desaprobada',
            'supervisor' => 'nullable|string|max:255',
            'cargo_supervisor' => 'nullable|string|max:255',
            'observaciones' => 'nullable|string',
            'modulos' => 'nullable|array',
        ]);

        try {
            $practica = Practica::create($validated);

            if ($request->has('modulos')) {
                $practica->modulos()->sync($request->modulos);
            }

            return redirect()->route('practicas.index')
                ->with('success', 'Práctica registrada correctamente.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al guardar: ' . $e->getMessage());
        }
    }

    public function edit(Practica $practica)
    {
        $estudiantes = Estudiante::pluck('nombres', 'id');
        $empresas = Empresa::pluck('razon_social', 'id');
        $modulos = Modulo::pluck('nombre', 'id');
        $practica->load('modulos');
        return view('practicas.edit', compact('practica', 'estudiantes', 'empresas', 'modulos'));
    }

    public function update(Request $request, Practica $practica)
    {
        $request->validate([
            'estudiante_id' => 'required|exists:estudiantes,id',
            'empresa_id' => 'required|exists:empresas,id',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after:fecha_inicio',
            'horas_realizadas' => 'required|integer',
            'nota_final' => 'nullable|numeric|between:0,20',
            'condicion' => 'required|in:pendiente,en_proceso,culminada,desaprobada',
            'supervisor' => 'nullable|string',
            'cargo_supervisor' => 'nullable|string',
            'observaciones' => 'nullable|string',
            'modulos' => 'nullable|array'
        ]);

        $practica->update($request->except('modulos'));

        if ($request->has('modulos')) {
            $practica->modulos()->sync($request->modulos);
        }

        return redirect()->route('practicas.index')
            ->with('success', 'Práctica actualizada correctamente.');
    }

    public function destroy(Practica $practica)
    {
        if (!auth()->user()->hasRole('Administrador')) {
            abort(403, 'Solo el Administrador puede eliminar registros.');
        }

        $practica->delete();
        return redirect()->route('practicas.index')
            ->with('success', 'Práctica eliminada correctamente.');
    }
    //generar pdf
    public function generarConstancia(Practica $practica)
    {
        $pdf = \PDF::loadView('practicas.constancia', compact('practica'));
        $pdf->setPaper('a4', 'portrait');
        return $pdf->download('constancia-practica-' . $practica->id . '.pdf');
    }
}