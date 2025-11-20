@extends('layouts.layout')

@section('content')
<div class="w-full px-12 py-6">

    <!-- ✅ Encabezado -->
    <div class="bg-blue-900 dark:bg-[#0f172a] text-white rounded-2xl shadow-md p-3 mb-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-3xl font-bold text-verde-cope mb-2">Nuevo Registro - Lista de Crédito</h2>
                <nav class="text-sm text-gray-200">
                    <span class="hover:text-green-300 transition">Inicio</span> /
                    <span class="text-green-300 font-semibold">Lista de Crédito</span> /
                    <span class="text-gray-200 font-medium">Crear</span>
                </nav>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center gap-2">
                <a href="{{ route('panel_principal') }}" 
                class="inline-flex items-center gap-1.5 bg-verde-cope hover:bg-green-700 text-white px-4 py-2.5 rounded-lg shadow-md transition-transform duration-200 hover:-translate-y-0.5">
                    <i data-lucide="plus" class="w-4 h-4"></i> Panel Principal
                </a>
                <a href="{{ route('listaCredito.index') }}" 
                class="inline-flex items-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-lg shadow-md transition-transform duration-200 hover:-translate-y-0.5">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i> Ver Lista
                </a>

            </div>
        </div>
    </div>

    <!-- ✅ Mensajes -->
    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg shadow-md">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg shadow-md">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- ✅ Formulario -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700 p-8 max-w-4xl mx-auto">
        <form action="{{ route('listaCredito.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @csrf
            <!-- DPI -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">ID Usuario*</label>
                <input type="text" name="id_usuario" value="{{ old('id_usuario') }}"
                       class="w-full mt-1 p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-900 
                              focus:outline-none focus:ring-2 focus:ring-green-700 focus:border-transparent">
            </div>
            <!-- DPI -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">DPI*</label>
                <input type="text" name="dpi" value="{{ old('dpi') }}"
                       class="w-full mt-1 p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-900 
                              focus:outline-none focus:ring-2 focus:ring-green-700 focus:border-transparent">
            </div>

            <!-- Nombre -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nombre*</label>
                <input type="text" name="nombre" value="{{ old('nombre') }}" required
                       class="w-full mt-1 p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-900 
                              focus:outline-none focus:ring-2 focus:ring-green-700 focus:border-transparent">
            </div>

            {{-- <!-- Motivo -->
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Motivo</label>
                <input type="text" name="motivo" value="{{ old('motivo') }}"
                       class="w-full mt-1 p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-900 
                              focus:outline-none focus:ring-2 focus:ring-green-700 focus:border-transparent">
            </div> --}}
            <!-- Motivo -->
            <div class="col-span-1">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Motivo*</label>
                <select name="motivo"
                        class="w-full mt-1 p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-900
                            focus:outline-none focus:ring-2 focus:ring-green-700 focus:border-transparent"
                        required>
                    <option value="" disabled {{ old('motivo') ? '' : 'selected' }}>Seleccione un motivo</option>
                    <option value="DEPURADO" {{ old('motivo') == 'DEPURADO' ? 'selected' : '' }}>DEPURADO</option>
                    <option value="MOROSO" {{ old('motivo') == 'MOROSO' ? 'selected' : '' }}>MOROSO</option>
                    <option value="MALA REFERENCIA PERSONAL" {{ old('motivo') == 'MALA REFERENCIA PERSONAL' ? 'selected' : '' }}>MALA REFERENCIA PERSONAL</option>
                    <option value="MALA REFERENCIA FAMILIAR" {{ old('motivo') == 'MALA REFERENCIA FAMILIAR' ? 'selected' : '' }}>MALA REFERENCIA FAMILIAR</option>
                    <option value="MALA REFERENCIA CRÉDITICIA" {{ old('motivo') == 'MALA REFERENCIA CRÉDITICIA' ? 'selected' : '' }}>MALA REFERENCIA CRÉDITICIA</option>
                    <option value="SOBRE ENDEUDAMIENTO" {{ old('motivo') == 'SOBRE ENDEUDAMIENTO' ? 'selected' : '' }}>SOBRE ENDEUDAMIENTO</option>
                    <option value="PRESTA NOMBRE" {{ old('motivo') == 'PRESTA NOMBRE' ? 'selected' : '' }}>PRESTA NOMBRE</option>
                    <option value="FRAUDE CON GARANTIAS" {{ old('motivo') == 'FRAUDE CON GARANTIAS' ? 'selected' : '' }}>FRAUDE CON GARANTIAS</option>
                    <option value="FALSIFICACION DE DOCUMENTOS" {{ old('motivo') == 'FALSIFICACION DE DOCUMENTOS' ? 'selected' : '' }}>FALSIFICACION DE DOCUMENTOS</option>
                    <option value="FIADOR DE UN CREDITO DEMANDADO" {{ old('motivo') == 'FIADOR DE UN CREDITO DEMANDADO' ? 'selected' : '' }}>FIADOR DE UN CREDITO DEMANDADO</option>
                    <option value="RESIDE EN UNA ZONA ROJA" {{ old('motivo') == 'RESIDE EN UNA ZONA ROJA' ? 'selected' : '' }}>RESIDE EN UNA ZONA ROJA</option>
                </select>
            </div>


            <!-- Descripción -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Descripción*</label>
                <textarea name="descripcion" rows="4"
                          class="w-full mt-1 p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-900 
                                 focus:outline-none focus:ring-2 focus:ring-green-700 focus:border-transparent">{{ old('descripcion') }}</textarea>
            </div>

            <!-- Botón -->
            <div class="md:col-span-2">
                <button type="submit"
                        class="w-full inline-flex justify-center items-center gap-2 bg-verde-cope hover:bg-green-700 text-white font-semibold py-3 rounded-lg shadow-md transition-all duration-200">
                    <i data-lucide="save" class="w-5 h-5"></i> Guardar Registro
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", () => lucide.createIcons());
</script>
@endsection
