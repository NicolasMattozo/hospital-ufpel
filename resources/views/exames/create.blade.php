<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ isset($exame) ? 'Lançar Parecer - Exame #' . $exame->id_exame : 'Nova Solicitação de Exame' }}
        </h2>
    </x-slot>

    <div class="p-6 bg-white rounded-lg shadow-xs max-w-4xl mx-auto">
        <form action="{{ isset($exame) ? route('exames.update', $exame->id_exame) : route('exames.store') }}"
            method="POST">
            @csrf
            @if (isset($exame))
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Paciente (CPF) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Paciente Solicitante</label>
                    <select name="cpf_paciente" class="mt-1 w-full border-gray-300 rounded" required>
                        <option value="">-- Escolha um Paciente --</option>
                        @foreach ($pacientes as $paciente)
                            <option value="{{ $paciente->cpf }}"
                                {{ old('cpf_paciente', $exame->cpf_paciente ?? '') == $paciente->cpf ? 'selected' : '' }}>
                                {{ $paciente->pessoa->nome ?? $paciente->cpf }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Médico (CRM) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Médico Demandante</label>
                    <select name="cpf_medico" class="mt-1 w-full border-gray-300 rounded">
                        <option value="">A Pedido do Próprio Paciente</option>
                        @foreach ($medicos as $medico)
                            <option value="{{ $medico->cpf }}"
                                {{ old('cpf_medico', $exame->cpf_medico ?? '') == $medico->cpf ? 'selected' : '' }}>
                                CRM {{ $medico->crm }} - {{ $medico->pessoa->nome ?? '' }}
                            </option>
                        @endforeach
                    </select>
                    <span class="text-xs text-gray-500 pt-1 block">Opcional caso solicitado previamente, se houver
                        referência de CRM informe-o</span>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                <!-- Tipo do Exame -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Tipo de Exame</label>
                    <input type="text" name="tipo" value="{{ old('tipo', $exame->tipo ?? '') }}"
                        class="mt-1 w-full border-gray-300 rounded" required>
                </div>

                <!-- Data do Exame -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Data do Exame</label>
                    <input type="date" name="data"
                        value="{{ old('data', isset($exame->data) ? \Carbon\Carbon::parse($exame->data)->format('Y-m-d') : date('Y-m-d')) }}"
                        class="mt-1 w-full border-gray-300 rounded" required>
                </div>
            </div>

            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-700">Resultado do Exame (Opcional)</label>
                <input type="text" name="resultado" value="{{ old('resultado', $exame->resultado ?? '') }}"
                    class="mt-1 w-full border-gray-300 rounded">
            </div>

            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-700">Parecer Clínico (Resultado / Outros
                    Campos)</label>
                <textarea name="laudo" rows="5"
                    placeholder="Descreva os laudos e métricas detalhadas obtidas na amostra ou imagem."
                    class="mt-1 w-full border-gray-300 rounded">{{ old('laudo', $exame->laudo ?? '') }}</textarea>
            </div>

            <div class="flex justify-end mt-8">
                <a href="{{ route('exames.index') }}"
                    class="mr-4 text-gray-600 border border-gray-300 px-4 py-2 rounded">Descartar</a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded shadow">Registrar Laudo</button>
            </div>
        </form>
    </div>
</x-app-layout>
