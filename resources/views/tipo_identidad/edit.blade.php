@extends('layouts.layout')

@section('content')
<div class="p-8 bg-white dark:bg-[#0f172a] text-gray-800 dark:text-gray-100 rounded-2xl shadow-lg max-w-lg mx-auto">

    {{-- 🔹 Encabezado --}}
    <h2 class="text-2xl font-bold text-[var(--color-azul-marino)] dark:text-[var(--color-verde-cope)] mb-6 border-b pb-2 dark:border-gray-700">
        Editar Tipo de Identidad
    </h2>

    {{-- 🔹 Errores --}}
    @if ($errors->any())
        <div class="mb-4 bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-100 p-3 rounded-lg">
            <ul class="list-disc ml-5 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- 🔹 Formulario --}}
    <form action="{{ route('tipo_identidad.update', $tipoIdentidad->id) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label for="nombre" class="block text-sm font-medium mb-1">Nombre *</label>
            <input type="text" name="nombre" id="nombre" value="{{ old('nombre', $tipoIdentidad->nombre) }}"
                class="w-full border border-gray-300 dark:border-gray-700 rounded-xl p-2 bg-gray-50 dark:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-[var(--color-verde-cope)]">
        </div>

        <div class="flex justify-end space-x-3 pt-4 border-t dark:border-gray-700">
            <a href="{{ route('tipo_identidad.index') }}"
               class="px-4 py-2 rounded-xl border border-gray-300 dark:border-gray-700 hover:bg-gray-100 dark:hover:bg-gray-800 transition">
               Cancelar
            </a>

            <button type="submit"
                class="px-4 py-2 rounded-xl bg-[var(--color-verde-cope)] text-white hover:bg-green-600 transition">
                Actualizar
            </button>
        </div>
    </form>
</div>
@endsection
