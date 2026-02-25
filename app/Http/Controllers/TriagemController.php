<?php

namespace App\Http\Controllers;

use App\Models\Triagem;
use App\Models\Consulta;
use App\Models\Paciente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TriagemController extends Controller
{
    /**
     * Visão do enfermeiro: lista as triagens realizadas, mais recentes primeiro.
     */
    public function index()
    {
        $triagens = Triagem::with('consulta.paciente.pessoa')
            ->orderByDesc(
                Consulta::select('data')
                    ->whereColumn('consulta.id_consulta', 'triagem.id_consulta')
                    ->limit(1)
            )
            ->paginate(15);

        return view('triagens.index', compact('triagens'));
    }

    /**
     * Formulário independente de Triagem para o enfermeiro.
     * Não exige consulta_id — cria a Consulta stub no store().
     */
    public function create(Request $request)
    {
        $pacientes = Paciente::with('pessoa')->orderBy('cpf')->get();
        return view('triagens.create', compact('pacientes'));
    }

    /**
     * Salva a triagem:
     * 1. Cria Consulta stub ("Aguardando avaliação médica")
     * 2. Cria Triagem vinculada a essa consulta
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'cpf_paciente'      => 'required|exists:paciente,cpf',
            'urgencia'          => 'required|string|in:Vermelho,Laranja,Amarelo,Verde,Azul',
            'frequencia_cardiaca' => 'nullable|integer|min:0|max:300',
            'pressao_arterial'  => 'nullable|string|max:20',
        ]);

        DB::transaction(function () use ($validated) {
            // 1. Consulta stub — preenchida pelo médico depois
            $consulta = Consulta::create([
                'data'         => now()->toDateString(),
                'hora'         => now()->format('H:i'),
                'motivo'       => 'Aguardando avaliação médica.',
                'cpf_paciente' => $validated['cpf_paciente'],
            ]);

            // 2. Triagem vinculada
            Triagem::create([
                'id_consulta'        => $consulta->id_consulta,
                'urgencia'           => $validated['urgencia'],
                'frequencia_cardiaca'=> $validated['frequencia_cardiaca'] ?? null,
                'pressao_arterial'   => $validated['pressao_arterial'] ?? null,
                'cpf_paciente'       => $validated['cpf_paciente'],
            ]);
        });

        return redirect()->route('triagens.index')
            ->with('success', 'Triagem registrada! Urgência: ' . $validated['urgencia'] . '. Aguardando médico.');
    }

    /**
     * Edição de triagem existente (pelo enfermeiro, se preciso corrigir).
     */
    public function edit($id)
    {
        $triagem = Triagem::with('consulta.paciente.pessoa')->findOrFail($id);
        return view('triagens.edit', compact('triagem'));
    }

    /**
     * Salva edição da triagem.
     */
    public function update(Request $request, $id)
    {
        $triagem = Triagem::findOrFail($id);

        $validated = $request->validate([
            'urgencia'           => 'required|string|in:Vermelho,Laranja,Amarelo,Verde,Azul',
            'frequencia_cardiaca'=> 'nullable|integer|min:0|max:300',
            'pressao_arterial'   => 'nullable|string|max:20',
        ]);

        $triagem->update([
            'urgencia'           => $validated['urgencia'],
            'frequencia_cardiaca'=> $validated['frequencia_cardiaca'] ?? null,
            'pressao_arterial'   => $validated['pressao_arterial'] ?? null,
        ]);

        return redirect()->route('triagens.index')
            ->with('success', 'Triagem atualizada com sucesso.');
    }

    /**
     * Remove a triagem (mas não a Consulta stub — o médico pode descartá-la).
     */
    public function destroy($id)
    {
        $triagem = Triagem::findOrFail($id);
        $triagem->delete();

        return redirect()->route('triagens.index')
            ->with('success', 'Triagem removida.');
    }

    /**
     * API: retorna sugestão de urgência Manchester via PostgreSQL function.
     */
    public function sugestaoUrgencia($cpf)
    {
        try {
            $resultado = DB::select('SELECT fn_classificar_urgencia(?) AS urgencia', [$cpf]);
            $texto = $resultado[0]->urgencia ?? '';

            // Extrai apenas a cor (primeira palavra maiúscula)
            $cores = ['Vermelho', 'Laranja', 'Amarelo', 'Verde', 'Azul'];
            $cor = 'Verde';
            foreach ($cores as $c) {
                if (str_contains($texto, $c)) {
                    $cor = $c;
                    break;
                }
            }

            return response()->json(['urgencia' => $cor, 'mensagem' => rtrim($texto)]);
        } catch (\Exception $e) {
            return response()->json(['urgencia' => 'Verde', 'mensagem' => ''], 500);
        }
    }
}
