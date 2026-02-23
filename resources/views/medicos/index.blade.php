<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ __('Médicos da Equipe') }}
            </h2>
            <div class="flex space-x-2">
                <form action="{{ route('medicos.index') }}" method="GET" class="flex">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Nome ou CPF..."
                        class="px-4 py-2 border-gray-300 rounded-l-md sm:text-sm">
                    <button type="submit" class="px-4 py-2 text-white bg-gray-600 rounded-r-md">Buscar</button>
                    @if (request('search'))
                        <a href="{{ route('medicos.index') }}" class="px-3 py-2 ml-2 bg-gray-200 rounded">Limpar</a>
                    @endif
                </form>
                <a href="{{ route('medicos.create') }}"
                    class="px-4 py-2 ml-4 text-sm text-white bg-blue-600 rounded-lg hover:bg-blue-700">Novo Médico</a>
            </div>
        </div>
    </x-slot>

    <div class="p-4 bg-white rounded-lg shadow-xs overflow-hidden">
        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-no-wrap">
                <thead>
                    <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase bg-gray-50">
                        <th class="px-4 py-3">CRM / Nome</th>
                        <th class="px-4 py-3">Departamento</th>
                        <th class="px-4 py-3">Especialidades</th>
                        <th class="px-4 py-3 text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($medicos as $medico)
                        <tr>
                            <td class="px-4 py-3 text-sm">
                                <strong>{{ $medico->crm }}</strong><br>
                                {{ $medico->pessoa->nome ?? 'N/D' }}
                            </td>
                            <td class="px-4 py-3 text-sm">{{ $medico->departamento->nome ?? 'N/D' }}</td>
                            <td class="px-4 py-3 text-xs">
                                @forelse($medico->especialidades as $esp)
                                    <span
                                        class="inline-block px-2 py-1 bg-blue-100 text-blue-800 rounded">{{ $esp->nome }}</span>
                                @empty
                                    <span class="text-gray-400">Geral</span>
                                @endforelse
                            </td>
                            <td class="px-4 py-3 text-sm flex justify-end space-x-2">
                                <a href="{{ route('medicos.edit', $medico->cpf) }}"
                                    class="text-blue-500 hover:text-blue-700">Editar</a>
                                <form action="{{ route('medicos.destroy', $medico->cpf) }}" method="POST"
                                    onsubmit="return confirm('Excluir este médico permanentemente?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-3 text-center">Nenhum médico cadastrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3">{{ $medicos->links() }}</div>
    </div>
</x-app-layout>
