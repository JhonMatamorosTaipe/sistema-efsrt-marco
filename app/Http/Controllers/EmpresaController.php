<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use Illuminate\Http\Request;

class EmpresaController extends Controller
{
    public function index()
    {
        $empresas = Empresa::latest()->paginate(10);
        return view('empresas.index', compact('empresas'));
    }

    public function create()
    {
        return view('empresas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'ruc' => 'required|string|unique:empresas,ruc',
            'razon_social' => 'required|string|max:255',
            'direccion' => 'required|string',
            'telefono' => 'required|string',
            'correo' => 'nullable|email',
            'representante' => 'required|string',
            'rubro' => 'nullable|string',
        ]);

        Empresa::create($request->all());

        return redirect()->route('empresas.index')
            ->with('success', 'Empresa registrada correctamente.');
    }

    public function edit(Empresa $empresa)
    {
        return view('empresas.edit', compact('empresa'));
    }

    public function update(Request $request, Empresa $empresa)
    {
        $request->validate([
            'ruc' => 'required|string|unique:empresas,ruc,' . $empresa->id,
            'razon_social' => 'required|string|max:255',
            'direccion' => 'required|string',
            'telefono' => 'required|string',
            'correo' => 'nullable|email',
            'representante' => 'required|string',
            'rubro' => 'nullable|string',
        ]);

        $empresa->update($request->all());

        return redirect()->route('empresas.index')
            ->with('success', 'Empresa actualizada correctamente.');
    }

    public function destroy(Empresa $empresa)
    {
        if (!auth()->user()->hasRole('Administrador')) {
            abort(403, 'Solo el Administrador puede eliminar registros.');
        }

        $empresa->delete();
        return redirect()->route('empresas.index')
            ->with('success', 'Empresa eliminada correctamente.');
    }
}