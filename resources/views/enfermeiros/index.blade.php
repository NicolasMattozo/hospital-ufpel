<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ __('Enfermeiros') }}
            </h2>
            <div class="flex space-x-2">
                <form action="{{ route('enfermeiros.index') }}" method="GET" class="flex">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Nome ou CPF..."
                        class="px-4 py-2 border-gray-300 rounded-l-md sm:text-sm">
                    <button type="submit" class="px-4 py-2 text-white bg-gray-600 rounded-r-md">Buscar</button>
                </form>
                <a href="{{ route('enfermeiros.create') }}"
                    class="px-4 py-2 ml-4 text-sm text-white bg-blue-600 rounded-lg hover:bg-blue-700">Novo
                    Enfermeiro</a>
            </div>
        </div>
    </x-slot>

    <div class="p-4 bg-white rounded-lg shadow-xs overflow-hidden">
        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-no-wrap">
                <thead>
                    <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase bg-gray-50">
                        <th class="px-4 py-3">COREN / Nome</th>
                        <th class="px-4 py-3">Enfermaria / Dept.</th>
                        <th class="px-4 py-3 text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($enfermeiros as $enfermeiro)
                        <tr>
                            <td class="px-4 py-3 text-sm">
                                <strong>{{ $enfermeiro->coren }}</strong><br>
                                {{ $enfermeiro->pessoa->nome ?? 'N/D' }}
                            </td>
                            <td class="px-4 py-3 text-sm flex flex-col items-start justify-center">
                                <span class="bg-indigo-100 text-indigo-800 text-xs px-2 py-1 rounded">Enfermaria ID:
                                    {{ $enfermeiro->id_enfermaria }}</span>
                                <span class="text-xs text-gray-500 mt-1">Dept:
                                    {{ $enfermeiro->enfermaria->departamento->nome ?? 'N/D' }}</span>
                            </td>
                            <td class="px-4 py-3 text-sm text-right align-middle">
                                <a href="{{ route('enfermeiros.edit', $enfermeiro->cpf) }}"
                                    class="text-blue-500 hover:text-blue-700 mr-2">Editar</a>
                                <form action="{{ route('enfermeiros.destroy', $enfermeiro->cpf) }}"
                                    method="POST" class="inline"
                                    onsubmit="return confirm('Excluir este enfermeiro permanentemente?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-4 py-3 text-center">Nenhum enfermeiro cadastrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3">{{ $enfermeiros->links() }}</div>
    </div>
</x-app-layout>
