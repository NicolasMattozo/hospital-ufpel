<?php

namespace App\Http\Controllers;

use App\Models\Internacao;
use App\Models\Enfermaria;
use App\Models\Enfermeiro;
use App\Models\Paciente;
use App\Models\LogInternacao;
use Illuminate\Http\Request;

class InternacaoController extends Controller
{
    public function index()
    {
        $internacoes = Internacao::with(['paciente.pessoa', 'enfermeiro.pessoa', 'enfermaria.departamento'])->paginate(10);
        return view('internacoes.index', compact('internacoes'));
    }

    public function create()
    {
        $pacientes = Paciente::with('pessoa')->get();
        $enfermeiros = Enfermeiro::with('pessoa')->get();
        $enfermarias = Enfermaria::with('departamento')->get();
        return view('internacoes.create', compact('pacientes', 'enfermeiros', 'enfermarias'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_enfermaria' => 'required|exists:enfermaria,id_enfermaria',
            'cpf_enfermeiro' => 'required|exists:enfermeiro,cpf',
            'cpf_paciente' => 'required|exists:paciente,cpf',
            'data_prev_alta' => 'nullable|date',
            'motivo' => 'required|string|max:255',
            'data_entrada' => 'required|date'
        ]);

        // A criação chamará o trigger tdg_log_nova_internacao no BD Postgres
        Internacao::create($validated);
        return redirect()->route('internacoes.index')->with('success', 'Internação cadastrada. O log foi gerado automaticamente.');
    }

    public function show(Internacao $internacao)
    {
        $internacao->load(['paciente.pessoa', 'enfermeiro.pessoa', 'enfermaria.departamento']);
        return view('internacoes.show', compact('internacao'));
    }

    public function edit(Internacao $internacao)
    {
        $pacientes = Paciente::with('pessoa')->get();
        $enfermeiros = Enfermeiro::with('pessoa')->get();
        $enfermarias = Enfermaria::with('departamento')->get();
        return view('internacoes.edit', compact('internacao', 'pacientes', 'enfermeiros', 'enfermarias'));
    }

    public function update(Request $request, Internacao $internacao)
    {
        $validated = $request->validate([
            'id_enfermaria' => 'required|exists:enfermaria,id_enfermaria',
            'cpf_enfermeiro' => 'required|exists:enfermeiro,cpf',
            'cpf_paciente' => 'required|exists:paciente,cpf',
            'data_prev_alta' => 'nullable|date',
            'motivo' => 'required|string|max:255',
            'data_entrada' => 'required|date'
        ]);

        $internacao->update($validated);
        return redirect()->route('internacoes.index')->with('success', 'Internação atualizada com sucesso.');
    }

    public function destroy(Internacao $internacao)
    {
        $internacao->delete();
        return redirect()->route('internacoes.index')->with('success', 'Internação removida.');
    }

    public function logs()
    {
        // Exibe logs gerados via Trigger Postgres
        $logs = LogInternacao::orderBy('data_entrada', 'desc')->paginate(20);
        return view('internacoes.logs', compact('logs'));
    }
}
