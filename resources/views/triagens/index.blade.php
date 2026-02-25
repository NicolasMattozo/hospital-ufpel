<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Triagens — Fila de Espera
            </h2>
            <a href="{{ route('triagens.create') }}"
                class="px-4 py-2 text-sm text-white bg-orange-500 rounded-lg hover:bg-orange-600 font-semibold shadow">
                + Nova Triagem
            </a>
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
                        <th class="px-4 py-3">Urgência</th>
                        <th class="px-4 py-3">Paciente</th>
                        <th class="px-4 py-3">Data/Hora</th>
                        <th class="px-4 py-3">Sinais Vitais</th>
                        <th class="px-4 py-3">Status da Consulta</th>
                        <th class="px-4 py-3 text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @php
                        $coresMap = [
                            'Vermelho' => ['bg' => 'bg-red-600', 'text' => 'text-white', 'label' => 'EMERGÊNCIA'],
                            'Laranja' => ['bg' => 'bg-orange-500', 'text' => 'text-white', 'label' => 'MUITO URGENTE'],
                            'Amarelo' => ['bg' => 'bg-yellow-400', 'text' => 'text-gray-900', 'label' => 'URGENTE'],
                            'Verde' => ['bg' => 'bg-green-500', 'text' => 'text-white', 'label' => 'POUCO URGENTE'],
                            'Azul' => ['bg' => 'bg-blue-500', 'text' => 'text-white', 'label' => 'NÃO URGENTE'],
                        ];
                    @endphp

                    @forelse($triagens as $triagem)
                        @php
                            $cor = $coresMap[$triagem->urgencia] ?? [
                                'bg' => 'bg-gray-400',
                                'text' => 'text-white',
                                'label' => $triagem->urgencia,
                            ];
                            $consultaConcluida =
                                $triagem->consulta && $triagem->consulta->motivo !== 'Aguardando avaliação médica.';
                        @endphp
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $cor['bg'] }} {{ $cor['text'] }} shadow-sm">
                                    {{ $triagem->urgencia }}
                                </span>
                                <span class="block text-xs text-gray-500 mt-1">{{ $cor['label'] }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <p class="font-semibold text-gray-900 text-sm">
                                    {{ $triagem->consulta->paciente->pessoa->nome ?? 'N/D' }}
                                </p>
                                <p class="text-xs text-gray-500">{{ $triagem->cpf_paciente }}</p>
                            </td>
                            <td class="px-4 py-3 text-sm">
                                <strong>{{ \Carbon\Carbon::parse($triagem->consulta->data ?? now())->format('d/m/Y') }}</strong><br>
                                <span
                                    class="text-gray-500">{{ \Carbon\Carbon::parse($triagem->consulta->hora ?? now())->format('H:i') }}</span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700">
                                @if ($triagem->frequencia_cardiaca)
                                    <span class="block">❤️ {{ $triagem->frequencia_cardiaca }} bpm</span>
                                @endif
                                @if ($triagem->pressao_arterial)
                                    <span class="block">🩺 {{ $triagem->pressao_arterial }}</span>
                                @endif
                                @if (!$triagem->frequencia_cardiaca && !$triagem->pressao_arterial)
                                    <span class="text-gray-400 italic">Não registrado</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if ($consultaConcluida)
                                    <span
                                        class="inline-flex items-center px-2 py-1 text-xs font-semibold text-green-800 bg-green-100 rounded-full">
                                        ✅ Consulta Concluída
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center px-2 py-1 text-xs font-semibold text-orange-800 bg-orange-100 rounded-full">
                                        ⏳ Aguardando Médico
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-right space-x-2">
                                @if ($triagem->consulta)
                                    <a href="{{ route('consultas.show', $triagem->consulta->id_consulta) }}"
                                        class="text-indigo-600 hover:underline">Ver Ficha</a>
                                    <span class="text-gray-300">|</span>
                                @endif
                                <a href="{{ route('triagens.edit', $triagem->id_consulta) }}"
                                    class="text-blue-600 hover:underline">Editar</a>
                                <span class="text-gray-300">|</span>
                                <form action="{{ route('triagens.destroy', $triagem->id_consulta) }}" method="POST"
                                    class="inline" onsubmit="return confirm('Remover triagem?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">Remover</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-400 italic">
                                Nenhuma triagem registrada hoje.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3">{{ $triagens->links() }}</div>
    </div>
</x-app-layout>
