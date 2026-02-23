<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ isset($especialidade) ? 'Editar Especialidade' : 'Nova Especialidade' }}
        </h2>
    </x-slot>

    <div class="p-6 bg-white rounded-lg shadow-xs">
        <form
            action="{{ isset($especialidade) ? route('especialidades.update', $especialidade->id_especialidade) : route('especialidades.store') }}"
            method="POST">
            @csrf
            @if (isset($especialidade))
                @method('PUT')
            @endif

            <div class="mb-4">
                <label for="nome_especialidade" class="block text-sm font-medium text-gray-700">Nome da
                    Especialidade</label>
                <input type="text" name="nome_especialidade" id="nome_especialidade"
                    value="{{ old('nome_especialidade', $especialidade->nome_especialidade ?? '') }}"
                    class="block w-full mt-1 text-sm border-gray-300 rounded-md shadow-sm focus:border-blue-400 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                    required>
                @error('nome_especialidade')
                    <span class="text-xs text-red-600">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex justify-end mt-6">
                <a href="{{ route('especialidades.index') }}"
                    class="px-4 py-2 mr-4 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                    Cancelar
                </a>
                <button type="submit"
                    class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                    Salvar
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
