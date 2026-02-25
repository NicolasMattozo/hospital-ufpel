<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Consultas Médicas
            </h2>
            <div class="flex space-x-2">
                <form action="{{ route('consultas.index') }}" method="GET" class="flex">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Paciente CPF/Nome..."
                        class="px-4 py-2 border-gray-300 rounded-l-md sm:text-sm">
                    <button type="submit" class="px-4 py-2 text-white bg-gray-600 rounded-r-md">Buscar</button>
                </form>
                <a href="{{ route('consultas.create') }}"
                    class="px-4 py-2 ml-2 text-sm text-white bg-blue-600 rounded-lg hover:bg-blue-700 font-semibold">
                    + Nova Consulta
                </a>
            </div>
        </div>
    </x-slot>

    @if (session('success'))
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-800 rounded-lg font-semibold">
            {{ session('success') }}
        </div>
    @endif

    <div class="p-4 bg-white rounded-lg shadow-sm overflow-hidden">
        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-no-wrap">
                <thead>
                    <tr
                        class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase bg-gray-50 border-b">
                        <th class="px-4 py-3">Dia / Hora</th>
                        <th class="px-4 py-3">Paciente</th>
                        <th class="px-4 py-3">Motivo</th>
                        <th class="px-4 py-3 text-center">Triagem</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y relative">
                    @php
                        $coresBadge = [
                            'Vermelho' => 'bg-red-600 text-white',
                            'Laranja' => 'bg-orange-500 text-white',
                            'Amarelo' => 'bg-yellow-400 text-gray-900',
                            'Verde' => 'bg-green-500 text-white',
                            'Azul' => 'bg-blue-500 text-white',
                        ];
                        $motStub = 'Aguardando avaliação médica.';
                    @endphp

                    @forelse($consultas as $consulta)
                        @php
                            $temTriagem = $consulta->triagem !== null;
                            $concluida = $temTriagem && $consulta->motivo !== $motStub;
                            $aguardando = $temTriagem && $consulta->motivo === $motStub;
                            $semTriagem = !$temTriagem;
                        @endphp
                        <tr class="hover:bg-gray-50 {{ $aguardando ? 'border-l-4 border-orange-400' : '' }}">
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
                                @if ($aguardando)
                                    <span class="italic text-orange-600">{{ $consulta->motivo }}</span>
                                @else
                                    {{ $consulta->motivo }}
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if ($temTriagem)
                                    @php $cls = $coresBadge[$consulta->triagem->urgencia] ?? 'bg-gray-400 text-white'; @endphp
                                    <span
                                        class="inline-flex px-2 py-1 text-xs font-bold leading-none rounded-full {{ $cls }}"
                                        title="{{ $consulta->triagem->urgencia }}">
                                        {{ $consulta->triagem->urgencia }}
                                    </span>
                                @else
                                    <span
                                        class="inline-flex px-2 py-1 text-xs font-semibold text-gray-500 bg-gray-100 rounded-full">
                                        Sem triagem
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if ($concluida)
                                    <span
                                        class="inline-flex items-center px-2 py-1 text-xs font-semibold text-green-800 bg-green-100 rounded-full">✅
                                        Concluída</span>
                                @elseif($aguardando)
                                    <span
                                        class="inline-flex items-center px-2 py-1 text-xs font-semibold text-orange-800 bg-orange-100 rounded-full">⏳
                                        Aguardando</span>
                                @else
                                    <span
                                        class="inline-flex items-center px-2 py-1 text-xs font-semibold text-gray-600 bg-gray-100 rounded-full">📋
                                        Sem triagem</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-right space-x-2">
                                <a href="{{ route('consultas.show', $consulta->id_consulta) }}"
                                    class="text-indigo-600 hover:text-indigo-800">Ver Ficha</a>
                                <span class="text-gray-300">|</span>
                                <a href="{{ route('consultas.edit', $consulta->id_consulta) }}"
                                    class="text-blue-600 hover:text-blue-800">
                                    {{ $aguardando ? 'Atender' : 'Editar' }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-3 text-center text-gray-500">Nenhuma consulta encontrada.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3">{{ $consultas->links() }}</div>
    </div>
</x-app-layout>
