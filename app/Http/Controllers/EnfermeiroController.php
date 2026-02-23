<?php

namespace App\Http\Controllers;

use App\Models\Enfermeiro;
use App\Models\Pessoa;
use App\Models\Enfermaria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EnfermeiroController extends Controller
{
    public function index(Request $request)
    {
        $query = Enfermeiro::with(['pessoa', 'enfermaria.departamento']);

        if ($request->has('search')) {
            $search = $request->search;
            $query->whereHas('pessoa', function($q) use ($search) {
                $q->where('Nome', 'like', "%{$search}%")
                  ->orWhere('cpf', 'like', "%{$search}%");
            });
        }

        $enfermeiros = $query->paginate(10);
        return view('enfermeiros.index', compact('enfermeiros'));
    }

    public function create()
    {
        $enfermarias = Enfermaria::with('departamento')->get();
        return view('enfermeiros.create', compact('enfermarias'));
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
            'coren' => 'required|string|max:20|unique:enfermeiro,coren',
            'id_enfermaria' => 'required|exists:enfermaria,id_enfermaria'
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

            Enfermeiro::create([
                'cpf' => $validated['cpf'],
                'coren' => $validated['coren'],
                'id_enfermaria' => $validated['id_enfermaria']
            ]);
        });

        return redirect()->route('enfermeiros.index')->with('success', 'Enfermeiro cadastrado com sucesso.');
    }

    public function show($id)
    {
        $enfermeiro = Enfermeiro::with(['pessoa', 'enfermaria.departamento'])->findOrFail($id);
        return view('enfermeiros.show', compact('enfermeiro'));
    }

    public function edit($id)
    {
        $enfermeiro = Enfermeiro::with('pessoa')->findOrFail($id);
        $enfermarias = Enfermaria::with('departamento')->get();
        return view('enfermeiros.edit', compact('enfermeiro', 'enfermarias'));
    }

    public function update(Request $request, $id)
    {
        $enfermeiro = Enfermeiro::findOrFail($id);

        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'sexo' => 'required|string|max:2',
            'data_nascimento' => 'required|date',
            'endereco' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'rg' => 'required|string|max:20',
            'coren' => 'required|string|max:20|unique:enfermeiro,coren,' . $id . ',cpf',
            'id_enfermaria' => 'required|exists:enfermaria,id_enfermaria'
        ]);

        DB::transaction(function () use ($validated, $enfermeiro) {
            $enfermeiro->pessoa->update([
                'nome' => $validated['nome'],
                'sexo' => $validated['sexo'],
                'data_nascimento' => $validated['data_nascimento'],
                'endereco' => $validated['endereco'],
                'email' => $validated['email'],
                'rg' => $validated['rg'],
            ]);

            $enfermeiro->update([
                'coren' => $validated['coren'],
                'id_enfermaria' => $validated['id_enfermaria']
            ]);
        });

        return redirect()->route('enfermeiros.index')->with('success', 'Enfermeiro atualizado com sucesso.');
    }

    public function destroy($id)
    {
        $enfermeiro = Enfermeiro::findOrFail($id);
        DB::transaction(function () use ($enfermeiro) {
            $cpf = $enfermeiro->cpf;
            $enfermeiro->delete();
            Pessoa::where('cpf', $cpf)->delete();
        });

        return redirect()->route('enfermeiros.index')->with('success', 'Enfermeiro removido com sucesso.');
    }
}
