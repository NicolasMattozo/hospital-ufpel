<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ __('Consultas') }}
            </h2>
            <div class="flex space-x-2">
                <form action="{{ route('consultas.index') }}" method="GET" class="flex">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Paciente CPF/Nome..."
                        class="px-4 py-2 border-gray-300 rounded-l-md sm:text-sm">
                    <button type="submit" class="px-4 py-2 text-white bg-gray-600 rounded-r-md">Buscar</button>
                </form>
                <a href="{{ route('consultas.create') }}"
                    class="px-4 py-2 ml-4 text-sm text-white bg-blue-600 rounded-lg hover:bg-blue-700">Nova Consulta</a>
            </div>
        </div>
    </x-slot>

    <div class="p-4 bg-white rounded-lg shadow-xs overflow-hidden">
        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-no-wrap">
                <thead>
                    <tr
                        class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase bg-gray-50 border-b">
                        <th class="px-4 py-3">Dia / Hora</th>
                        <th class="px-4 py-3">Paciente</th>
                        <th class="px-4 py-3">Motivo</th>
                        <th class="px-4 py-3 text-center">Protocolo</th>
                        <th class="px-4 py-3 text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y relative">
                    @forelse($consultas as $consulta)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-sm">
                                <strong>{{ \Carbon\Carbon::parse($consulta->data)->format('d/m/Y') }}</strong><br>
                                <span
                                    class="text-gray-500">{{ \Carbon\Carbon::parse($consulta->hora)->format('H:i') }}</span>
                            </td>
                            <td class="px-4 py-3 text-sm font-medium">
                                <a href="{{ route('pacientes.show', $consulta->cpf_paciente) }}"
                                    class="text-blue-600 hover:underline">
                                    {{ $consulta->paciente->pessoa->nome ?? 'N/D' }}
                                </a><br>
                                <span class="text-xs text-gray-500">{{ $consulta->cpf_paciente }}</span>
                            </td>
                            <td class="px-4 py-3 text-sm truncate max-w-xs" title="{{ $consulta->motivo }}">
                                {{ $consulta->motivo }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if ($consulta->triagem)
                                    @php
                                        $cores = [
                                            'Vermelho' => 'bg-red-600',
                                            'Laranja' => 'bg-orange-500',
                                            'Amarelo' => 'bg-yellow-400',
                                            'Verde' => 'bg-green-500',
                                            'Azul' => 'bg-blue-500',
                                        ];
                                        $corBg = $cores[$consulta->triagem->urgencia] ?? 'bg-gray-400';
                                    @endphp
                                    <span
                                        class="inline-flex px-2 py-1 text-xs font-bold leading-none text-white {{ $corBg }} rounded-full"
                                        title="{{ $consulta->triagem->urgencia }}">
                                        {{ substr($consulta->triagem->urgencia, 0, 1) }}
                                    </span>
                                @else
                                    <a href="{{ route('triagens.create', ['consulta_id' => $consulta->id_consulta]) }}"
                                        class="inline-flex px-2 py-1 text-xs font-semibold leading-tight text-orange-700 bg-orange-100 rounded-full hover:bg-orange-200">
                                        Triar Agora
                                    </a>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm flex justify-end space-x-2">
                                <a href="{{ route('consultas.show', $consulta->id_consulta) }}"
                                    class="text-indigo-600 hover:text-indigo-800">Ver Ficha</a>
                                <span class="text-gray-300">|</span>
                                <a href="{{ route('consultas.edit', $consulta->id_consulta) }}"
                                    class="text-blue-600 hover:text-blue-800">Editar</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-3 text-center text-gray-500">Nenhuma consulta encontrada.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3">{{ $consultas->links() }}</div>
    </div>
</x-app-layout>
