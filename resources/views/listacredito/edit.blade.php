@extends('layouts.layout')

@section('content')
<div class="max-w-3xl mx-auto px-6 py-10">
    <div class="bg-blue-900 dark:bg-[#0f172a] text-white rounded-2xl shadow-md p-6 mb-8">
        <h2 class="text-2xl font-bold mb-2">Editar Registro</h2>
        <p class="text-sm opacity-80">Modifica la información de la persona seleccionada.</p>
    </div>

    <form action="{{ route('listaCredito.update', $credito->id) }}" method="POST" class="space-y-6 bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-md">
        @csrf
        @method('PUT')

        <div>
            <label for="id_usuario" class="block text-gray-700 dark:text-gray-300 font-medium mb-1">ID Usuario*</label>
            <input type="text" id="id_usuario" name="id_usuario" value="{{ old('dpi', $credito->id_usuario) }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-verde-cope focus:ring focus:ring-verde-cope focus:ring-opacity-50">
        </div>

        <div>
            <label for="dpi" class="block text-gray-700 dark:text-gray-300 font-medium mb-1">DPI*</label>
            <input type="text" id="dpi" name="dpi" value="{{ old('dpi', $credito->dpi) }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-verde-cope focus:ring focus:ring-verde-cope focus:ring-opacity-50">
        </div>

        <div>
            <label for="nombre" class="block text-gray-700 dark:text-gray-300 font-medium mb-1">Nombre *</label>
            <input type="text" id="nombre" name="nombre" required value="{{ old('nombre', $credito->nombre) }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-verde-cope focus:ring focus:ring-verde-cope focus:ring-opacity-50">
        </div>

        <div>
            <label for="motivo" class="block text-gray-700 dark:text-gray-300 font-medium mb-1">Motivo*</label>
            <select id="motivo" name="motivo"
                    class="w-full border-gray-300 dark:border-gray-600 rounded-lg shadow-sm bg-gray-50 dark:bg-gray-900
                        focus:border-verde-cope focus:ring focus:ring-verde-cope focus:ring-opacity-50"
                    required>
                <option value="" disabled {{ old('motivo', $credito->motivo) ? '' : 'selected' }}>Seleccione un motivo</option>
                <option value="DEPURADO" {{ old('motivo', $credito->motivo) == 'DEPURADO' ? 'selected' : '' }}>DEPURADO</option>
                <option value="MOROSO" {{ old('motivo', $credito->motivo) == 'MOROSO' ? 'selected' : '' }}>MOROSO</option>
                <option value="MALA REFERENCIA PERSONAL" {{ old('motivo', $credito->motivo) == 'MALA REFERENCIA PERSONAL' ? 'selected' : '' }}>MALA REFERENCIA PERSONAL</option>
                <option value="MALA REFERENCIA FAMILIAR" {{ old('motivo', $credito->motivo) == 'MALA REFERENCIA FAMILIAR' ? 'selected' : '' }}>MALA REFERENCIA FAMILIAR</option>
                <option value="MALA REFERENCIA CRÉDITICIA" {{ old('motivo', $credito->motivo) == 'MALA REFERENCIA CRÉDITICIA' ? 'selected' : '' }}>MALA REFERENCIA CRÉDITICIA</option>
                <option value="SOBRE ENDEUDAMIENTO" {{ old('motivo', $credito->motivo) == 'SOBRE ENDEUDAMIENTO' ? 'selected' : '' }}>SOBRE ENDEUDAMIENTO</option>
                <option value="PRESTA NOMBRE" {{ old('motivo', $credito->motivo) == 'PRESTA NOMBRE' ? 'selected' : '' }}>PRESTA NOMBRE</option>
                <option value="FRAUDE CON GARANTIAS" {{ old('motivo', $credito->motivo) == 'FRAUDE CON GARANTIAS' ? 'selected' : '' }}>FRAUDE CON GARANTIAS</option>
                <option value="FALSIFICACION DE DOCUMENTOS" {{ old('motivo', $credito->motivo) == 'FALSIFICACION DE DOCUMENTOS' ? 'selected' : '' }}>FALSIFICACION DE DOCUMENTOS</option>
                <option value="FIADOR DE UN CREDITO DEMANDADO" {{ old('motivo', $credito->motivo) == 'FIADOR DE UN CREDITO DEMANDADO' ? 'selected' : '' }}>FIADOR DE UN CREDITO DEMANDADO</option>
                <option value="RESIDE EN UNA ZONA ROJA" {{ old('motivo', $credito->motivo) == 'RESIDE EN UNA ZONA ROJA' ? 'selected' : '' }}>RESIDE EN UNA ZONA ROJA</option>
            </select>
        </div>


        <div>
            <label for="descripcion" class="block text-gray-700 dark:text-gray-300 font-medium mb-1">Descripción*</label>
            <textarea id="descripcion" name="descripcion" rows="4" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-verde-cope focus:ring focus:ring-verde-cope focus:ring-opacity-50">{{ old('descripcion', $credito->descripcion) }}</textarea>
        </div>

        <div class="flex justify-end space-x-4">
            <a href="{{ route('listaCredito.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">Cancelar</a>
            <button type="submit" class="px-4 py-2 bg-verde-cope text-white rounded-lg hover:bg-green-700">Actualizar</button>
        </div>
    </form>
</div>
@endsection
