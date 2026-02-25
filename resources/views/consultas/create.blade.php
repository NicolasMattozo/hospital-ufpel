<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            {{ isset($consulta) ? 'Editar Consulta e Triagem' : 'Nova Consulta e Triagem' }}
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto p-6 bg-white rounded border border-gray-200 shadow-sm">

        <!-- Alerta de Sugestão de Urgência (Exibido via JS) -->
        <div id="urgencia-alert" class="hidden mb-6 p-4 border-l-4 border-orange-500 bg-orange-50 rounded shadow-sm">
            <div class="flex items-center">
                <svg class="w-6 h-6 text-orange-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div>
                    <h4 class="font-bold text-orange-800">Sugestão do Sistema via PostgreSQL (fn_classificar_urgencia)
                    </h4>
                    <p class="text-orange-700 mt-1">
                        A classificação sugerida pelo protocolo Manchester é
                        <strong id="urgencia-sugerida-text">...</strong>.
                        Você pode adotar esta classificação ou definir manualmente abaixo.
                    </p>
                </div>
            </div>
        </div>

        @if ($errors->any())
            <div class="mb-6 p-4 border border-red-400 bg-red-100 text-red-700 rounded-lg shadow-sm">
                <ul class="list-disc pl-5 font-bold">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ isset($consulta) ? route('consultas.update', $consulta->id_consulta) : route('consultas.store') }}"
            method="POST">
            @csrf
            @if (isset($consulta))
                @method('PUT')
            @endif

            <h3 class="mb-4 text-lg font-medium text-gray-700 pb-2 border-b">Identificação do Paciente</h3>
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700">Paciente</label>
                <select id="cpf_paciente" name="cpf_paciente"
                    class="mt-1 w-full border-gray-300 rounded focus:ring-blue-500" required>
                    <option value="">Selecione o Paciente</option>
                    @foreach ($pacientes as $paciente)
                        <option value="{{ $paciente->cpf }}"
                            {{ old('cpf_paciente', $consulta->cpf_paciente ?? '') == $paciente->cpf ? 'selected' : '' }}>
                            {{ $paciente->cpf }} - {{ $paciente->pessoa->nome ?? 'N/D' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <h3 class="mb-4 text-lg font-medium text-gray-700 pb-2 border-b">1. Triagem (Manchester)</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Classificação de Urgência</label>
                    <select name="urgencia" id="Urgencia"
                        class="block w-full mt-1 border-gray-300 rounded-md shadow-sm font-semibold" required>
                        <option value="">Selecione...</option>
                        @php
                            $colors = [
                                'Vermelho' => 'Emergência (0 min)',
                                'Laranja' => 'Muito Urgente (10 min)',
                                'Amarelo' => 'Urgente (60 min)',
                                'Verde' => 'Pouco Urgente (120 min)',
                                'Azul' => 'Não Urgente (240 min)',
                            ];
                            $oldUrgencia = old('urgencia', $consulta->triagem->urgencia ?? '');
                        @endphp
                        @foreach ($colors as $cor => $desc)
                            <option value="{{ $cor }}"
                                class="font-bold border-l-4 
                                    {{ $cor == 'Vermelho' ? 'border-red-600 text-red-600' : '' }}
                                    {{ $cor == 'Laranja' ? 'border-orange-500 text-orange-600' : '' }}
                                    {{ $cor == 'Amarelo' ? 'border-yellow-400 text-yellow-600' : '' }}
                                    {{ $cor == 'Verde' ? 'border-green-500 text-green-600' : '' }}
                                    {{ $cor == 'Azul' ? 'border-blue-500 text-blue-600' : '' }}
                                "
                                {{ $oldUrgencia == $cor ? 'selected' : '' }}>
                                {{ $cor }} - {{ $desc }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Frequência Cardíaca (bpm)</label>
                    <input type="number" name="frequencia_cardiaca"
                        value="{{ old('frequencia_cardiaca', $consulta->triagem->frequencia_cardiaca ?? '') }}"
                        class="w-full mt-1 border-gray-300 rounded focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Pressão Arterial (ex: 120/80)</label>
                    <input type="text" name="pressao_arterial"
                        value="{{ old('pressao_arterial', $consulta->triagem->pressao_arterial ?? '') }}"
                        class="w-full mt-1 border-gray-300 rounded focus:border-blue-500">
                </div>
            </div>

            <h3 class="mb-4 text-lg font-medium text-gray-700 pb-2 border-b">2. Dados da Consulta</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Data da Consulta</label>
                    <input type="date" name="data"
                        value="{{ old('data', isset($consulta->data) ? \Carbon\Carbon::parse($consulta->data)->format('Y-m-d') : date('Y-m-d')) }}"
                        class="mt-1 w-full border-gray-300 rounded focus:ring-blue-500" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Horário</label>
                    <input type="time" name="hora"
                        value="{{ old('hora', isset($consulta->hora) ? \Carbon\Carbon::parse($consulta->hora)->format('H:i') : date('H:i')) }}"
                        class="mt-1 w-full border-gray-300 rounded focus:ring-blue-500" required>
                </div>
            </div>
            <div class="mb-8">
                <label class="block text-sm font-medium text-gray-700">Motivo (Anamnese Básica)</label>
                <textarea name="motivo" rows="4" class="mt-1 w-full border-gray-300 rounded focus:ring-blue-500" required>{{ old('motivo', $consulta->motivo ?? '') }}</textarea>
            </div>

            <h3 class="mb-4 text-lg font-medium border-l-4 border-green-500 pl-3">3. Itens de Receita (Opcional)</h3>
            <div class="p-4 bg-gray-50 border rounded-lg" id="receituario-container">
                <p class="text-sm text-gray-500 mb-4">Adicione medicamentos clicando no botão abaixo.</p>
                <div id="dynamic-medicines">
                    @php $idx = 0; @endphp
                    @if (isset($consulta) && $consulta->receitas)
                        @foreach ($consulta->receitas as $rec)
                            <div
                                class="flex flex-wrap space-x-2 mb-3 bg-white p-2 rounded shadow-sm items-center med-row">
                                <select name="medicamentos[{{ $idx }}][id_medicamento]"
                                    class="w-1/4 text-sm border-gray-300 rounded">
                                    @foreach ($medicamentos as $md)
                                        <option value="{{ $md->id_medicamento }}"
                                            {{ $md->id_medicamento == $rec->id_medicamento ? 'selected' : '' }}>
                                            {{ $md->principio_ativo }}</option>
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
                                    class="text-red-500 font-black hover:text-red-700 remove-btn">X</button>
                            </div>
                            @php $idx++; @endphp
                        @endforeach
                    @endif
                </div>
                <div class="mt-3">
                    <button type="button" id="add-med"
                        class="text-sm px-3 py-1 bg-green-200 text-green-800 rounded font-medium hover:bg-green-300">+
                        Add Medicamento</button>
                </div>
            </div>

            <div class="flex justify-end mt-8">
                <a href="{{ route('consultas.index') }}" class="mr-4 text-gray-600 mt-2 hover:underline">Cancelar</a>
                <button type="submit"
                    class="px-6 py-2 bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700 shadow border-b-4 border-blue-800 active:border-b-0 active:mt-1">Salvar
                    Ficha Médica</button>
            </div>
        </form>
    </div>

    <!-- Template JS Hidden -->
    <template id="med-template">
        <div class="flex flex-wrap space-x-2 mb-3 bg-white p-2 rounded shadow-sm items-center med-row">
            <select name="medicamentos[{IDX}][id_medicamento]" class="w-1/4 text-sm border-gray-300 rounded">
                <option value="">-- Selecione o Medicamento --</option>
                @foreach ($medicamentos as $md)
                    <option value="{{ $md->id_medicamento }}">{{ $md->principio_ativo }}</option>
                @endforeach
            </select>
            <input type="number" name="medicamentos[{IDX}][quantidade]" placeholder="Qtd"
                class="w-20 text-sm border-gray-300 rounded" title="Quantidade inteira de comprimidos/caixas">
            <input type="text" name="medicamentos[{IDX}][frequencia]" placeholder="Freq Ex: De 8 em 8h"
                class="w-32 text-sm border-gray-300 rounded">
            <input type="text" name="medicamentos[{IDX}][duracao_tratamento]" placeholder="Dur Ex: 5 dias"
                class="w-32 text-sm border-gray-300 rounded">
            <button type="button"
                class="px-2 text-white bg-red-400 font-bold hover:bg-red-600 rounded remove-btn">X</button>
        </div>
    </template>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Receituário JS
            let nextIdx = {{ isset($idx) ? $idx : 0 }};
            const btn = document.getElementById('add-med');
            const container = document.getElementById('dynamic-medicines');
            const template = document.getElementById('med-template').innerHTML;

            btn.addEventListener('click', function() {
                let html = template.replace(/{IDX}/g, nextIdx++);
                container.insertAdjacentHTML('beforeend', html);
            });

            container.addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-btn')) {
                    e.target.closest('.med-row').remove();
                }
            });

            // Triagem AJAX JS
            const pacienteSelect = document.getElementById('cpf_paciente');
            const urgenciaSelect = document.getElementById('Urgencia');
            const alertBox = document.getElementById('urgencia-alert');
            const alertText = document.getElementById('urgencia-sugerida-text');
            const isEditMode = {{ isset($consulta) ? 'true' : 'false' }};

            pacienteSelect.addEventListener('change', async function() {
                const cpf = this.value;
                if (!cpf) {
                    alertBox.classList.add('hidden');
                    return;
                }

                try {
                    const response = await fetch(`/api/pacientes/${cpf}/urgencia`);
                    const data = await response.json();

                    if (data.urgencia) {
                        alertText.textContent = data.urgencia;
                        alertBox.classList.remove('hidden');

                        // Atualiza o select apenas se estivermos criando (não sobrescrever a edição)
                        if (!isEditMode || urgenciaSelect.value === '') {
                            urgenciaSelect.value = data.urgencia;
                        }
                    }
                } catch (error) {
                    console.error('Erro ao buscar sugestão de urgência:', error);
                }
            });

            // Se for edit ou already selected (ex: old() fallback), dispara o gatilho para atualizar a UI do alert se precisar
            if (pacienteSelect.value && !isEditMode) {
                pacienteSelect.dispatchEvent(new Event('change'));
            }
        });
    </script>
</x-app-layout>
