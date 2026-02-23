<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Prontuário Médico
            </h2>
            <a href="{{ route('pacientes.index') }}" class="text-sm text-gray-600 hover:text-gray-900">&larr; Voltar</a>
        </div>
    </x-slot>

    <!-- Header Paciente -->
    <div class="p-6 mb-6 bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="flex justify-between items-start">
            <div>
                <h3 class="text-2xl font-bold text-gray-900">{{ $paciente->pessoa->nome }}</h3>
                <p class="text-gray-600 mt-1">
                    <strong>CPF:</strong> {{ $paciente->cpf }} |
                    <strong>Nascimento:</strong>
                    {{ \Carbon\Carbon::parse($paciente->pessoa->data_nascimento)->format('d/m/Y') }} |
                    <strong>RG:</strong> {{ $paciente->pessoa->rg }}
                </p>
                <p class="text-gray-600 mt-1">
                    <strong>Endereço:</strong> {{ $paciente->pessoa->endereco }} |
                    <strong>Email:</strong> {{ $paciente->pessoa->email }}
                </p>
            </div>
            <div class="px-4 py-2 bg-red-50 rounded-lg border border-red-200 text-center">
                <p class="text-xs font-semibold text-red-800 uppercase">Sangue</p>
                <p class="text-2xl font-black text-red-600">{{ $paciente->tipo_sanguineo }}</p>
            </div>
        </div>
        <div class="mt-4 p-4 bg-yellow-50 rounded-lg border border-yellow-200 text-sm text-yellow-800">
            <strong>Histórico de Doenças:</strong>
            {{ $paciente->historico_doencas ?: 'Nenhum histórico reportado.' }}
        </div>
    </div>

    <!-- Timeline/Tabs -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Consultas e Triagens -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h4 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b">Histórico de Consultas</h4>

            <div class="space-y-4">
                @forelse($paciente->consultas as $consulta)
                    <div class="p-4 border rounded-lg hover:shadow-md bg-gray-50 flex justify-between items-center">
                        <div>
                            <p class="text-sm font-bold text-gray-800">Dia
                                {{ \Carbon\Carbon::parse($consulta->data)->format('d/m/Y') }} às
                                {{ \Carbon\Carbon::parse($consulta->hora)->format('H:i') }}</p>
                            <p class="text-sm text-gray-600 mt-1"><strong>Motivo:</strong> {{ $consulta->motivo }}</p>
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
                                <div class="mt-2 inline-flex items-center space-x-2">
                                    <span class="w-3 h-3 rounded-full {{ $corBg }}"></span>
                                    <span class="text-xs font-semibold text-gray-700 uppercase">Protocolo:
                                        {{ $consulta->triagem->urgencia }}</span>
                                </div>
                            @else
                                <span class="text-xs text-orange-500 font-semibold inline-block mt-2">Aguardando
                                    Triagem</span>
                            @endif
                        </div>
                        <div>
                            <a href="{{ route('consultas.show', $consulta->id_consulta) }}"
                                class="text-sm text-blue-600 hover:underline">Ver detalhes</a>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">Nenhuma consulta registrada.</p>
                @endforelse
            </div>
        </div>

        <!-- Internações -->
        <div class="space-y-6">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h4 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b">Internações Atuais/Anteriores</h4>

                <div class="space-y-3">
                    @forelse($paciente->internacoes as $internacao)
                        <div
                            class="p-3 border-l-4 {{ empty($internacao->data_prev_alta) ? 'border-red-500 bg-red-50' : 'border-green-500 bg-green-50' }} rounded-r-lg">
                            <p class="text-sm text-gray-800 font-semibold">Enfermaria ID:
                                {{ $internacao->enfermaria->id ?? '...' }}</p>
                            <p class="text-xs text-gray-600">Alta Prevista:
                                {{ $internacao->data_prev_alta ? \Carbon\Carbon::parse($internacao->data_prev_alta)->format('d/m/Y H:i') : 'Em andamento' }}
                            </p>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">Nenhuma internação.</p>
                    @endforelse
                </div>
            </div>

            <!-- Exames -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h4 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b">Exames</h4>

                <div class="space-y-3">
                    @forelse($paciente->exames as $exame)
                        <div class="p-3 border rounded-lg bg-gray-50">
                            <p class="text-sm text-gray-800 font-semibold">Exame ID: {{ $exame->id_exame }}</p>
                            <p class="text-xs text-gray-600">Log: {{ $exame->laudo ?? 'Resultado Pendente' }}
                            </p>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">Nenhum exame cadastrado.</p>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
