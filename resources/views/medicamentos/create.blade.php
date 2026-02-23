<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ isset($medicamento) ? 'Editar Medicamento' : 'Novo Medicamento' }}
        </h2>
    </x-slot>

    <div class="p-6 bg-white rounded-lg shadow-xs">
        <form
            action="{{ isset($medicamento) ? route('medicamentos.update', $medicamento->id_medicamento) : route('medicamentos.store') }}"
            method="POST">
            @csrf
            @if (isset($medicamento))
                @method('PUT')
            @endif

            <div class="mb-4">
                <label for="fabricante" class="block text-sm font-medium text-gray-700">Fabricante</label>
                <input type="text" name="fabricante" id="fabricante"
                    value="{{ old('fabricante', $medicamento->fabricante ?? '') }}"
                    class="block w-full mt-1 text-sm border-gray-300 rounded-md shadow-sm focus:border-blue-400 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                    required>
                @error('fabricante')
                    <span class="text-xs text-red-600">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-4">
                <label for="principio_ativo" class="block text-sm font-medium text-gray-700">Princípio Ativo</label>
                <input type="text" name="principio_ativo" id="principio_ativo"
                    value="{{ old('principio_ativo', $medicamento->principio_ativo ?? '') }}"
                    class="block w-full mt-1 text-sm border-gray-300 rounded-md shadow-sm focus:border-blue-400 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                    required>
                @error('principio_ativo')
                    <span class="text-xs text-red-600">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-4">
                <label for="dosagem" class="block text-sm font-medium text-gray-700">Dosagem</label>
                <input type="text" name="dosagem" id="dosagem"
                    value="{{ old('dosagem', $medicamento->dosagem ?? '') }}"
                    class="block w-full mt-1 text-sm border-gray-300 rounded-md shadow-sm focus:border-blue-400 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                    required>
                @error('dosagem')
                    <span class="text-xs text-red-600">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex justify-end mt-6">
                <a href="{{ route('medicamentos.index') }}"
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
