<?php

namespace App\Http\Controllers;

use App\Models\Medico;
use App\Models\Pessoa;
use App\Models\Departamento;
use App\Models\Especialidade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MedicoController extends Controller
{
    public function index(Request $request)
    {
        $query = Medico::with(['pessoa', 'departamento', 'especialidades']);

        if ($request->has('search')) {
            $search = $request->search;
            $query->whereHas('pessoa', function($q) use ($search) {
                $q->where('Nome', 'like', "%{$search}%")
                  ->orWhere('cpf', 'like', "%{$search}%");
            });
        }

        $medicos = $query->paginate(10);
        return view('medicos.index', compact('medicos'));
    }

    public function create()
    {
        $departamentos = Departamento::orderBy('nome')->get();
        $especialidades = Especialidade::orderBy('nome_especialidade')->get();
        return view('medicos.create', compact('departamentos', 'especialidades'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'cpf' => 'required|string|max:14|unique:pessoa,cpf',
            'nome' => 'required|string|max:255',
            'sexo' => 'required|string|max:2',
            'data_nascimento' => 'required|date',
            'endereco' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'rg' => 'required|string|max:20',
            'crm' => 'required|string|max:20|unique:medico,crm',
            'id_departamento' => 'required|exists:departamento,id_departamento',
            'especialidades' => 'required|array',
            'especialidades.*' => 'exists:especialidade,id_especialidade'
        ]);

        DB::transaction(function () use ($validated) {
            Pessoa::create([
                'cpf' => $validated['cpf'],
                'nome' => $validated['nome'],
                'sexo' => $validated['sexo'],
                'data_nascimento' => $validated['data_nascimento'],
                'endereco' => $validated['endereco'],
                'email' => $validated['email'],
                'rg' => $validated['rg'],
            ]);

            $medico = Medico::create([
                'cpf' => $validated['cpf'],
                'crm' => $validated['crm'],
                'id_departamento' => $validated['id_departamento']
            ]);

            $medico->especialidades()->sync($validated['especialidades']);
        });

        return redirect()->route('medicos.index')->with('success', 'Médico cadastrado com sucesso.');
    }

    public function show($id)
    {
        $medico = Medico::with(['pessoa', 'departamento', 'especialidades'])->findOrFail($id);
        return view('medicos.show', compact('medico'));
    }

    public function edit($id)
    {
        $medico = Medico::with(['pessoa', 'especialidades'])->findOrFail($id);
        $departamentos = Departamento::orderBy('nome')->get();
        $especialidades = Especialidade::orderBy('nome_especialidade')->get();
        return view('medicos.edit', compact('medico', 'departamentos', 'especialidades'));
    }

    public function update(Request $request, $id)
    {
        $medico = Medico::findOrFail($id);

        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'sexo' => 'required|string|max:2',
            'data_nascimento' => 'required|date',
            'endereco' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'rg' => 'required|string|max:20',
            'crm' => 'required|string|max:20|unique:medico,crm,' . $id . ',cpf',
            'id_departamento' => 'required|exists:departamento,id_departamento',
            'especialidades' => 'required|array',
            'especialidades.*' => 'exists:especialidade,id_especialidade'
        ]);

        DB::transaction(function () use ($validated, $medico) {
            $medico->pessoa->update([
                'nome' => $validated['nome'],
                'sexo' => $validated['sexo'],
                'data_nascimento' => $validated['data_nascimento'],
                'endereco' => $validated['endereco'],
                'email' => $validated['email'],
                'rg' => $validated['rg'],
            ]);

            $medico->update([
                'crm' => $validated['crm'],
                'id_departamento' => $validated['id_departamento']
            ]);

            $medico->especialidades()->sync($validated['especialidades']);
        });

        return redirect()->route('medicos.index')->with('success', 'Médico atualizado com sucesso.');
    }

    public function destroy($id)
    {
        $medico = Medico::findOrFail($id);
        DB::transaction(function () use ($medico) {
            $cpf = $medico->cpf;
            $medico->especialidades()->detach();
            $medico->delete();
            Pessoa::where('cpf', $cpf)->delete();
        });

        return redirect()->route('medicos.index')->with('success', 'Médico removido com sucesso.');
    }
}
