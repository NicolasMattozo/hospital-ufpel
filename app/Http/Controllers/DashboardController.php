<?php

namespace App\Http\Controllers;

use App\Models\Paciente;
use App\Models\Medico;
use App\Models\Enfermeiro;
use App\Models\Internacao;
use App\Models\Consulta;
use App\Models\Triagem;
use App\Models\LogInternacao;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_pacientes' => Paciente::count(),
            'total_medicos' => Medico::count(),
            'total_enfermeiros' => Enfermeiro::count(),
            'internacoes_ativas' => Internacao::whereNull('data_prev_alta')->orWhereDate('data_prev_alta', '>=', Carbon::today())->count(),
        ];

        // Triagens por nível de urgência
        $triagens = Triagem::selectRaw('"urgencia", count(*) as total')->groupBy('urgencia')->pluck('total', 'urgencia')->toArray();

        // Internações Recentes
        $ultimasInternacoes = Internacao::with(['paciente.pessoa', 'enfermeiro.pessoa', 'enfermaria'])
            ->orderBy('id_internacao', 'desc')->take(5)->get();

        // Logs de triggers automáticas
        $recentLogs = LogInternacao::orderBy('data_entrada', 'desc')->take(5)->get();

        // Consultas do dia
        $consultasDoDia = Consulta::with('paciente.pessoa')->whereDate('data', Carbon::today())
            ->orderBy('hora', 'asc')->take(5)->get();

        return view('dashboard', compact('stats', 'triagens', 'ultimasInternacoes', 'recentLogs', 'consultasDoDia'));
    }
}
