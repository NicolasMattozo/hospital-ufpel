<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ isset($enfermaria) ? 'Editar Enfermaria' : 'Nova Enfermaria' }}
        </h2>
    </x-slot>

    <div class="p-6 bg-white rounded-lg shadow-xs">
        <form
            action="{{ isset($enfermaria) ? route('enfermarias.update', $enfermaria->id_enfermaria) : route('enfermarias.store') }}"
            method="POST">
            @csrf
            @if (isset($enfermaria))
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 gap-6 mt-4 sm:grid-cols-2">

                <div>
                    <label for="id_departamento" class="block text-sm font-medium text-gray-700">Departamento</label>
                    <select name="id_departamento" id="id_departamento"
                        class="block w-full mt-1 text-sm border-gray-300 rounded-md shadow-sm focus:border-blue-400 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                        required>
                        <option value="">Selecione um Departamento</option>
                        @foreach ($departamentos as $dept)
                            <option value="{{ $dept->id_departamento }}"
                                {{ old('id_departamento', $enfermaria->id_departamento ?? '') == $dept->id_departamento ? 'selected' : '' }}>
                                {{ $dept->nome }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_departamento')
                        <span class="text-xs text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="Capacidade" class="block text-sm font-medium text-gray-700">Capacidade de Leitos</label>
                    <input type="number" name="capacidade" id="Capacidade"
                        value="{{ old('capacidade', $enfermaria->capacidade ?? '') }}"
                        class="block w-full mt-1 text-sm border-gray-300 rounded-md shadow-sm focus:border-blue-400 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                        required min="1">
                    @error('Capacidade')
                        <span class="text-xs text-red-600">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            <div class="flex justify-end mt-6">
                <a href="{{ route('enfermarias.index') }}"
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
