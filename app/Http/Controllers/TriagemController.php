<?php

namespace App\Http\Controllers;

use App\Models\Triagem;
use App\Models\Consulta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TriagemController extends Controller
{
    public function index()
    {
        $triagens = Triagem::with('consulta.paciente.pessoa')->paginate(10);
        return view('triagens.index', compact('triagens'));
    }

    public function create(Request $request)
    {
        $consulta_id = $request->get('consulta_id');
        $consulta = Consulta::with('paciente')->findOrFail($consulta_id);
        
        // Chamada raw p/ Classificação Manchester
        $cpf = $consulta->cpf_paciente;
        $classificacao = DB::select("SELECT fn_classificar_urgencia(?) AS urgencia", [$cpf]);
        $urgenciaSugerida = rtrim($classificacao[0]->urgencia ?? 'Verde');

        return view('triagens.create', compact('consulta', 'urgenciaSugerida'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_consulta' => 'required|exists:consulta,id_consulta|unique:triagem,id_consulta',
            'urgencia' => 'required|string|in:Vermelho,Laranja,Amarelo,Verde,Azul',
            'frequencia_cardiaca' => 'nullable|integer',
            'pressao_arterial' => 'nullable|string'
        ]);

        $consulta = Consulta::findOrFail($validated['id_consulta']);

        $triagemData = [
            'id_consulta' => $validated['id_consulta'],
            'urgencia' => $validated['urgencia'],
            'frequencia_cardiaca' => $validated['frequencia_cardiaca'] ?? null,
            'pressao_arterial' => $validated['pressao_arterial'] ?? null,
            'cpf_paciente' => $consulta->cpf_paciente
        ];

        Triagem::create($triagemData);
        return redirect()->route('consultas.show', $validated['id_consulta'])->with('success', 'Triagem registrada. Urgência: ' . $validated['urgencia']);
    }

    public function edit($id)
    {
        $triagem = Triagem::with('consulta.paciente')->findOrFail($id);
        return view('triagens.edit', compact('triagem'));
    }

    public function update(Request $request, $id)
    {
        $triagem = Triagem::findOrFail($id);
        $validated = $request->validate([
            'urgencia' => 'required|string|in:Vermelho,Laranja,Amarelo,Verde,Azul',
            'frequencia_cardiaca' => 'nullable|integer',
            'pressao_arterial' => 'nullable|string'
        ]);

        $triagem->update([
            'urgencia' => $validated['urgencia'],
            'frequencia_cardiaca' => $validated['frequencia_cardiaca'] ?? null,
            'pressao_arterial' => $validated['pressao_arterial'] ?? null
        ]);
        return redirect()->route('consultas.show', $triagem->id_consulta)->with('success', 'Triagem atualizada.');
    }

    public function destroy($id)
    {
        $triagem = Triagem::findOrFail($id);
        $consultaId = $triagem->id_consulta;
        $triagem->delete();
        return redirect()->route('consultas.show', $consultaId)->with('success', 'Triagem removida.');
    }
}
