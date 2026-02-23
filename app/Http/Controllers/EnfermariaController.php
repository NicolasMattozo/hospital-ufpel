<?php

namespace App\Http\Controllers;

use App\Models\Enfermaria;
use App\Models\Departamento;
use Illuminate\Http\Request;

class EnfermariaController extends Controller
{
    public function index()
    {
        $enfermarias = Enfermaria::with('departamento')->paginate(10);
        return view('enfermarias.index', compact('enfermarias'));
    }

    public function create()
    {
        $departamentos = Departamento::orderBy('nome')->get();
        return view('enfermarias.create', compact('departamentos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_departamento' => 'required|exists:departamento,id_departamento',
            'capacidade' => 'required|integer|min:1'
        ]);

        Enfermaria::create($validated);
        return redirect()->route('enfermarias.index')->with('success', 'Enfermaria criada com sucesso.');
    }

    public function show(Enfermaria $enfermaria)
    {
        return view('enfermarias.show', compact('enfermaria'));
    }

    public function edit(Enfermaria $enfermaria)
    {
        $departamentos = Departamento::orderBy('nome')->get();
        return view('enfermarias.edit', compact('enfermaria', 'departamentos'));
    }

    public function update(Request $request, Enfermaria $enfermaria)
    {
        $validated = $request->validate([
            'id_departamento' => 'required|exists:departamento,id_departamento',
            'capacidade' => 'required|integer|min:1'
        ]);

        $enfermaria->update($validated);
        return redirect()->route('enfermarias.index')->with('success', 'Enfermaria atualizada com sucesso.');
    }

    public function destroy(Enfermaria $enfermaria)
    {
        $enfermaria->delete();
        return redirect()->route('enfermarias.index')->with('success', 'Enfermaria removida com sucesso.');
    }
}
