<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">
                🩺 Atendimento Médico — Consulta #{{ $consulta->id_consulta }}
            </h2>
            <a href="{{ route('consultas.index') }}" class="text-sm text-gray-500 hover:text-gray-800">← Voltar</a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Coluna Principal: Campos do Médico -->
        <div class="lg:col-span-2">
            <div class="p-6 bg-white rounded-lg border border-gray-200 shadow-sm">

                @if ($errors->any())
                    <div class="mb-6 p-4 border border-red-400 bg-red-100 text-red-700 rounded-lg">
                        <ul class="list-disc pl-5 text-sm font-semibold">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('consultas.update', $consulta->id_consulta) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <h3 class="mb-4 text-base font-semibold text-gray-700 pb-2 border-b">
                        Dados do Atendimento
                    </h3>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Data</label>
                            <input type="date" name="data"
                                value="{{ old('data', \Carbon\Carbon::parse($consulta->data)->format('Y-m-d')) }}"
                                class="w-full border-gray-300 rounded focus:ring-blue-500" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Horário</label>
                            <input type="time" name="hora"
                                value="{{ old('hora', \Carbon\Carbon::parse($consulta->hora)->format('H:i')) }}"
                                class="w-full border-gray-300 rounded focus:ring-blue-500" required>
                        </div>
                    </div>

                    <!-- Paciente (read-only) -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Paciente</label>
                        <input type="hidden" name="cpf_paciente" value="{{ $consulta->cpf_paciente }}">
                        <div class="px-3 py-2 bg-gray-100 rounded border border-gray-200 text-sm text-gray-700">
                            {{ $consulta->paciente->pessoa->nome ?? 'N/D' }} — {{ $consulta->cpf_paciente }}
                        </div>
                    </div>

                    <!-- Urgência (hidden — mantém valor atual) -->
                    <input type="hidden" name="urgencia" value="{{ $consulta->triagem->urgencia ?? 'Verde' }}">

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Motivo / Anamnese</label>
                        <textarea name="motivo" rows="5" class="w-full border-gray-300 rounded focus:ring-blue-500"
                            placeholder="Descreva o motivo do atendimento, histórico e observações clínicas..." required>{{ old('motivo', $consulta->motivo === 'Aguardando avaliação médica.' ? '' : $consulta->motivo) }}</textarea>
                        @if ($consulta->motivo === 'Aguardando avaliação médica.')
                            <p class="text-xs text-orange-600 mt-1">⚠️ Este campo foi preenchido automaticamente pelo
                                sistema. Por favor, insira o motivo real do atendimento.</p>
                        @endif
                    </div>

                    <h3 class="mb-4 text-base font-semibold text-gray-700 pb-2 border-b border-green-200">
                        Receituário (Opcional)
                    </h3>

                    <div class="p-4 bg-gray-50 border rounded-lg mb-6" id="receituario-container">
                        <p class="text-sm text-gray-500 mb-3">Adicione medicamentos ao receituário.</p>
                        <div id="dynamic-medicines">
                            @php $idx = 0; @endphp
                            @foreach ($consulta->receitas as $rec)
                                <div
                                    class="flex flex-wrap gap-2 mb-3 bg-white p-2 rounded shadow-sm items-center med-row">
                                    <select name="medicamentos[{{ $idx }}][id_medicamento]"
                                        class="w-1/4 text-sm border-gray-300 rounded">
                                        @foreach ($medicamentos as $md)
                                            <option value="{{ $md->id_medicamento }}"
                                                {{ $md->id_medicamento == $rec->id_medicamento ? 'selected' : '' }}>
                                                {{ $md->principio_ativo }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <input type="number" name="medicamentos[{{ $idx }}][quantidade]"
                                        value="{{ $rec->pivot->quantidade }}" placeholder="Qtd"
                                        class="w-20 text-sm border-gray-300 rounded">
                                    <input type="text" name="medicamentos[{{ $idx }}][frequencia]"
                                        value="{{ $rec->pivot->frequencia }}" placeholder="Freq Ex: 8/8h"
                                        class="w-32 text-sm border-gray-300 rounded">
                                    <input type="text" name="medicamentos[{{ $idx }}][duracao_tratamento]"
                                        value="{{ $rec->pivot->duracao }}" placeholder="Dur Ex: 5 dias"
                                        class="w-32 text-sm border-gray-300 rounded">
                                    <button type="button"
                                        class="text-red-500 font-bold hover:text-red-700 remove-btn">✕</button>
                                </div>
                                @php $idx++; @endphp
                            @endforeach
                        </div>
                        <button type="button" id="add-med"
                            class="text-sm px-3 py-1 bg-green-200 text-green-800 rounded font-medium hover:bg-green-300 mt-2">
                            + Add Medicamento
                        </button>
                    </div>

                    <div class="flex justify-end gap-3">
                        <a href="{{ route('consultas.index') }}"
                            class="px-4 py-2 text-gray-600 hover:underline mt-2">Cancelar</a>
                        <button type="submit"
                            class="px-6 py-2 bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700 shadow border-b-4 border-blue-800 active:border-b-0">
                            Salvar Atendimento
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Sidebar: Triagem em Read-Only -->
        <div class="space-y-4">
            <!-- Paciente info -->
            <div class="p-4 bg-white rounded-lg border border-gray-200 shadow-sm">
                <h4 class="font-bold text-gray-700 mb-3 text-center border-b pb-2">Paciente</h4>
                <div class="text-center">
                    <div
                        class="w-14 h-14 bg-blue-100 rounded-full flex items-center justify-center mx-auto text-blue-700 font-bold text-lg mb-2">
                        {{ strtoupper(substr($consulta->paciente->pessoa->nome ?? 'PA', 0, 2)) }}
                    </div>
                    <a href="{{ route('pacientes.show', $consulta->cpf_paciente) }}"
                        class="font-semibold text-gray-900 hover:text-blue-600 block text-sm">
                        {{ $consulta->paciente->pessoa->nome ?? 'N/D' }}
                    </a>
                    <span class="text-xs text-gray-500">CPF: {{ $consulta->cpf_paciente }}</span>
                </div>
                <div class="mt-3 pt-3 border-t flex justify-between text-sm">
                    <span class="text-gray-500">Tipo Sanguíneo:</span>
                    <strong class="text-red-600">{{ $consulta->paciente->tipo_sanguineo ?? 'N/D' }}</strong>
                </div>
            </div>

            <!-- Triagem do enfermeiro (read-only para o médico) -->
            <div class="p-4 bg-white rounded-lg border border-gray-200 shadow-sm">
                <h4 class="font-bold text-gray-700 mb-3 text-center border-b pb-2">Triagem (Manchester)</h4>

                @if ($consulta->triagem)
                    @php
                        $coresObj = [
                            'Vermelho' => ['bg-red-600', 'Emergência Absoluta'],
                            'Laranja' => ['bg-orange-500', 'Muito Urgente'],
                            'Amarelo' => ['bg-yellow-400', 'Urgente'],
                            'Verde' => ['bg-green-500', 'Pouco Urgente'],
                            'Azul' => ['bg-blue-500', 'Não Urgente'],
                        ];
                        [$classeBg, $lbl] = $coresObj[$consulta->triagem->urgencia] ?? ['bg-gray-500', 'Desconhecido'];
                    @endphp
                    <div class="text-center p-4 {{ $classeBg }} rounded-lg text-white shadow-inner mb-4">
                        <span class="block text-2xl font-black">{{ $consulta->triagem->urgencia }}</span>
                        <span class="block text-xs font-medium mt-1 uppercase">{{ $lbl }}</span>
                    </div>
                    <div class="space-y-2 text-sm text-gray-700">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Freq. Cardíaca:</span>
                            <strong>{{ $consulta->triagem->frequencia_cardiaca ? $consulta->triagem->frequencia_cardiaca . ' bpm' : '—' }}</strong>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Pressão Arterial:</span>
                            <strong>{{ $consulta->triagem->pressao_arterial ?? '—' }}</strong>
                        </div>
                    </div>
                    <p class="text-xs text-gray-400 text-center mt-3 italic">Registrado pelo enfermeiro</p>
                @else
                    <div class="text-center p-4 bg-gray-100 rounded-lg">
                        <span class="text-gray-500 text-sm">Paciente sem triagem registrada.</span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Template JS -->
    <template id="med-template">
        <div class="flex flex-wrap gap-2 mb-3 bg-white p-2 rounded shadow-sm items-center med-row">
            <select name="medicamentos[{IDX}][id_medicamento]" class="w-1/4 text-sm border-gray-300 rounded">
                <option value="">— Medicamento —</option>
                @foreach ($medicamentos as $md)
                    <option value="{{ $md->id_medicamento }}">{{ $md->principio_ativo }}</option>
                @endforeach
            </select>
            <input type="number" name="medicamentos[{IDX}][quantidade]" placeholder="Qtd"
                class="w-20 text-sm border-gray-300 rounded">
            <input type="text" name="medicamentos[{IDX}][frequencia]" placeholder="Ex: 8/8h"
                class="w-32 text-sm border-gray-300 rounded">
            <input type="text" name="medicamentos[{IDX}][duracao_tratamento]" placeholder="Ex: 5 dias"
                class="w-32 text-sm border-gray-300 rounded">
            <button type="button"
                class="text-white bg-red-400 px-2 font-bold hover:bg-red-600 rounded remove-btn">✕</button>
        </div>
    </template>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let nextIdx = {{ $idx ?? 0 }};
            const btn = document.getElementById('add-med');
            const container = document.getElementById('dynamic-medicines');
            const template = document.getElementById('med-template').innerHTML;

            btn.addEventListener('click', function() {
                container.insertAdjacentHTML('beforeend', template.replace(/{IDX}/g, nextIdx++));
            });

            container.addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-btn')) e.target.closest('.med-row').remove();
            });
        });
    </script>
</x-app-layout>
