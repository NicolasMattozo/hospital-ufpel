<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                ⚕️ Nova Triagem — Protocolo Manchester
            </h2>
            <a href="{{ route('triagens.index') }}" class="text-sm text-gray-500 hover:text-gray-800">← Voltar</a>
        </div>
    </x-slot>

    <div class="max-w-3xl mx-auto p-6 bg-white rounded-lg border border-gray-200 shadow-sm">

        <!-- Alerta Manchester (dinâmico via JS) -->
        <div id="urgencia-alert" class="hidden mb-6 p-4 border-l-4 border-orange-500 bg-orange-50 rounded shadow-sm">
            <div class="flex items-start gap-3">
                <svg class="w-6 h-6 text-orange-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <h4 class="font-bold text-orange-800 text-sm">Sugestão do Sistema — fn_classificar_urgencia
                        (PostgreSQL)</h4>
                    <p id="urgencia-mensagem" class="text-orange-700 text-sm mt-1"></p>
                    <p class="text-orange-600 text-xs mt-1">Você pode confirmar ou alterar manualmente abaixo.</p>
                </div>
            </div>
        </div>

        @if ($errors->any())
            <div class="mb-6 p-4 border border-red-400 bg-red-100 text-red-700 rounded-lg">
                <ul class="list-disc pl-5 text-sm font-semibold">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('triagens.store') }}" method="POST">
            @csrf

            <!-- Paciente -->
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Paciente</label>
                <select id="cpf_paciente" name="cpf_paciente"
                    class="w-full border-gray-300 rounded-md focus:ring-orange-500 focus:border-orange-500" required>
                    <option value="">— Selecione o paciente —</option>
                    @foreach ($pacientes as $paciente)
                        <option value="{{ $paciente->cpf }}"
                            {{ old('cpf_paciente') == $paciente->cpf ? 'selected' : '' }}>
                            {{ $paciente->pessoa->nome ?? 'N/D' }} — {{ $paciente->cpf }}
                        </option>
                    @endforeach
                </select>
            </div>

            <hr class="my-6 border-gray-200">
            <h3 class="text-base font-semibold text-gray-700 mb-4">Classificação Manchester</h3>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-6">
                <!-- Urgência -->
                <div class="sm:col-span-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nível de Urgência</label>
                    <select name="urgencia" id="Urgencia"
                        class="w-full border-gray-300 rounded-md font-semibold focus:ring-orange-500" required>
                        <option value="">— Selecione —</option>
                        @php
                            $cores = [
                                'Vermelho' => 'Emergência (0 min)',
                                'Laranja' => 'Muito Urgente (10 min)',
                                'Amarelo' => 'Urgente (60 min)',
                                'Verde' => 'Pouco Urgente (120 min)',
                                'Azul' => 'Não Urgente (240 min)',
                            ];
                        @endphp
                        @foreach ($cores as $cor => $desc)
                            <option value="{{ $cor }}" {{ old('urgencia') == $cor ? 'selected' : '' }}>
                                {{ $cor }} — {{ $desc }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- FC -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Freq. Cardíaca (bpm)</label>
                    <input type="number" name="frequencia_cardiaca" min="0" max="300"
                        value="{{ old('frequencia_cardiaca') }}" placeholder="Ex: 78"
                        class="w-full border-gray-300 rounded-md focus:ring-orange-500">
                </div>

                <!-- PA -->
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pressão Arterial</label>
                    <input type="text" name="pressao_arterial" value="{{ old('pressao_arterial') }}"
                        placeholder="Ex: 120/80" class="w-full border-gray-300 rounded-md focus:ring-orange-500">
                </div>
            </div>

            <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 text-xs text-blue-700 mb-6">
                💡 Após salvar, o sistema registrará automaticamente a consulta como <strong>"Aguardando avaliação
                    médica"</strong>.
                O médico completará o atendimento depois.
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('triagens.index') }}"
                    class="px-4 py-2 text-gray-700 border rounded-lg hover:bg-gray-50">Cancelar</a>
                <button type="submit"
                    class="px-6 py-2 bg-orange-500 text-white font-bold rounded-lg hover:bg-orange-600 shadow border-b-4 border-orange-700 active:border-b-0 active:mt-px">
                    Registrar Triagem
                </button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const select = document.getElementById('cpf_paciente');
            const urgenciaSelect = document.getElementById('Urgencia');
            const alertBox = document.getElementById('urgencia-alert');
            const mensagemEl = document.getElementById('urgencia-mensagem');

            select.addEventListener('change', async function() {
                const cpf = this.value;
                alertBox.classList.add('hidden');

                if (!cpf) return;

                try {
                    const res = await fetch(`/api/pacientes/${encodeURIComponent(cpf)}/urgencia`);
                    const data = await res.json();

                    if (data.urgencia) {
                        urgenciaSelect.value = data.urgencia;
                        mensagemEl.textContent = data.mensagem || `Urgência sugerida: ${data.urgencia}`;
                        alertBox.classList.remove('hidden');
                    }
                } catch (e) {
                    console.error('Erro ao buscar urgência:', e);
                }
            });

            // Dispara se já há valor selecionado (ex: old())
            if (select.value) select.dispatchEvent(new Event('change'));
        });
    </script>
</x-app-layout>
