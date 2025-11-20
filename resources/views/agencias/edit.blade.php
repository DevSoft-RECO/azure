@extends('layouts.layout')

@section('content')
<div class="max-w-4xl mx-auto px-6 py-10">
    <!-- Encabezado con breadcrumb -->
    <div class="bg-blue-900 dark:bg-[#0f172a] text-white rounded-2xl shadow-md p-6 mb-10">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-3xl font-bold text-verde-cope mb-2">Editar Agencia</h2>
                <nav class="text-sm text-gray-200">
                    <span class="hover:text-green-300 transition">Inicio</span> /
                    <span class="text-green-300 font-semibold">Agencias</span> /
                    <span class="text-gray-200 font-medium">Editar</span>
                </nav>
            </div>
            <a href="{{ route('agencias.index') }}" 
               class="mt-4 sm:mt-0 inline-flex items-center gap-1.5 bg-verde-cope hover:bg-gray-400 text-white px-4 py-2.5 rounded-lg shadow-md transition">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Volver
            </a>
        </div>
    </div>

    <!-- Caja del formulario -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700 p-8">
        <form action="{{ route('agencias.update', $agencia) }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @csrf
            @method('PUT')

            <!-- Número de Agencia -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Número de Agencia</label>
                <input type="text" name="numero_agencia" value="{{ old('numero_agencia', $agencia->numero_agencia) }}" 
                       class="w-full mt-1 p-3 border border-gray-300 dark:border-gray-600 rounded-lg 
                       bg-gray-50 dark:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-green-700 
                       focus:border-transparent" required>
            </div>

            <!-- Nombre -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nombre</label>
                <input type="text" name="nombre" value="{{ old('nombre', $agencia->nombre) }}" 
                       class="w-full mt-1 p-3 border border-gray-300 dark:border-gray-600 rounded-lg 
                       bg-gray-50 dark:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-green-700 
                       focus:border-transparent" required>
            </div>

            <!-- Ubicación -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Ubicación</label>
                <input type="text" name="ubicacion" value="{{ old('ubicacion', $agencia->ubicacion) }}" 
                       class="w-full mt-1 p-3 border border-gray-300 dark:border-gray-600 rounded-lg 
                       bg-gray-50 dark:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-green-700 
                       focus:border-transparent" required>
            </div>

            <!-- Botón -->
            <div class="md:col-span-2">
                <button type="submit" 
                        class="w-full inline-flex justify-center items-center gap-2 bg-verde-cope hover:bg-green-700 
                        text-white font-semibold py-3 rounded-lg shadow-md transition-all duration-200">
                    <i data-lucide="save" class="w-5 h-5"></i> Actualizar Agencia
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        lucide.createIcons();
    });
</script>
@endsection
