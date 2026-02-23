<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Painel Geral') }}
        </h2>
    </x-slot>

    <!-- Cards Superiores -->
    <div class="grid gap-6 mb-8 md:grid-cols-2 xl:grid-cols-4">
        <!-- Card Pacientes -->
        <div class="flex items-center p-4 bg-white rounded-lg shadow-xs">
            <div class="p-3 mr-4 text-orange-500 bg-orange-100 rounded-full">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path
                        d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z">
                    </path>
                </svg>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600">Pacientes Cadastrados</p>
                <p class="text-lg font-semibold text-gray-700">{{ $stats['total_pacientes'] }}</p>
            </div>
        </div>

        <!-- Card Médicos -->
        <div class="flex items-center p-4 bg-white rounded-lg shadow-xs">
            <div class="p-3 mr-4 text-green-500 bg-green-100 rounded-full">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600">Equipe Médica</p>
                <p class="text-lg font-semibold text-gray-700">{{ $stats['total_medicos'] }}</p>
            </div>
        </div>

        <!-- Card Enfermeiros -->
        <div class="flex items-center p-4 bg-white rounded-lg shadow-xs">
            <div class="p-3 mr-4 text-blue-500 bg-blue-100 rounded-full">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                    </path>
                </svg>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600">Enfermeiros</p>
                <p class="text-lg font-semibold text-gray-700">{{ $stats['total_enfermeiros'] }}</p>
            </div>
        </div>

        <!-- Card Internações -->
        <div class="flex items-center p-4 bg-white rounded-lg shadow-xs">
            <div class="p-3 mr-4 text-teal-500 bg-teal-100 rounded-full">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                    </path>
                </svg>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600">Internações Ativas</p>
                <p class="text-lg font-semibold text-gray-700">{{ $stats['internacoes_ativas'] }}</p>
            </div>
        </div>
    </div>

    <div class="grid gap-6 mb-8 md:grid-cols-2">
        <!-- Protocolo Manchester -->
        <div class="p-4 bg-white rounded-lg shadow-xs">
            <h4 class="mb-4 font-semibold text-gray-800">Triagens por Protocolo Manchester</h4>
            <div class="grid grid-cols-5 gap-2 text-center text-white font-bold h-24">
                <div class="bg-red-600 rounded flex flex-col items-center justify-center p-2">
                    <span class="text-xs uppercase">Emergência</span>
                    <span>{{ $triagens['Vermelho'] ?? 0 }}</span>
                </div>
                <div class="bg-orange-500 rounded flex flex-col items-center justify-center p-2">
                    <span class="text-xs uppercase">Muito Urgente</span>
                    <span>{{ $triagens['Laranja'] ?? 0 }}</span>
                </div>
                <div class="bg-yellow-400 rounded flex flex-col items-center justify-center p-2 text-gray-800">
                    <span class="text-xs uppercase">Urgente</span>
                    <span>{{ $triagens['Amarelo'] ?? 0 }}</span>
                </div>
                <div class="bg-green-500 rounded flex flex-col items-center justify-center p-2">
                    <span class="text-xs uppercase">Pouco Urgente</span>
                    <span>{{ $triagens['Verde'] ?? 0 }}</span>
                </div>
                <div class="bg-blue-500 rounded flex flex-col items-center justify-center p-2">
                    <span class="text-xs uppercase">Não Urgente</span>
                    <span>{{ $triagens['Azul'] ?? 0 }}</span>
                </div>
            </div>
        </div>

        <!-- Internações Recentes -->
        <div class="p-4 bg-white rounded-lg shadow-xs">
            <h4 class="mb-4 font-semibold text-gray-800">Últimas Internações (via Trigger)</h4>
            <div class="overflow-hidden">
                <ul class="divide-y divide-gray-200">
                    @forelse($recentLogs as $log)
                        <li class="py-2 text-sm text-gray-600">
                            {{ \Carbon\Carbon::parse($log->data_entrada)->format('d/m/Y H:i') }} - {{ $log->Acao }}
                        </li>
                    @empty
                        <li class="py-2 text-sm text-gray-500">Nenhum log registrado.</li>
                    @endforelse
                </ul>
                <div class="mt-4">
                    <a href="{{ route('internacoes.logs') }}" class="text-blue-600 hover:underline text-sm">Ver todos
                        os logs automáticos &rarr;</a>
                </div>
            </div>
        </div>
    </div>

    <div class="grid gap-6 md:grid-cols-1">
        <!-- Consultas do Dia -->
        <div class="p-4 bg-white rounded-lg shadow-xs overflow-hidden">
            <div class="flex justify-between items-center mb-4">
                <h4 class="font-semibold text-gray-800">Consultas de Hoje</h4>
                <a href="{{ route('consultas.index') }}"
                    class="text-sm bg-blue-100 text-blue-700 py-1 px-3 rounded hover:bg-blue-200">Ver Todas</a>
            </div>
            <div class="w-full overflow-x-auto">
                <table class="w-full whitespace-no-wrap">
                    <thead>
                        <tr
                            class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b bg-gray-50">
                            <th class="px-4 py-3">Horário</th>
                            <th class="px-4 py-3">Paciente</th>
                            <th class="px-4 py-3">Motivo</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y">
                        @forelse($consultasDoDia as $consulta)
                            <tr class="text-gray-700">
                                <td class="px-4 py-3 text-sm">
                                    {{ \Carbon\Carbon::parse($consulta->hora)->format('H:i') }}</td>
                                <td class="px-4 py-3 text-sm">{{ $consulta->paciente->pessoa->nome ?? 'N/A' }}</td>
                                <td class="px-4 py-3 text-sm truncate max-w-xs">{{ $consulta->motivo }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-3 text-sm text-center text-gray-500">Nenhuma consulta
                                    agendada ou realizada hoje.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</x-app-layout>
