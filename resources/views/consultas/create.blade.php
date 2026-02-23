<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            {{ isset($consulta) ? 'Editar Consulta' : 'Nova Consulta (e Receituário)' }}
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto p-6 bg-white rounded border border-gray-200 shadow-sm">
        <form
            action="{{ isset($consulta) ? route('consultas.update', $consulta->id_consulta) : route('consultas.store') }}"
            method="POST">
            @csrf
            @if (isset($consulta))
                @method('PUT')
            @endif

            <h3 class="mb-4 text-lg font-medium text-gray-700 pb-2 border-b">Dados do Atendimento</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Data e Hora -->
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

                <!-- Paciente -->
                <div class="lg:col-span-1">
                    <label class="block text-sm font-medium text-gray-700">Paciente</label>
                    <select name="cpf_paciente" class="mt-1 w-full border-gray-300 rounded focus:ring-blue-500"
                        required>
                        <option value="">Selecione o Paciente</option>
                        @foreach ($pacientes as $paciente)
                            <option value="{{ $paciente->cpf }}"
                                {{ old('cpf_paciente', $consulta->cpf_paciente ?? '') == $paciente->cpf ? 'selected' : '' }}>
                                {{ $paciente->cpf }} - {{ $paciente->pessoa->nome ?? 'N/D' }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-700">Motivo (Anamnese Básica)</label>
                <textarea name="motivo" rows="4" class="mt-1 w-full border-gray-300 rounded focus:ring-blue-500" required>{{ old('motivo', $consulta->motivo ?? '') }}</textarea>
            </div>

            <h3 class="mt-10 mb-4 text-lg font-medium border-l-4 border-green-500 pl-3">Itens de Receita (Opcional)</h3>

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
                <a href="{{ route('consultas.index') }}" class="mr-4 text-gray-600 mt-2">Cancelar</a>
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
        });
    </script>
</x-app-layout>
