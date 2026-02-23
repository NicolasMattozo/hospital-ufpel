<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ __('Pacientes') }}
            </h2>
            <div class="flex space-x-2">
                <form action="{{ route('pacientes.index') }}" method="GET" class="flex">
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Buscar por Nome ou CPF..."
                        class="px-4 py-2 border-gray-300 rounded-l-md focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    <button type="submit"
                        class="px-4 py-2 text-white bg-gray-600 border border-transparent rounded-r-md hover:bg-gray-700">Buscar</button>
                    @if (request('search'))
                        <a href="{{ route('pacientes.index') }}"
                            class="px-3 py-2 ml-2 text-gray-600 bg-gray-200 rounded hover:bg-gray-300">Limpar</a>
                    @endif
                </form>
                <a href="{{ route('pacientes.create') }}"
                    class="px-4 py-2 ml-4 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-blue-600 border border-transparent rounded-lg active:bg-blue-600 hover:bg-blue-700 focus:outline-none focus:shadow-outline-blue">
                    Novo Paciente
                </a>
            </div>
        </div>
    </x-slot>

    <div class="p-4 bg-white rounded-lg shadow-xs overflow-hidden">
        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-no-wrap">
                <thead>
                    <tr
                        class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b bg-gray-50">
                        <th class="px-4 py-3">CPF</th>
                        <th class="px-4 py-3">Nome do Paciente</th>
                        <th class="px-4 py-3">Nascimento</th>
                        <th class="px-4 py-3">Tipo Sanguíneo</th>
                        <th class="px-4 py-3 text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y">
                    @forelse($pacientes as $paciente)
                        <tr class="text-gray-700 hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-3 text-sm font-semibold">{{ $paciente->cpf }}</td>
                            <td class="px-4 py-3 text-sm font-medium text-blue-600 hover:underline">
                                <a
                                    href="{{ route('pacientes.show', $paciente->cpf) }}">{{ $paciente->pessoa->nome ?? 'N/D' }}</a>
                            </td>
                            <td class="px-4 py-3 text-sm">
                                {{ \Carbon\Carbon::parse($paciente->pessoa->data_nascimento ?? '')->format('d/m/Y') }}
                            </td>
                            <td class="px-4 py-3 text-sm text-red-600 font-bold">{{ $paciente->tipo_sanguineo }}</td>
                            <td class="px-4 py-3 text-sm flex justify-end space-x-2">
                                <a href="{{ route('pacientes.show', $paciente->cpf) }}"
                                    class="text-indigo-500 hover:text-indigo-700">Prontuário</a>
                                <span class="text-gray-300">|</span>
                                <a href="{{ route('pacientes.edit', $paciente->cpf) }}"
                                    class="text-blue-500 hover:text-blue-700">Editar</a>
                                <form action="{{ route('pacientes.destroy', $paciente->cpf) }}" method="POST"
                                    onsubmit="return confirm('Tem certeza que deseja remover este paciente? Isso apagará toda a sua base de dados atrelada!');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-3 text-sm text-center text-gray-500">Nenhum paciente
                                encontrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="py-3 px-4 flex justify-between">
            {{ $pacientes->links() }}
        </div>
    </div>
</x-app-layout>
