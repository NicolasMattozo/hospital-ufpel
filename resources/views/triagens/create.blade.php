<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ isset($triagem) ? 'Editar Triagem' : 'Realizar Triagem (Manchester)' }}
        </h2>
    </x-slot>

    <div class="p-6 bg-white rounded-lg shadow-xs">

        <!-- Alerta de Auto-Classificação -->
        @if (isset($urgenciaSugerida))
            <div class="mb-6 p-4 border-l-4 border-orange-500 bg-orange-50 rounded shadow-sm">
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-orange-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div>
                        <h4 class="font-bold text-orange-800">Sugestão do Sistema via PostgreSQL (Function:
                            `fn_classificar_urgencia`)</h4>
                        <p class="text-orange-700 mt-1">
                            A classificação sugerida pelo protocolo Manchester é
                            <strong>{{ $urgenciaSugerida }}</strong>.
                            Você pode adotar esta classificação ou definir manualmente abaixo conforme avaliação humana.
                        </p>
                    </div>
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 p-4 border border-red-400 bg-red-100 text-red-700 rounded-lg shadow-sm">
                <ul class="list-disc pl-5 font-bold">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ isset($triagem) ? route('triagens.update', $triagem->id_consulta) : route('triagens.store') }}"
            method="POST">
            @csrf
            @if (isset($triagem))
                @method('PUT')
            @endif

            <!-- Campo Oculto (Consulta_ID) -->
            <input type="hidden" name="id_consulta"
                value="{{ isset($triagem) ? $triagem->id_consulta : request('consulta_id') }}">

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Classificação de Urgência</label>
                    <select name="urgencia" id="Urgencia"
                        class="block w-full mt-1 border-gray-300 rounded-md shadow-sm font-semibold" required>
                        @php
                            $colors = [
                                'Vermelho' => 'Emergência (0 min)',
                                'Laranja' => 'Muito Urgente (10 min)',
                                'Amarelo' => 'Urgente (60 min)',
                                'Verde' => 'Pouco Urgente (120 min)',
                                'Azul' => 'Não Urgente (240 min)',
                            ];
                        @endphp
                        @foreach ($colors as $cor => $desc)
                            <option value="{{ $cor }}"
                                class="font-bold border-l-4 
                                    {{ $cor == 'Vermelho' ? 'border-red-600 text-red-600' : '' }}
                                    {{ $cor == 'Laranja' ? 'border-orange-500 text-orange-600' : '' }}
                                    {{ $cor == 'Amarelo' ? 'border-yellow-400 text-yellow-600' : '' }}
                                    {{ $cor == 'Verde' ? 'border-green-500 text-green-600' : '' }}
                                    {{ $cor == 'Azul' ? 'border-blue-500 text-blue-600' : '' }}
                                "
                                {{ old('urgencia', $triagem->urgencia ?? ($urgenciaSugerida ?? '')) == $cor ? 'selected' : '' }}>
                                {{ $cor }} - {{ $desc }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Frequência Cardíaca (bpm)</label>
                    <input type="number" name="frequencia_cardiaca"
                        class="w-full mt-1 border-gray-300 rounded focus:border-blue-500"
                        value="{{ old('frequencia_cardiaca', $triagem->frequencia_cardiaca ?? '') }}">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Pressão Arterial (ex: 120/80)</label>
                    <input type="text" name="pressao_arterial"
                        class="w-full mt-1 border-gray-300 rounded focus:border-blue-500"
                        value="{{ old('pressao_arterial', $triagem->pressao_arterial ?? '') }}">
                </div>
            </div>

            <div class="flex justify-end mt-6">
                <a href="{{ route('consultas.index') }}"
                    class="px-4 py-2 mr-4 text-gray-700 border rounded hover:bg-gray-50">Cancelar</a>
                <button type="submit" class="px-4 py-2 text-white bg-blue-600 rounded-lg hover:bg-blue-700">Concluir
                    Triagem</button>
            </div>
        </form>
    </div>
</x-app-layout>
