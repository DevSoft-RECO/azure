@extends('layouts.layout')

@section('content')
<div class="w-full px-12 py-6">
    <!-- ✅ Encabezado con breadcrumb -->
    <div class="bg-blue-900 dark:bg-[#0f172a] text-white rounded-2xl shadow-md p-3 mb-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-3xl font-bold text-verde-cope mb-2">Editar Registro Lista MP</h2>
                <nav class="text-sm text-gray-200">
                    <span class="hover:text-green-300 transition">Inicio</span> /
                    <span class="text-green-300 font-semibold">Lista MP</span> /
                    <span class="text-gray-200 font-medium">Editar</span>
                </nav>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center gap-2 mt-4 sm:mt-0">
                <a href="{{ route('panel_principal') }}" 
                class="inline-flex items-center gap-1.5 bg-verde-cope hover:bg-green-700 text-white px-4 py-2.5 rounded-lg shadow-md transition-transform duration-200 hover:-translate-y-0.5">
                    <i data-lucide="plus" class="w-4 h-4"></i> Panel Principal
                </a>

                <a href="{{ route('listamp.index') }}" 
                class="inline-flex items-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-lg shadow-md transition-transform duration-200 hover:-translate-y-0.5">
                    <i data-lucide="list" class="w-4 h-4"></i> Ver Listado
                </a>
            </div>
        </div>
    </div>

    <!-- ✅ Mensajes -->
    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg shadow-md">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- ✅ Formulario por Steps -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700 p-8 max-w-5xl mx-auto">
        <!-- Steps Navigation -->
        <div class="flex justify-center mb-8">
            <div class="flex items-center space-x-4">
                <div class="flex flex-col items-center">
                    <div class="w-10 h-10 rounded-full bg-verde-cope text-white flex items-center justify-center font-bold step-indicator active" data-step="1">1</div>
                    <span class="text-sm mt-1 font-medium">Datos Personales</span>
                </div>
                <div class="h-1 w-16 bg-gray-300"></div>
                <div class="flex flex-col items-center">
                    <div class="w-10 h-10 rounded-full bg-gray-300 text-gray-600 flex items-center justify-center font-bold step-indicator" data-step="2">2</div>
                    <span class="text-sm mt-1 font-medium">Datos Administrativos</span>
                </div>
            </div>
        </div>

        <form action="{{ route('listamp.update', $item->iddatos) }}" method="POST" id="multiStepForm">
            @csrf
            @method('PUT')

            <!-- Step 1: Datos Personales -->
            <div class="step-content active" id="step-1">
                <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-200 mb-6 pb-2 border-b border-gray-200 dark:border-gray-700">Datos Personales</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nombre -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nombre*</label>
                        <input type="text" name="nombre" value="{{ old('nombre', $item->nombre) }}" required
                            placeholder="Obligatorio"
                            class="w-full mt-1 p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-900 
                                    focus:outline-none focus:ring-2 focus:ring-green-700 focus:border-transparent">
                    </div>

                    <!-- Tipo Identificación -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tipo Identificación*</label>
                        <select name="tipo_identificacion"
                                class="w-full mt-1 p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-900 
                                    focus:outline-none focus:ring-2 focus:ring-green-700 focus:border-transparent"
                                required>
                            <option value="" disabled {{ old('tipo_identificacion', $item->tipo_identificacion) ? '' : 'selected' }}>Seleccione tipo de identificación</option>
                            <option value="CUI" {{ old('tipo_identificacion', $item->tipo_identificacion) == 'CUI' ? 'selected' : '' }}>CUI</option>
                            <option value="NIT" {{ old('tipo_identificacion', $item->tipo_identificacion) == 'NIT' ? 'selected' : '' }}>NIT</option>
                            <option value="PASAPORTE" {{ old('tipo_identificacion', $item->tipo_identificacion) == 'PASAPORTE' ? 'selected' : '' }}>PASAPORTE</option>
                        </select>
                    </div>

                    <!-- CUI -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">CUI</label>
                        <input type="text" name="cui" value="{{ old('cui', $item->cui) }}" 
                               placeholder="Opcional"
                               class="w-full mt-1 p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-900 
                                      focus:outline-none focus:ring-2 focus:ring-green-700 focus:border-transparent">
                    </div>

                    <!-- Pasaporte -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Pasaporte</label>
                        <input type="text" name="pasaporte" value="{{ old('pasaporte', $item->pasaporte) }}" 
                               placeholder="Opcional"
                               class="w-full mt-1 p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-900 
                                      focus:outline-none focus:ring-2 focus:ring-green-700 focus:border-transparent">
                    </div>

                    <!-- NIT -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">NIT</label>
                        <input type="text" name="nit" value="{{ old('nit', $item->nit) }}" 
                               placeholder="Opcional"
                               class="w-full mt-1 p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-900 
                                      focus:outline-none focus:ring-2 focus:ring-green-700 focus:border-transparent">
                    </div>

                    <!-- Registro -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Registro</label>
                        <input type="text" name="registro" value="{{ old('registro', $item->registro) }}" 
                               placeholder="Opcional"
                               class="w-full mt-1 p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-900 
                                      focus:outline-none focus:ring-2 focus:ring-green-700 focus:border-transparent">
                    </div>

                    <!-- Lugar Origen -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Lugar de Origen</label>
                        <input type="text" name="lugar_origen" value="{{ old('lugar_origen', $item->lugar_origen) }}" 
                               placeholder="Opcional"
                               class="w-full mt-1 p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-900 
                                      focus:outline-none focus:ring-2 focus:ring-green-700 focus:border-transparent">
                    </div>
                </div>

                <!-- Botones Step 1 -->
                <div class="flex justify-end mt-8 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <button type="button" id="next-step-1" 
                            class="inline-flex items-center gap-2 bg-verde-cope hover:bg-green-700 text-white font-semibold px-6 py-3 rounded-lg shadow-md transition-all duration-200">
                        Siguiente <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>

            <!-- Step 2: Datos Administrativos -->
            <div class="step-content hidden" id="step-2">
                <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-200 mb-6 pb-2 border-b border-gray-200 dark:border-gray-700">Datos Administrativos</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Fecha Respuesta -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Fecha Respuesta*</label>
                        <input type="date" name="fecha_respuesta" value="{{ old('fecha_respuesta', $item->fecha_respuesta) }}" required
                               placeholder="Obligatorio"
                               class="w-full mt-1 p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-900 
                                      focus:outline-none focus:ring-2 focus:ring-green-700 focus:border-transparent">
                    </div>

                    <!-- Fecha Oficio -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Fecha Oficio</label>
                        <input type="date" name="fecha_of" value="{{ old('fecha_of', $item->fecha_of) }}" 
                               placeholder="Opcional"
                               class="w-full mt-1 p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-900 
                                      focus:outline-none focus:ring-2 focus:ring-green-700 focus:border-transparent">
                    </div>

                    <!-- Fiscalia (Nuevo campo) -->
                    {{-- <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Fiscalía</label>
                        <input type="text" name="fiscalia" value="{{ old('fiscalia', $item->fiscalia) }}"
                               placeholder="Ej. Juzgado de Paz"
                               class="w-full mt-1 p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-900 
                                      focus:outline-none focus:ring-2 focus:ring-green-700 focus:border-transparent">
                    </div> --}}

                    <!-- Fiscalía -->

                    <div>
                        <label for="fiscalia" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Fiscalía
                        </label>

                        @php
                            // Verificar si el valor actual está en la lista de tipos de identidad
                            $valorActual = $item->fiscalia;
                            $coincide = $tiposIdentidad->contains($valorActual);
                        @endphp

                        {{-- Si el valor actual no coincide, mostrar ambos: el valor actual y el select --}}
                        @if (!$coincide && !empty($valorActual))
                            <div class="mb-2">
                                <span class="text-sm text-gray-500 dark:text-gray-400">
                                    Valor actual en base de datos:
                                </span>
                                <div class="mt-1 p-2 border border-gray-300 dark:border-gray-600 rounded-lg 
                                            bg-gray-100 dark:bg-gray-800 text-gray-800 dark:text-gray-100">
                                    {{ $valorActual }}
                                </div>
                            </div>
                        @endif

                        <select name="fiscalia" id="fiscalia"
                            class="w-full mt-1 p-3 border border-gray-300 dark:border-gray-600 rounded-lg 
                                bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100
                                focus:outline-none focus:ring-2 focus:ring-green-700 focus:border-transparent">
                            <option value="">Seleccione una opción</option>
                            @foreach ($tiposIdentidad as $tipo)
                                <option value="{{ $tipo }}"
                                    {{ old('fiscalia', $item->fiscalia) == $tipo ? 'selected' : '' }}>
                                    {{ $tipo }}
                                </option>
                            @endforeach
                        </select>
                    </div>



                    <!-- Oficio -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Oficio</label>
                        <input type="text" name="oficio" value="{{ old('oficio', $item->oficio) }}" 
                               placeholder="Opcional"
                               class="w-full mt-1 p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-900 
                                      focus:outline-none focus:ring-2 focus:ring-green-700 focus:border-transparent">
                    </div>

                    <!-- Tipo Persona -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tipo de Persona*</label>
                        <select name="tipo_p"
                                class="w-full mt-1 p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-900 
                                    focus:outline-none focus:ring-2 focus:ring-green-700 focus:border-transparent"
                                required>
                            <option value="" disabled {{ old('tipo_p', $item->tipo_p) ? '' : 'selected' }}>Seleccione tipo de persona</option>
                            <option value="JURIDICO" {{ old('tipo_p', $item->tipo_p) == 'JURIDICO' ? 'selected' : '' }}>JURÍDICO</option>
                            <option value="INDIVIDUAL" {{ old('tipo_p', $item->tipo_p) == 'INDIVIDUAL' ? 'selected' : '' }}>INDIVIDUAL</option>
                        </select>
                    </div>

                    <!-- Fecha Cooperativa (Nuevo campo) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Fecha de Ingreso a la Cooperativa</label>
                        <input type="date" name="fecha_cooperativa" value="{{ old('fecha_cooperativa', $item->fecha_cooperativa) }}"
                               class="w-full mt-1 p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-900 
                                      focus:outline-none focus:ring-2 focus:ring-green-700 focus:border-transparent">
                    </div>

                    <!-- Fecha Cumplimiento (Nuevo campo) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Fecha de Ingreso a Cumplimiento</label>
                        <input type="date" name="fecha_cumplimiento" value="{{ old('fecha_cumplimiento', $item->fecha_cumplimiento) }}"
                               class="w-full mt-1 p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-900 
                                      focus:outline-none focus:ring-2 focus:ring-green-700 focus:border-transparent">
                    </div>
                </div>

                <!-- Botones Step 2 -->
                <div class="flex justify-between mt-8 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <button type="button" id="prev-step-2" 
                            class="inline-flex items-center gap-2 bg-gray-500 hover:bg-gray-600 text-white font-semibold px-6 py-3 rounded-lg shadow-md transition-all duration-200">
                        Anterior
                    </button>

                        <a href="{{ route('listamp.index') }}" 
                           class="inline-flex items-center gap-2 bg-red-500 hover:bg-red-600 text-white font-semibold px-6 py-3 rounded-lg shadow-md transition-all duration-200">
                            Cancelar
                        </a>
                    
                    <!-- ✅ Botón Actualizar -->
                    <button type="submit" 
                            class="inline-flex items-center gap-2 bg-verde-cope hover:bg-green-700 text-white font-semibold px-6 py-3 rounded-lg shadow-md transition-all duration-200">
                        Actualizar Registro
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- JavaScript para manejar los steps -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const nextButton1 = document.getElementById('next-step-1');
    const prevButton2 = document.getElementById('prev-step-2');
    const stepIndicators = document.querySelectorAll('.step-indicator');
    const stepContents = document.querySelectorAll('.step-content');
    
    // Función para cambiar de step
    function goToStep(stepNumber) {
        // Ocultar todos los steps
        stepContents.forEach(content => {
            content.classList.remove('active');
            content.classList.add('hidden');
        });
        
        // Mostrar el step actual
        const currentStep = document.getElementById(`step-${stepNumber}`);
        currentStep.classList.remove('hidden');
        currentStep.classList.add('active');
        
        // Actualizar indicadores
        stepIndicators.forEach((indicator, index) => {
            if (index < stepNumber) {
                indicator.classList.remove('bg-gray-300', 'text-gray-600');
                indicator.classList.add('bg-verde-cope', 'text-white');
            } else if (index === stepNumber - 1) {
                indicator.classList.remove('bg-gray-300', 'text-gray-600');
                indicator.classList.add('bg-verde-cope', 'text-white');
            } else {
                indicator.classList.remove('bg-verde-cope', 'text-white');
                indicator.classList.add('bg-gray-300', 'text-gray-600');
            }
        });
    }
    
    // Event listeners para los botones
    nextButton1.addEventListener('click', function() {
        goToStep(2);
    });
    
    prevButton2.addEventListener('click', function() {
        goToStep(1);
    });
    
    // Inicializar en el primer step
    goToStep(1);
});
</script>

<style>
.step-content {
    transition: opacity 0.3s ease;
}
.step-content.hidden {
    display: none;
}
.step-content.active {
    display: block;
}
</style>

@endsection