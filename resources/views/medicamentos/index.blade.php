<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ __('Medicamentos') }}
            </h2>
            <a href="{{ route('medicamentos.create') }}"
                class="px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-blue-600 border border-transparent rounded-lg active:bg-blue-600 hover:bg-blue-700 focus:outline-none focus:shadow-outline-blue">
                Novo Medicamento
            </a>
        </div>
    </x-slot>

    <div class="p-4 bg-white rounded-lg shadow-xs overflow-hidden">
        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-no-wrap">
                <thead>
                    <tr
                        class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b bg-gray-50">
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Princípio Ativo</th>
                        <th class="px-4 py-3">Fabricante</th>
                        <th class="px-4 py-3">Dosagem</th>
                        <th class="px-4 py-3 text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y">
                    @forelse($medicamentos as $medicamento)
                        <tr class="text-gray-700 hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-3 text-sm">{{ $medicamento->id_medicamento }}</td>
                            <td class="px-4 py-3 text-sm font-medium">{{ $medicamento->principio_ativo }}</td>
                            <td class="px-4 py-3 text-sm text-gray-500">{{ $medicamento->fabricante }}</td>
                            <td class="px-4 py-3 text-sm text-gray-500">{{ $medicamento->dosagem }}</td>
                            <td class="px-4 py-3 text-sm flex justify-end space-x-2">
                                <a href="{{ route('medicamentos.edit', $medicamento->id_medicamento) }}"
                                    class="text-blue-500 hover:text-blue-700">Editar</a>
                                <form action="{{ route('medicamentos.destroy', $medicamento->id_medicamento) }}"
                                    method="POST"
                                    onsubmit="return confirm('Tem certeza que deseja remover este medicamento?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-3 text-sm text-center text-gray-500">Nenhum medicamento
                                cadastrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="py-3 px-4 flex justify-between">
            {{ $medicamentos->links() }}
        </div>
    </div>
</x-app-layout>
