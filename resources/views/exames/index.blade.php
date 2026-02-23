<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Resumo e Tratativa de Exames
            </h2>
            <a href="{{ route('exames.create') }}"
                class="px-4 py-2 text-sm text-white bg-blue-600 rounded-lg hover:bg-blue-700">Lançar Exame</a>
        </div>
    </x-slot>

    <div class="p-4 bg-white rounded-lg shadow-xs overflow-hidden">
        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-no-wrap">
                <thead>
                    <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase bg-gray-50">
                        <th class="px-4 py-3">Exame #ID</th>
                        <th class="px-4 py-3">Pessoa / Paciente</th>
                        <th class="px-4 py-3">Responsável</th>
                        <th class="px-4 py-3">Tipo / Data</th>
                        <th class="px-4 py-3">Parecer</th>
                        <th class="px-4 py-3 text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y relative">
                    @forelse($exames as $exame)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-sm font-semibold">#{{ $exame->id_exame }}</td>
                            <td class="px-4 py-3 text-sm">
                                CPF: {{ $exame->cpf_paciente }}<br>
                                {{ $exame->paciente->pessoa->nome ?? 'N/D' }}
                            </td>
                            <td class="px-4 py-3 text-sm">
                                CPF: {{ $exame->cpf_medico ?? 'A Pedido do Próprio Paciente' }}<br>
                                {{ $exame->medico->pessoa->nome ?? '' }}
                            </td>
                            <td class="px-4 py-3 text-sm">
                                <strong>{{ $exame->tipo }}</strong><br>
                                {{ \Carbon\Carbon::parse($exame->data)->format('d/m/Y') }}
                            </td>
                            <td class="px-4 py-3 text-sm truncate max-w-xs">
                                <strong>Resultado:</strong> {{ $exame->resultado ?: 'Aguardando' }}<br>
                                {{ $exame->laudo ?: 'Aguardando digitação' }}
                            </td>
                            <td class="px-4 py-3 text-sm flex justify-end space-x-2">
                                <a href="{{ route('exames.edit', $exame->id_exame) }}"
                                    class="text-blue-600 hover:text-blue-800">Digitar Parecer</a>
                                <form action="{{ route('exames.destroy', $exame->id_exame) }}" method="POST"
                                    onsubmit="return confirm('Excluir lançamento permanentemente?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700">Remover</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-3 text-center text-gray-500">Nenhum exame cadastrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3">{{ $exames->links() }}</div>
    </div>
</x-app-layout>
