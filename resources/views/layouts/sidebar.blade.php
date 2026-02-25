<aside
    class="flex flex-col w-64 h-screen px-4 py-8 overflow-y-auto bg-blue-900 border-r rtl:border-r-0 rtl:border-l dark:bg-gray-900 dark:border-gray-700">
    <a href="{{ route('dashboard') }}" class="flex items-center space-x-2 text-white outline-none">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
        </svg>
        <span class="text-xl font-bold">Hospital UFPel</span>
    </a>

    <div class="flex flex-col justify-between flex-1 mt-6">
        <nav class="space-y-2">

            <a href="{{ route('dashboard') }}"
                class="flex items-center px-4 py-2 text-gray-200 bg-blue-800 rounded-lg hover:bg-blue-700 hover:text-white transition-colors duration-200">
                <span class="mx-2 font-medium">Dashboard</span>
            </a>

            <div class="pt-4 pb-2">
                <p class="px-4 text-xs font-semibold text-blue-300 uppercase">Clínica</p>
            </div>

            <a href="{{ route('pacientes.index') }}"
                class="flex items-center px-4 py-2 text-gray-200 transition-colors rounded-lg hover:text-white hover:bg-blue-700">
                <span class="mx-2 font-medium">Pacientes</span>
            </a>

            <a href="{{ route('triagens.index') }}"
                class="flex items-center px-4 py-2 text-gray-200 transition-colors rounded-lg hover:text-white hover:bg-blue-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                <span class="mx-2 font-medium">Triagem</span>
                <span class="ml-auto text-xs bg-orange-500 text-white px-1.5 py-0.5 rounded-full">Enf.</span>
            </a>

            <a href="{{ route('consultas.index') }}"
                class="flex items-center px-4 py-2 text-gray-200 transition-colors rounded-lg hover:text-white hover:bg-blue-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span class="mx-2 font-medium">Consultas</span>
                <span class="ml-auto text-xs bg-blue-400 text-white px-1.5 py-0.5 rounded-full">Med.</span>
            </a>

            <a href="{{ route('exames.index') }}"
                class="flex items-center px-4 py-2 text-gray-200 transition-colors rounded-lg hover:text-white hover:bg-blue-700">
                <span class="mx-2 font-medium">Exames</span>
            </a>

            <a href="{{ route('internacoes.index') }}"
                class="flex items-center px-4 py-2 text-gray-200 transition-colors rounded-lg hover:text-white hover:bg-blue-700">
                <span class="mx-2 font-medium">Internações</span>
            </a>

            <div class="pt-4 pb-2">
                <p class="px-4 text-xs font-semibold text-blue-300 uppercase">Administrativo</p>
            </div>

            <a href="{{ route('medicos.index') }}"
                class="flex items-center px-4 py-2 text-gray-200 transition-colors rounded-lg hover:text-white hover:bg-blue-700">
                <span class="mx-2 font-medium">Médicos</span>
            </a>

            <a href="{{ route('enfermeiros.index') }}"
                class="flex items-center px-4 py-2 text-gray-200 transition-colors rounded-lg hover:text-white hover:bg-blue-700">
                <span class="mx-2 font-medium">Enfermeiros</span>
            </a>

            <a href="{{ route('departamentos.index') }}"
                class="flex items-center px-4 py-2 text-gray-200 transition-colors rounded-lg hover:text-white hover:bg-blue-700">
                <span class="mx-2 font-medium">Departamentos</span>
            </a>

            <a href="{{ route('enfermarias.index') }}"
                class="flex items-center px-4 py-2 text-gray-200 transition-colors rounded-lg hover:text-white hover:bg-blue-700">
                <span class="mx-2 font-medium">Enfermarias</span>
            </a>

            <div class="pt-4 pb-2">
                <p class="px-4 text-xs font-semibold text-blue-300 uppercase">Catálogos</p>
            </div>

            <a href="{{ route('medicamentos.index') }}"
                class="flex items-center px-4 py-2 text-gray-200 transition-colors rounded-lg hover:text-white hover:bg-blue-700">
                <span class="mx-2 font-medium">Medicamentos</span>
            </a>

            <a href="{{ route('especialidades.index') }}"
                class="flex items-center px-4 py-2 text-gray-200 transition-colors rounded-lg hover:text-white hover:bg-blue-700">
                <span class="mx-2 font-medium">Especialidades</span>
            </a>

        </nav>
    </div>
</aside>
