<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Ficha Médica de Atendimento - Consulta #{{ $consulta->id_consulta }}
        </h2>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Info da Consulta -->
        <div class="lg:col-span-2">
            <div class="p-6 bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="flex justify-between border-b pb-4 mb-4">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900 border-l-4 border-blue-500 pl-2">Detalhes Principais
                        </h3>
                        <p class="text-gray-600 mt-2"><strong>Data:</strong>
                            {{ \Carbon\Carbon::parse($consulta->data)->format('d/m/Y') }} às
                            {{ \Carbon\Carbon::parse($consulta->hora)->format('H:i') }}</p>
                    </div>
                </div>

                <div class="mb-4">
                    <p class="text-gray-800 font-semibold mb-1">Motivo do Atendimento:</p>
                    <div class="p-4 bg-gray-50 rounded-lg text-gray-700 text-sm whitespace-pre-wrap">
                        {{ $consulta->motivo }}</div>
                </div>

                <div class="mt-8 border-t pt-4 flex space-x-3">
                    <a href="{{ route('consultas.edit', $consulta->id_consulta) }}"
                        class="px-4 py-2 bg-blue-100 text-blue-700 font-medium rounded hover:bg-blue-200">Editar
                        Consulta</a>
                    <form action="{{ route('consultas.destroy', $consulta->id_consulta) }}" method="POST"
                        onsubmit="return confirm('Apagar consulta permanente?');">
                        @csrf @method('DELETE')
                        <button type="submit"
                            class="px-4 py-2 bg-red-100 text-red-700 font-medium rounded hover:bg-red-200">Excluir
                            Atendimento</button>
                    </form>
                </div>
            </div>

            <!-- Receituário -->
            <div class="p-6 bg-white rounded-lg shadow-sm border border-gray-200 mt-6 print-container">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-gray-900 border-l-4 border-green-500 pl-2">Receituário Médico</h3>
                    <button onclick="window.print()"
                        class="text-sm text-gray-500 hover:text-gray-900 flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
                            </path>
                        </svg>
                        Imprimir Receita
                    </button>
                </div>

                @if ($consulta->receitas->count() > 0)
                    <div class="space-y-4">
                        @foreach ($consulta->receitas as $receita)
                            <div class="p-3 bg-green-50 rounded border border-green-100">
                                <p class="font-bold text-green-900 uppercase">💊 {{ $receita->nome }}</p>
                                <p class="text-sm text-green-800 mt-1">
                                    Aviso: {{ $receita->pivot->quantidade ?? 1 }} unidade(s).
                                    {{ $receita->pivot->frequencia }}
                                    @if ($receita->pivot->duracao)
                                        (Uso por {{ $receita->pivot->duracao }})
                                    @endif
                                </p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 italic">Nenhum medicamento receitado neste atendimento.</p>
                @endif
            </div>
        </div>

        <!-- Sidebar Direito (Paciente e Manchester) -->
        <div class="space-y-6">
            <!-- Box Paciente -->
            <div class="p-4 bg-white rounded-lg shadow-sm border border-gray-200">
                <h4 class="font-bold text-gray-700 mb-3 text-center border-b pb-2">Paciente</h4>
                <div class="text-center">
                    <div
                        class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto text-blue-600 font-bold text-xl mb-2">
                        {{ strtoupper(substr($consulta->paciente->pessoa->nome ?? 'PA', 0, 2)) }}
                    </div>
                    <a href="{{ route('pacientes.show', $consulta->cpf_paciente) }}"
                        class="font-semibold text-gray-900 hover:text-blue-600 block">{{ $consulta->paciente->pessoa->nome ?? 'Não Encontrado' }}</a>
                    <span class="text-xs text-gray-500 block">CPF: {{ $consulta->cpf_paciente }}</span>
                </div>
                <div class="mt-4 pt-4 border-t flex justify-between text-sm">
                    <span class="text-gray-500">Sangue:</span>
                    <strong class="text-red-600">{{ $consulta->paciente->tipo_sanguineo ?? 'N/D' }}</strong>
                </div>
            </div>

            <!-- Box Triagem (Manchester) -->
            <div class="p-4 bg-white rounded-lg shadow-sm border border-gray-200">
                <h4 class="font-bold text-gray-700 mb-3 text-center border-b pb-2">Protocolo Manchester</h4>

                @if ($consulta->triagem)
                    @php
                        $coresObj = [
                            'Vermelho' => ['bg-red-600', 'Emergência Absoluta'],
                            'Laranja' => ['bg-orange-500', 'Muito Urgente'],
                            'Amarelo' => ['bg-yellow-400', 'Urgente'],
                            'Verde' => ['bg-green-500', 'Pouco Urgente'],
                            'Azul' => ['bg-blue-500', 'Não Urgente'],
                        ];
                        $classeBg = $coresObj[$consulta->triagem->urgencia][0] ?? 'bg-gray-500';
                        $lbl = $coresObj[$consulta->triagem->urgencia][1] ?? 'Desconhecido';
                    @endphp
                    <div class="text-center p-4 {{ $classeBg }} rounded-lg text-white shadow-inner mb-4">
                        <span class="block text-3xl font-black">{{ $consulta->triagem->urgencia }}</span>
                        <span class="block text-sm font-medium mt-1 uppercase">{{ $lbl }}</span>
                    </div>

                    <div class="flex justify-between">
                        <a href="{{ route('triagens.edit', $consulta->triagem->id_consulta) }}"
                            class="text-sm text-blue-600 hover:underline">Alterar Triagem</a>
                        <form action="{{ route('triagens.destroy', $consulta->triagem->id_consulta) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit"
                                class="text-sm text-red-600 hover:underline cursor-pointer">Apagar</button>
                        </form>
                    </div>
                @else
                    <div class="text-center p-4 bg-gray-100 rounded-lg border border-gray-200 mb-4">
                        <span class="block text-gray-500 p-2">Paciente Não Triado</span>
                    </div>
                    <a href="{{ route('triagens.create', ['consulta_id' => $consulta->id_consulta]) }}"
                        class="block w-full text-center px-4 py-2 bg-orange-500 text-white font-semibold rounded hover:bg-orange-600">
                        Realizar Triagem
                    </a>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>

<style>
    @media print {
        body * {
            visibility: hidden;
        }

        .print-container,
        .print-container * {
            visibility: visible;
        }

        .print-container {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
    }
</style>
