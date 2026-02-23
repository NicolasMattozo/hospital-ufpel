<?php

namespace App\Http\Controllers;

use App\Models\Especialidade;
use Illuminate\Http\Request;

class EspecialidadeController extends Controller
{
    public function index()
    {
        $especialidades = Especialidade::paginate(10);
        return view('especialidades.index', compact('especialidades'));
    }

    public function create()
    {
        return view('especialidades.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome_especialidade' => 'required|string|max:255'
        ]);

        Especialidade::create($validated);
        return redirect()->route('especialidades.index')->with('success', 'Especialidade criada com sucesso.');
    }

    public function show(Especialidade $especialidade)
    {
        return view('especialidades.show', compact('especialidade'));
    }

    public function edit(Especialidade $especialidade)
    {
        return view('especialidades.edit', compact('especialidade'));
    }

    public function update(Request $request, Especialidade $especialidade)
    {
        $validated = $request->validate([
            'nome_especialidade' => 'required|string|max:255'
        ]);

        $especialidade->update($validated);
        return redirect()->route('especialidades.index')->with('success', 'Especialidade atualizada com sucesso.');
    }

    public function destroy(Especialidade $especialidade)
    {
        $especialidade->delete();
        return redirect()->route('especialidades.index')->with('success', 'Especialidade removida com sucesso.');
    }
}
