<?php

namespace App\Http\Controllers;

use App\Models\Exame;
use App\Models\Paciente;
use App\Models\Medico;
use Illuminate\Http\Request;

class ExameController extends Controller
{
    public function index()
    {
        $exames = Exame::with(['paciente.pessoa', 'medico.pessoa'])->paginate(10);
        return view('exames.index', compact('exames'));
    }

    public function create()
    {
        $pacientes = Paciente::with('pessoa')->get();
        $medicos = Medico::with('pessoa')->get();
        return view('exames.create', compact('pacientes', 'medicos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'cpf_paciente' => 'required|exists:paciente,cpf',
            'cpf_medico' => 'nullable|exists:medico,cpf',
            'laudo' => 'nullable|string',
            'tipo' => 'required|string|max:100',
            'data' => 'required|date',
            'resultado' => 'nullable|string'
        ]);

        Exame::create($validated);
        return redirect()->route('exames.index')->with('success', 'Exame registrado.');
    }

    public function show(Exame $exame)
    {
        return view('exames.show', compact('exame'));
    }

    public function edit(Exame $exame)
    {
         $pacientes = Paciente::with('pessoa')->get();
         $medicos = Medico::with('pessoa')->get();
         return view('exames.edit', compact('exame', 'pacientes', 'medicos'));
    }

    public function update(Request $request, Exame $exame)
    {
        $validated = $request->validate([
            'cpf_paciente' => 'required|exists:paciente,cpf',
            'cpf_medico' => 'nullable|exists:medico,cpf',
            'laudo' => 'nullable|string',
            'tipo' => 'required|string|max:100',
            'data' => 'required|date',
            'resultado' => 'nullable|string'
        ]);

        $exame->update($validated);
        return redirect()->route('exames.index')->with('success', 'Exame atualizado.');
    }

    public function destroy(Exame $exame)
    {
        $exame->delete();
        return redirect()->route('exames.index')->with('success', 'Exame removido.');
    }
}
