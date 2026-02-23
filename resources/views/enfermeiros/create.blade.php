<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ isset($enfermeiro) ? 'Editar Enfermeiro' : 'Novo Enfermeiro' }}
        </h2>
    </x-slot>

    <div class="p-6 bg-white rounded-lg shadow-xs">
        <form
            action="{{ isset($enfermeiro) ? route('enfermeiros.update', $enfermeiro->cpf) : route('enfermeiros.store') }}"
            method="POST">
            @csrf
            @if (isset($enfermeiro))
                @method('PUT')
            @endif

            <h3 class="mb-4 text-lg font-medium text-gray-700 pb-2 border-b">Dados Pessoais</h3>
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <!-- Inputs de Pessoa genéricos... -->
                <div>
                    <label>CPF</label>
                    <input type="text" name="cpf" value="{{ old('cpf', $enfermeiro->cpf ?? '') }}"
                        class="w-full mt-1 border-gray-300 rounded-md" required
                        {{ isset($enfermeiro) ? 'readonly' : '' }}>
                </div>
                <div class="lg:col-span-2">
                    <label>Nome Completo</label>
                    <input type="text" name="nome" value="{{ old('nome', $enfermeiro->pessoa->nome ?? '') }}"
                        class="w-full mt-1 border-gray-300 rounded-md" required>
                </div>
                <div>
                    <label>Data de Nascimento</label>
                    <input type="date" name="data_nascimento"
                        value="{{ old('data_nascimento', $enfermeiro->pessoa->data_nascimento ?? '') }}"
                        class="w-full mt-1 border-gray-300 rounded-md" required>
                </div>
                <div>
                    <label>Sexo</label>
                    <select name="sexo" class="w-full mt-1 border-gray-300 rounded-md" required>
                        <option value="M"
                            {{ old('sexo', $enfermeiro->pessoa->sexo ?? '') == 'M' ? 'selected' : '' }}>M</option>
                        <option value="F"
                            {{ old('sexo', $enfermeiro->pessoa->sexo ?? '') == 'F' ? 'selected' : '' }}>F</option>
                    </select>
                </div>
                <div>
                    <label>RG</label>
                    <input type="text" name="rg" value="{{ old('rg', $enfermeiro->pessoa->rg ?? '') }}"
                        class="w-full mt-1 border-gray-300 rounded-md" required>
                </div>
                <div class="lg:col-span-2">
                    <label>Endereço</label>
                    <input type="text" name="endereco"
                        value="{{ old('endereco', $enfermeiro->pessoa->endereco ?? '') }}"
                        class="w-full mt-1 border-gray-300 rounded-md" required>
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email', $enfermeiro->pessoa->email ?? '') }}"
                        class="w-full mt-1 border-gray-300 rounded-md" required>
                </div>
            </div>

            <h3 class="mt-8 mb-4 text-lg font-medium text-gray-700 pb-2 border-b">Registro Profissional</h3>
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 bg-gray-50 p-4 rounded-lg">
                <div>
                    <label class="font-bold">COREN</label>
                    <input type="text" name="coren" value="{{ old('coren', $enfermeiro->coren ?? '') }}"
                        class="w-full mt-1 border-gray-300 rounded-md" required>
                </div>

                <div>
                    <label class="font-bold">Alocação (Enfermaria)</label>
                    <select name="id_enfermaria" class="w-full mt-1 border-gray-300 rounded-md" required>
                        @foreach ($enfermarias as $enf)
                            <option value="{{ $enf->id_enfermaria }}"
                                {{ old('id_enfermaria', $enfermeiro->id_enfermaria ?? '') == $enf->id_enfermaria ? 'selected' : '' }}>
                                ID {{ $enf->id_enfermaria }} - Depto: {{ $enf->departamento->nome ?? '' }} (Leitos:
                                {{ $enf->capacidade }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex justify-end mt-8">
                <button type="submit" class="px-4 py-2 text-white bg-blue-600 rounded-lg hover:bg-blue-700">Salvar
                    Enfermeiro</button>
            </div>
        </form>
    </div>
</x-app-layout>
