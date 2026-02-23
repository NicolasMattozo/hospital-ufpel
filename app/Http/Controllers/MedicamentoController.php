<?php

namespace App\Http\Controllers;

use App\Models\Medicamento;
use Illuminate\Http\Request;

class MedicamentoController extends Controller
{
    public function index()
    {
        $medicamentos = Medicamento::paginate(10);
        return view('medicamentos.index', compact('medicamentos'));
    }

    public function create()
    {
        return view('medicamentos.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fabricante' => 'required|string|max:255',
            'principio_ativo' => 'required|string|max:255',
            'dosagem' => 'required|string|max:255'
        ]);
        Medicamento::create($validated);
        return redirect()->route('medicamentos.index')->with('success', 'Medicamento registrado.');
    }

    public function show(Medicamento $medicamento)
    {
        return view('medicamentos.show', compact('medicamento'));
    }

    public function edit(Medicamento $medicamento)
    {
        return view('medicamentos.edit', compact('medicamento'));
    }

    public function update(Request $request, Medicamento $medicamento)
    {
        $validated = $request->validate([
            'fabricante' => 'required|string|max:255',
            'principio_ativo' => 'required|string|max:255',
            'dosagem' => 'required|string|max:255'
        ]);
        $medicamento->update($validated);
        return redirect()->route('medicamentos.index')->with('success', 'Medicamento atualizado.');
    }

    public function destroy(Medicamento $medicamento)
    {
        $medicamento->delete();
        return redirect()->route('medicamentos.index')->with('success', 'Medicamento removido.');
    }
}
