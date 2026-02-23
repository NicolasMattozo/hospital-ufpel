<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ isset($paciente) ? 'Editar Paciente: ' . $paciente->pessoa->nome : 'Novo Paciente' }}
        </h2>
    </x-slot>

    <div class="p-6 bg-white rounded-lg shadow-xs">
        <form
            action="{{ isset($paciente) ? route('pacientes.update', $paciente->cpf) : route('pacientes.store') }}"
            method="POST">
            @csrf
            @if (isset($paciente))
                @method('PUT')
            @endif

            <h3 class="mb-4 text-lg font-medium text-gray-700 pb-2 border-b">Dados Pessoais</h3>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <label for="CPF" class="block text-sm font-medium text-gray-700">CPF</label>
                    <input type="text" name="cpf" id="CPF"
                        value="{{ old('cpf', $paciente->cpf ?? '') }}"
                        class="block w-full mt-1 text-sm border-gray-300 rounded-md shadow-sm bg-gray-50 focus:border-blue-400 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                        required {{ isset($paciente) ? 'readonly' : '' }}>
                    @error('CPF')
                        <span class="text-xs text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <div class="lg:col-span-2">
                    <label for="Nome" class="block text-sm font-medium text-gray-700">Nome Completo</label>
                    <input type="text" name="nome" id="Nome"
                        value="{{ old('nome', $paciente->pessoa->nome ?? '') }}"
                        class="block w-full mt-1 text-sm border-gray-300 rounded-md shadow-sm focus:border-blue-400"
                        required>
                    @error('Nome')
                        <span class="text-xs text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="RG" class="block text-sm font-medium text-gray-700">RG</label>
                    <input type="text" name="rg" id="RG"
                        value="{{ old('rg', $paciente->pessoa->rg ?? '') }}"
                        class="block w-full mt-1 text-sm border-gray-300 rounded-md shadow-sm" required>
                    @error('RG')
                        <span class="text-xs text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="data_nascimento" class="block text-sm font-medium text-gray-700">Data de
                        Nascimento</label>
                    <input type="date" name="data_nascimento" id="data_nascimento"
                        value="{{ old('data_nascimento', $paciente->pessoa->data_nascimento ?? '') }}"
                        class="block w-full mt-1 text-sm border-gray-300 rounded-md shadow-sm" required>
                    @error('data_nascimento')
                        <span class="text-xs text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="Sexo" class="block text-sm font-medium text-gray-700">Sexo</label>
                    <select name="sexo" id="Sexo"
                        class="block w-full mt-1 text-sm border-gray-300 rounded-md shadow-sm" required>
                        <option value="M"
                            {{ old('sexo', $paciente->pessoa->sexo ?? '') == 'M' ? 'selected' : '' }}>Masculino
                        </option>
                        <option value="F"
                            {{ old('sexo', $paciente->pessoa->sexo ?? '') == 'F' ? 'selected' : '' }}>Feminino
                        </option>
                    </select>
                </div>

                <div class="lg:col-span-2">
                    <label for="Email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" name="email" id="Email"
                        value="{{ old('email', $paciente->pessoa->email ?? '') }}"
                        class="block w-full mt-1 text-sm border-gray-300 rounded-md shadow-sm" required>
                </div>

                <div class="lg:col-span-3">
                    <label for="Endereco" class="block text-sm font-medium text-gray-700">Endereço Completo</label>
                    <input type="text" name="endereco" id="Endereco"
                        value="{{ old('endereco', $paciente->pessoa->endereco ?? '') }}"
                        class="block w-full mt-1 text-sm border-gray-300 rounded-md shadow-sm" required>
                </div>
            </div>

            <h3 class="mt-8 mb-4 text-lg font-medium text-gray-700 pb-2 border-b">Ficha Médica Base</h3>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                <div>
                    <label for="tipo_sanguineo" class="block text-sm font-medium text-gray-700">Tipo Sanguíneo</label>
                    <select name="tipo_sanguineo" id="tipo_sanguineo"
                        class="block w-full mt-1 text-sm border-gray-300 rounded-md shadow-sm font-bold text-red-700"
                        required>
                        @foreach (['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $ts)
                            <option value="{{ $ts }}"
                                {{ old('tipo_sanguineo', $paciente->tipo_sanguineo ?? '') == $ts ? 'selected' : '' }}>
                                {{ $ts }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label for="historico_doencas" class="block text-sm font-medium text-gray-700">Histórico
                        Pré-existente</label>
                    <textarea name="historico_doencas" id="historico_doencas" rows="3"
                        class="block w-full mt-1 text-sm border-gray-300 rounded-md shadow-sm">{{ old('historico_doencas', $paciente->historico_doencas ?? '') }}</textarea>
                </div>
            </div>

            <div class="flex justify-end mt-8">
                <a href="{{ route('pacientes.index') }}"
                    class="px-4 py-2 mr-4 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                    Cancelar
                </a>
                <button type="submit"
                    class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                    Salvar Paciente
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
