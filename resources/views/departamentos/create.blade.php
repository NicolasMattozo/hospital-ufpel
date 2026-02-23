<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ isset($departamento) ? 'Editar Departamento' : 'Novo Departamento' }}
        </h2>
    </x-slot>

    <div class="p-6 bg-white rounded-lg shadow-xs">
        <form
            action="{{ isset($departamento) ? route('departamentos.update', $departamento->id_departamento) : route('departamentos.store') }}"
            method="POST">
            @csrf
            @if (isset($departamento))
                @method('PUT')
            @endif

            <div class="mb-4">
                <label for="Nome" class="block text-sm font-medium text-gray-700">Nome do Departamento</label>
                <input type="text" name="nome" id="Nome" value="{{ old('nome', $departamento->nome ?? '') }}"
                    class="block w-full mt-1 text-sm border-gray-300 rounded-md shadow-sm focus:border-blue-400 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                    required>
                @error('Nome')
                    <span class="text-xs text-red-600">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex justify-end mt-6">
                <a href="{{ route('departamentos.index') }}"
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
