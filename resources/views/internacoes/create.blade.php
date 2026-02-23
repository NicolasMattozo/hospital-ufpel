<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ isset($internacao) ? 'Modificar Prescrição da Internação' : 'Admissão Hospitalar (Nova Internação)' }}
        </h2>
    </x-slot>

    <div class="p-6 bg-white rounded-lg shadow-sm max-w-5xl mx-auto border-t-4 border-blue-600">

        @if (!isset($internacao))
            <p class="text-sm text-gray-500 mb-6 bg-blue-50 p-3 rounded">
                <strong>Nota do Sistema:</strong> Ao salvar este formulário, o PostgreSQL disparará silenciosamente a
                trigger <strong>`trg_log_nova_internacao`</strong> anexando um log inalterável da admissão para
                auditoria clínica na tabela Log_Internacao.
            </p>
        @endif

        @if ($errors->any())
            <div class="mb-4 p-4 border border-red-400 bg-red-100 text-red-700 rounded-lg shadow-sm">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ isset($internacao) ? route('internacoes.update', $internacao->id_internacao) : route('internacoes.store') }}"
            method="POST">
            @csrf
            @if (isset($internacao))
                @method('PUT')
            @endif

            <h3 class="mb-4 text-lg font-medium text-gray-700 pb-2 border-b">Atores / Envolvidos</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Paciente (CPF) -->
                <div>
                    <label class="block text-sm font-bold text-gray-700">Paciente Submetido</label>
                    <select name="cpf_paciente" class="mt-1 w-full border-gray-300 rounded focus:ring-blue-500"
                        required>
                        <option value="">A Buscar do Banco...</option>
                        @foreach ($pacientes as $paciente)
                            <option value="{{ $paciente->cpf }}"
                                {{ old('cpf_paciente', $internacao->cpf_paciente ?? '') == $paciente->cpf ? 'selected' : '' }}>
                                {{ $paciente->pessoa->nome ?? '' }} (CPF: {{ $paciente->cpf }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Enfermeiro Chefe -->
                <div class="lg:col-span-2">
                    <label class="block text-sm font-bold text-gray-700">Chefia de Enfermagem Delegada</label>
                    <select name="cpf_enfermeiro" class="mt-1 w-full border-gray-300 rounded focus:ring-blue-500"
                        required>
                        <option value="">A Buscar do Banco...</option>
                        @foreach ($enfermeiros as $enf)
                            <option value="{{ $enf->cpf }}"
                                {{ old('cpf_enfermeiro', $internacao->cpf_enfermeiro ?? '') == $enf->cpf ? 'selected' : '' }}>
                                {{ $enf->pessoa->nome ?? '' }} | COREN {{ $enf->coren }} -> Alo: (ID
                                {{ $enf->id_enfermaria }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <h3 class="mt-8 mb-4 text-lg font-medium text-gray-700 pb-2 border-b">Configuração do Leito e Permanência
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-gray-50 p-4 rounded border mb-6">
                <div>
                    <label class="block text-sm text-gray-700 font-bold mb-1">Motivo da Internação</label>
                    <input type="text" name="motivo" value="{{ old('motivo', $internacao->motivo ?? '') }}"
                        class="w-full border-gray-300 rounded" required>
                </div>
                <div>
                    <label class="block text-sm text-gray-700 font-bold mb-1">Data de Entrada</label>
                    <input type="datetime-local" name="data_entrada"
                        value="{{ old('data_entrada', isset($internacao->data_entrada) ? \Carbon\Carbon::parse($internacao->data_entrada)->format('Y-m-d\TH:i') : '') }}"
                        class="w-full border-gray-300 rounded" required>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-gray-50 p-4 rounded border">

                <div>
                    <label class="block text-sm text-gray-700 font-bold mb-1">Destinação Fisica (Enfermaria)</label>
                    <select name="id_enfermaria" class="w-full border-gray-300 rounded" required>
                        @foreach ($enfermarias as $enf)
                            <option value="{{ $enf->id_enfermaria }}"
                                {{ old('id_enfermaria', $internacao->id_enfermaria ?? '') == $enf->id_enfermaria ? 'selected' : '' }}>
                                Unidade/Ala: {{ $enf->id_enfermaria }} - Subordinação:
                                {{ $enf->departamento->nome ?? '?' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm text-gray-700 font-bold mb-1">Término de Custódia (Data/Hora de
                        Alta)</label>
                    <input type="datetime-local" name="data_prev_alta"
                        value="{{ old('data_prev_alta', isset($internacao->data_prev_alta) ? \Carbon\Carbon::parse($internacao->data_prev_alta)->format('Y-m-d\TH:i') : '') }}"
                        class="w-full border-gray-300 rounded">
                    <span class="text-xs text-gray-500">Deixe em branco se for internação por tempo
                        indeterminado/gravíssimo.</span>
                </div>
            </div>

            <div class="flex justify-end mt-8 border-t pt-4">
                <a href="{{ route('internacoes.index') }}"
                    class="mr-4 text-gray-600 border px-4 py-2 rounded shadow-sm bg-white hover:bg-gray-100">Abortar
                    Admissão</a>
                <button type="submit"
                    class="px-6 py-2 bg-blue-700 text-white font-bold rounded shadow-md hover:bg-blue-800 active:mt-1 border-b-4 border-blue-900 active:border-b-0">
                    Processar Matrícula (Gravar no Banco)
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
