@extends('layouts.layout')

@section('content')
<div class="max-w-4xl mx-auto mt-10 bg-white dark:bg-gray-800 shadow-md rounded-2xl p-8 transition">
    {{-- Encabezado --}}
    <div class="border-b border-gray-200 dark:border-gray-700 pb-4 mb-6">
        <h4 class="text-lg font-semibold text-gray-700 dark:text-gray-300 mb-1">
            Asignar Rol a:
        </h4>
        <h3 class="text-2xl font-bold text-verde-cope dark:text-green-400 tracking-wide uppercase">
            {{ strtoupper($usuario->nombre) }}
        </h3>
   
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">
            Seleccione los roles que desea asignar.
        </p>
    </div>

    {{-- Formulario de asignación --}}
    <form action="{{ route('usuarios.roles.update', $usuario->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
            @foreach($roles as $rol)
                <label for="switch-{{ $rol->id }}" 
                    class="flex items-center justify-between px-4 py-3 bg-gray-50 dark:bg-gray-700 
                           hover:bg-gray-100 dark:hover:bg-gray-600 rounded-lg cursor-pointer shadow-sm transition">
                    <span class="text-gray-700 dark:text-gray-200 font-medium">
                        {{ ucfirst($rol->name) }}
                    </span>
                    <input 
                        id="switch-{{ $rol->id }}"
                        type="checkbox" 
                        name="roles[]" 
                        value="{{ $rol->name }}"
                        class="w-5 h-5 text-verde-cope border-gray-300 dark:border-gray-500 rounded focus:ring-verde-cope"
                        {{ $usuario->hasRole($rol->name) ? 'checked' : '' }}>
                </label>
            @endforeach
        </div>

        {{-- Botones de acción --}}
        <div class="flex justify-end items-center gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
            <a href="{{ route('users.index') }}" 
               class="px-5 py-2.5 rounded-lg text-sm font-medium bg-gray-500 hover:bg-gray-600 
                      text-white transition">
                Cancelar
            </a>
            <button type="submit"
                    class="px-5 py-2.5 rounded-lg text-sm font-semibold bg-verde-cope hover:bg-green-700 
                           text-white transition">
                Guardar
            </button>
        </div>
    </form>
</div>
@endsection
