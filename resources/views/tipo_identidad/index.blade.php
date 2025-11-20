@extends('layouts.layout')

@section('content')
<div class="p-8 bg-white dark:bg-[#0f172a] text-gray-800 dark:text-gray-100 rounded-2xl shadow-lg max-w-5xl mx-auto">

    {{-- 🔹 Encabezado --}}
    <div class="flex items-center justify-between mb-6 border-b pb-3 dark:border-gray-700">
        <h1 class="text-2xl font-bold text-[var(--color-azul-marino)] dark:text-[var(--color-verde-cope)]">
            Tipos de Identidad
        </h1>
        <a href="{{ route('tipo_identidad.create') }}"
           class="px-4 py-2 bg-[var(--color-verde-cope)] text-white rounded-xl hover:bg-green-600 transition">
           + Nuevo Tipo
        </a>
    </div>

    {{-- 🔹 Mensaje de éxito --}}
    @if (session('success'))
        <div class="mb-4 bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-100 p-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    {{-- 🔹 Tabla --}}
    <table class="w-full border border-gray-300 dark:border-gray-700 rounded-xl overflow-hidden">
        <thead class="bg-[var(--color-azul-marino)] dark:bg-[var(--color-verde-cope)] text-white">
            <tr>
                <th class="text-left px-4 py-2">#</th>
                <th class="text-left px-4 py-2">Nombre</th>
                <th class="text-left px-4 py-2">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($tipos as $tipo)
                <tr class="border-t border-gray-200 dark:border-gray-700 hover:bg-gray-100 dark:hover:bg-gray-800">
                    <td class="px-4 py-2">{{ $loop->iteration }}</td>
                    <td class="px-4 py-2">{{ $tipo->nombre }}</td>
                    <td class="px-4 py-2">
                        <a href="{{ route('tipo_identidad.edit', $tipo->id) }}"
                           class="text-blue-600 dark:text-blue-400 hover:underline">
                           ✏️ Editar
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="px-4 py-3 text-center text-gray-500 dark:text-gray-400">
                        No hay tipos de identidad registrados.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
