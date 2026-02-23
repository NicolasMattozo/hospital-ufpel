<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ isset($medico) ? 'Editar Médico' : 'Novo Médico' }}
        </h2>
    </x-slot>

    <div class="p-6 bg-white rounded-lg shadow-xs">
        <form action="{{ isset($medico) ? route('medicos.update', $medico->cpf) : route('medicos.store') }}"
            method="POST">
            @csrf
            @if (isset($medico))
                @method('PUT')
            @endif

            <h3 class="mb-4 text-lg font-medium text-gray-700 pb-2 border-b">Dados Pessoais</h3>
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <!-- Inputs de Pessoa (reaproveitados de paciente mas customizados p/ médico) -->
                <div>
                    <label>CPF</label>
                    <input type="text" name="cpf" value="{{ old('cpf', $medico->cpf ?? '') }}"
                        class="w-full mt-1 border-gray-300 rounded-md" required {{ isset($medico) ? 'readonly' : '' }}>
                </div>
                <div class="lg:col-span-2">
                    <label>Nome Completo</label>
                    <input type="text" name="nome" value="{{ old('nome', $medico->pessoa->nome ?? '') }}"
                        class="w-full mt-1 border-gray-300 rounded-md" required>
                </div>
                <div>
                    <label>Data de Nascimento</label>
                    <input type="date" name="data_nascimento"
                        value="{{ old('data_nascimento', $medico->pessoa->data_nascimento ?? '') }}"
                        class="w-full mt-1 border-gray-300 rounded-md" required>
                </div>
                <div>
                    <label>Sexo</label>
                    <select name="sexo" class="w-full mt-1 border-gray-300 rounded-md" required>
                        <option value="M" {{ old('sexo', $medico->pessoa->sexo ?? '') == 'M' ? 'selected' : '' }}>M
                        </option>
                        <option value="F" {{ old('sexo', $medico->pessoa->sexo ?? '') == 'F' ? 'selected' : '' }}>F
                        </option>
                    </select>
                </div>
                <div>
                    <label>RG</label>
                    <input type="text" name="rg" value="{{ old('rg', $medico->pessoa->rg ?? '') }}"
                        class="w-full mt-1 border-gray-300 rounded-md" required>
                </div>
                <div class="lg:col-span-2">
                    <label>Endereço</label>
                    <input type="text" name="endereco" value="{{ old('endereco', $medico->pessoa->endereco ?? '') }}"
                        class="w-full mt-1 border-gray-300 rounded-md" required>
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email', $medico->pessoa->email ?? '') }}"
                        class="w-full mt-1 border-gray-300 rounded-md" required>
                </div>
            </div>

            <h3 class="mt-8 mb-4 text-lg font-medium text-gray-700 pb-2 border-b">Atribuições Hospitalares</h3>
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-3 bg-gray-50 p-4 rounded-lg">
                <div>
                    <label class="font-bold">CRM</label>
                    <input type="text" name="crm" value="{{ old('crm', $medico->crm ?? '') }}"
                        class="w-full mt-1 border-gray-300 rounded-md border-blue-200 focus:ring-blue-500 bg-white"
                        required>
                </div>

                <div>
                    <label class="font-bold">Departamento Base</label>
                    <select name="id_departamento" class="w-full mt-1 border-gray-300 rounded-md bg-white" required>
                        @foreach ($departamentos as $dept)
                            <option value="{{ $dept->id_departamento }}"
                                {{ old('id_departamento', $medico->id_departamento ?? '') == $dept->id_departamento ? 'selected' : '' }}>
                                {{ $dept->nome }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="font-bold">Especialidades</label>
                    <select name="especialidades[]" multiple
                        class="w-full mt-1 border-gray-300 rounded-md h-32 bg-white" required>
                        @php $selecionadas = isset($medico) ? $medico->especialidades->pluck('id_especialidade')->toArray() : []; @endphp
                        @foreach ($especialidades as $esp)
                            <option value="{{ $esp->id_especialidade }}"
                                {{ in_array($esp->id_especialidade, old('especialidades', $selecionadas)) ? 'selected' : '' }}>
                                {{ $esp->nome }}</option>
                        @endforeach
                    </select>
                    <p class="text-xs text-gray-500 mt-1">Segure Ctrl/Cmd para selecionar várias</p>
                </div>
            </div>

            <div class="flex justify-end mt-8">
                <button type="submit" class="px-4 py-2 text-white bg-blue-600 rounded-lg hover:bg-blue-700">Salvar
                    Médico</button>
            </div>
        </form>
    </div>
</x-app-layout>
