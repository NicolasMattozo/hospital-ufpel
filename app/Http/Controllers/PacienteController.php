<?php

namespace App\Http\Controllers;

use App\Models\Paciente;
use App\Models\Pessoa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PacienteController extends Controller
{
    public function index(Request $request)
    {
        $query = Paciente::with('pessoa');

        if ($request->has('search')) {
            $search = $request->search;
            $query->whereHas('pessoa', function($q) use ($search) {
                $q->where('nome', 'like', "%{$search}%")
                  ->orWhere('cpf', 'like', "%{$search}%");
            });
        }

        $pacientes = $query->paginate(10);
        return view('pacientes.index', compact('pacientes'));
    }

    public function create()
    {
        return view('pacientes.create');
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
            'tipo_sanguineo' => 'required|string|max:3',
            'historico_doencas' => 'nullable|string'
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

            Paciente::create([
                'cpf' => $validated['cpf'],
                'tipo_sanguineo' => $validated['tipo_sanguineo'],
                'historico_doencas' => $validated['historico_doencas'] ?? ''
            ]);
        });

        return redirect()->route('pacientes.index')->with('success', 'Paciente cadastrado com sucesso.');
    }

    public function show($id)
    {
        $paciente = Paciente::with(['pessoa', 'consultas.triagem', 'internacoes.enfermaria', 'exames'])->findOrFail($id);
        return view('pacientes.show', compact('paciente'));
    }

    public function edit($id)
    {
        $paciente = Paciente::with('pessoa')->findOrFail($id);
        return view('pacientes.edit', compact('paciente'));
    }

    public function update(Request $request, $id)
    {
        $paciente = Paciente::findOrFail($id);
        
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'sexo' => 'required|string|max:2',
            'data_nascimento' => 'required|date',
            'endereco' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'rg' => 'required|string|max:20',
            'tipo_sanguineo' => 'required|string|max:3',
            'historico_doencas' => 'nullable|string'
        ]);

        DB::transaction(function () use ($validated, $paciente) {
            $paciente->pessoa->update([
                'nome' => $validated['nome'],
                'sexo' => $validated['sexo'],
                'data_nascimento' => $validated['data_nascimento'],
                'endereco' => $validated['endereco'],
                'email' => $validated['email'],
                'rg' => $validated['rg'],
            ]);

            $paciente->update([
                'tipo_sanguineo' => $validated['tipo_sanguineo'],
                'historico_doencas' => $validated['historico_doencas'] ?? ''
            ]);
        });

        return redirect()->route('pacientes.index')->with('success', 'Paciente atualizado com sucesso.');
    }

    public function destroy($id)
    {
        $paciente = Paciente::findOrFail($id);
        DB::transaction(function () use ($paciente) {
            $cpf = $paciente->cpf;
            $paciente->delete();
            Pessoa::where('cpf', $cpf)->delete();
        });

        return redirect()->route('pacientes.index')->with('success', 'Paciente removido com sucesso.');
    }
}
