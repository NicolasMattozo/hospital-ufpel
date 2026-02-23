<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Log do Sistema - Ações de Internação
            </h2>
            <span
                class="px-3 py-1 bg-gray-200 text-gray-700 mt-2 inline-block rounded-full text-sm font-bold border border-gray-300">
                Gatilhos SQL Postgre Ativos - Tabela Log_Internacao
            </span>
        </div>
    </x-slot>

    <div class="p-6 bg-white rounded-lg shadow-xs border border-blue-200">
        <p class="mb-4 text-sm text-gray-600">
            Abaixo estão os eventos gerados de forma assíncrona pela trigger <strong>`trg_log_nova_internacao`</strong>
            diretamente no banco quando registros são inseridos na tabela Internacao.
        </p>

        <div class="overflow-x-auto border rounded-lg">
            <table class="w-full text-left bg-gray-50 whitespace-no-wrap">
                <thead>
                    <tr class="text-xs font-semibold tracking-wide text-gray-500 uppercase border-b bg-gray-200">
                        <th class="px-4 py-3">ID do Log</th>
                        <th class="px-4 py-3">Internação (Base)</th>
                        <th class="px-4 py-3">Timestamp Server DB</th>
                        <th class="px-4 py-3">Descrição (Ação Auditada)</th>
                    </tr>
                </thead>
                <tbody class="divide-y relative bg-white">
                    @forelse($logs as $log)
                        <tr class="hover:bg-blue-50">
                            <td class="px-4 py-3 text-sm font-mono text-gray-500">L#{{ $log->id_log }}</td>
                            <td class="px-4 py-3 text-sm font-bold text-blue-800">Cód: {{ $log->id_log_internacao }}</td>
                            <td class="px-4 py-3 text-sm"><span
                                    class="bg-gray-100 px-2 py-1 rounded">{{ \Carbon\Carbon::parse($log->data_entrada)->format('d/m/Y H:i:s') }}</span>
                            </td>
                            <td class="px-4 py-3 text-sm font-semibold text-gray-800">{{ $log->Acao }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-gray-500 italic">O banco de dados não
                                registrou logs de internação neste ambiente para a consulta atual. As triggers podem não
                                ter disparado se não há registros novos.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4 flex justify-between">
            {{ $logs->links() }}
            <a href="{{ route('internacoes.index') }}" class="text-blue-500 hover:underline">Voltar para Central de
                Leitos</a>
        </div>
    </div>
</x-app-layout>
