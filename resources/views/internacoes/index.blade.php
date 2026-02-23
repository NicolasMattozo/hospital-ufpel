<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Ocupação Hospitalar - Internações
            </h2>
            <div class="space-x-2">
                <a href="{{ route('internacoes.logs') }}"
                    class="px-4 py-2 text-sm text-yellow-800 bg-yellow-100 rounded-lg hover:bg-yellow-200 font-bold border border-yellow-300">
                    Ver Auditoria DB (Trigger Logs)
                </a>
                <a href="{{ route('internacoes.create') }}"
                    class="px-4 py-2 text-sm text-white bg-blue-600 rounded-lg hover:bg-blue-700">Admitir Paciente (Nova
                    Internação)</a>
            </div>
        </div>
    </x-slot>

    <div class="p-4 bg-white rounded-lg shadow-xs overflow-hidden">
        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-no-wrap">
                <thead>
                    <tr
                        class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase bg-gray-50 border-b">
                        <th class="px-4 py-3">Leito / Ward</th>
                        <th class="px-4 py-3">Paciente</th>
                        <th class="px-4 py-3">Responsável (Enf)</th>
                        <th class="px-4 py-3">Previsão Alta / Saída</th>
                        <th class="px-4 py-3 text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y relative">
                    @forelse($internacoes as $internacao)
                        <tr
                            class="hover:bg-gray-50 border-l-4 {{ $internacao->data_prev_alta && \Carbon\Carbon::parse($internacao->data_prev_alta)->isPast() ? 'border-orange-500' : ($internacao->data_prev_alta ? 'border-green-500' : 'border-red-500') }}">
                            <td class="px-4 py-3 text-sm">
                                <strong>Ala {{ $internacao->enfermaria->id_enfermaria ?? '?' }}</strong><br>
                                <span class="text-xs text-gray-500">Dept:
                                    {{ $internacao->enfermaria->departamento->nome ?? 'N/D' }}</span>
                            </td>
                            <td class="px-4 py-3 text-sm">
                                <a href="{{ route('pacientes.show', $internacao->cpf_paciente) }}"
                                    class="font-semibold text-blue-600 hover:underline">{{ $internacao->paciente->pessoa->nome ?? 'Pessoa Desconhecida' }}</a><br>
                                <span class="text-xs">CPF: {{ $internacao->cpf_paciente }}</span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700">
                                <b>{{ $internacao->enfermeiro->coren ?? 'Sem Alocação' }}</b><br>
                                {{ $internacao->enfermeiro->pessoa->nome ?? '' }}
                            </td>
                            <td class="px-4 py-3 text-sm">
                                @if ($internacao->data_prev_alta)
                                    @if (\Carbon\Carbon::parse($internacao->data_prev_alta)->isPast())
                                        <span class="text-orange-600 font-bold">Alta Atrasada (Prev:
                                            {{ \Carbon\Carbon::parse($internacao->data_prev_alta)->format('d/m/Y') }})</span>
                                    @else
                                        <span class="text-green-700">Previsto para:
                                            {{ \Carbon\Carbon::parse($internacao->data_prev_alta)->format('d/m/Y H:i') }}</span>
                                    @endif
                                @else
                                    <span
                                        class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs font-bold leading-none">Sem
                                        Previsão (Atendimento Agudo)</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm flex justify-end space-x-2">
                                <a href="{{ route('internacoes.edit', $internacao->id_internacao) }}"
                                    class="text-blue-500 hover:text-blue-700">Gerir</a>
                                <form action="{{ route('internacoes.destroy', $internacao->id_internacao) }}"
                                    method="POST"
                                    onsubmit="return confirm('Baixar permanência no banco de dados (Exclusão)?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700">Deletar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-500">Não há internações em curso
                                no hospital neste instante.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3">{{ $internacoes->links() }}</div>
    </div>
</x-app-layout>
