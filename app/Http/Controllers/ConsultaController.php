<?php

namespace App\Http\Controllers;

use App\Models\Consulta;
use App\Models\Triagem;
use App\Models\Paciente;
use App\Models\Medicamento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConsultaController extends Controller
{
    public function index(Request $request)
    {
        $query = Consulta::with(['paciente.pessoa', 'triagem']);

        if ($request->has('search')) {
            $search = $request->search;
            $query->whereHas('paciente.pessoa', function($q) use ($search) {
                $q->where('nome', 'like', "%{$search}%")
                  ->orWhere('cpf', 'like', "%{$search}%");
            });
        }

        $consultas = $query->orderBy('data', 'desc')->orderBy('hora', 'desc')->paginate(10);
        return view('consultas.index', compact('consultas'));
    }

    public function create()
    {
        $pacientes = Paciente::with('pessoa')->get();
        $medicamentos = Medicamento::orderBy('principio_ativo')->get();
        return view('consultas.create', compact('pacientes', 'medicamentos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'data'                           => 'required|date',
            'hora'                           => 'required|date_format:H:i',
            'motivo'                         => 'required|string|max:500',
            'cpf_paciente'                   => 'required|exists:paciente,cpf',
            'medicamentos'                   => 'nullable|array',
            'medicamentos.*.id_medicamento'  => 'exists:medicamento,id_medicamento',
            'medicamentos.*.quantidade'      => 'nullable|integer',
            'medicamentos.*.frequencia'      => 'nullable|string',
            'medicamentos.*.duracao_tratamento' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated) {
            $consulta = Consulta::create([
                'data'         => $validated['data'],
                'hora'         => $validated['hora'],
                'motivo'       => $validated['motivo'],
                'cpf_paciente' => $validated['cpf_paciente'],
            ]);

            if (!empty($validated['medicamentos'])) {
                $receitaData = [];
                foreach ($validated['medicamentos'] as $med) {
                    if (!empty($med['id_medicamento'])) {
                        $receitaData[$med['id_medicamento']] = [
                            'quantidade'          => $med['quantidade'] ?? null,
                            'frequencia'          => $med['frequencia'] ?? null,
                            'duracao_tratamento'  => $med['duracao_tratamento'] ?? null,
                        ];
                    }
                }
                $consulta->receitas()->sync($receitaData);
            }
        });

        return redirect()->route('consultas.index')->with('success', 'Consulta registrada com sucesso.');
    }

    public function show($id)
    {
        $consulta = Consulta::with(['paciente.pessoa', 'triagem', 'receitas'])->findOrFail($id);
        return view('consultas.show', compact('consulta'));
    }

    public function edit($id)
    {
        $consulta = Consulta::with(['receitas', 'triagem'])->findOrFail($id);
        $pacientes = Paciente::with('pessoa')->get();
        $medicamentos = Medicamento::orderBy('principio_ativo')->get();
        return view('consultas.edit', compact('consulta', 'pacientes', 'medicamentos'));
    }

    public function update(Request $request, $id)
    {
        $consulta = Consulta::with('triagem')->findOrFail($id);

        $validated = $request->validate([
            'data'                           => 'required|date',
            'hora'                           => 'required|date_format:H:i',
            'motivo'                         => 'required|string|max:500',
            'cpf_paciente'                   => 'required|exists:paciente,cpf',
            'medicamentos'                   => 'nullable|array',
            'medicamentos.*.id_medicamento'  => 'exists:medicamento,id_medicamento',
            'medicamentos.*.quantidade'      => 'nullable|integer',
            'medicamentos.*.frequencia'      => 'nullable|string',
            'medicamentos.*.duracao_tratamento' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated, $consulta) {
            $consulta->update([
                'data'         => $validated['data'],
                'hora'         => $validated['hora'],
                'motivo'       => $validated['motivo'],
                'cpf_paciente' => $validated['cpf_paciente'],
            ]);

            // Triagem é responsabilidade do enfermeiro — não alterada aqui.

            $receitaData = [];
            if (!empty($validated['medicamentos'])) {
                foreach ($validated['medicamentos'] as $med) {
                    if (!empty($med['id_medicamento'])) {
                        $receitaData[$med['id_medicamento']] = [
                            'quantidade'          => $med['quantidade'] ?? null,
                            'frequencia'          => $med['frequencia'] ?? null,
                            'duracao_tratamento'  => $med['duracao_tratamento'] ?? null,
                        ];
                    }
                }
            }
            $consulta->receitas()->sync($receitaData);
        });

        return redirect()->route('consultas.index')->with('success', 'Consulta atualizada com sucesso.');
    }

    public function destroy($id)
    {
        $consulta = Consulta::findOrFail($id);
        $consulta->receitas()->detach();
        $consulta->delete();
        return redirect()->route('consultas.index')->with('success', 'Consulta removida com sucesso.');
    }
}
