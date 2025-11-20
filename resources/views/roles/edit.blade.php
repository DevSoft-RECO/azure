@extends('layouts.layout')

@section('content')
<div class="w-full px-6 py-8">
    <div class="max-w-3xl mx-auto bg-white dark:bg-gray-900 shadow-lg rounded-2xl overflow-hidden transition duration-300">
        {{-- Encabezado --}}
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Editar Rol</h2>
            <a href="{{ route('roles.index') }}"
               class="inline-block text-sm text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 transition">
               ← Volver a la lista
            </a>
        </div>

        {{-- Formulario --}}
        <div class="px-6 py-6">
            <form method="POST" action="{{ route('roles.update', $rol->id) }}" class="space-y-6">
                @csrf
                @method('PUT')

                {{-- Nombre del Rol --}}
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Nombre del Rol
                    </label>
                    <input type="text" name="name" id="name"
                           value="{{ old('name', $rol->name) }}"
                           class="w-full rounded-lg border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-gray-800
                                  focus:border-blue-500 focus:ring focus:ring-blue-200 dark:focus:ring-blue-500
                                  text-gray-800 dark:text-gray-100 transition">
                    @error('name')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>


                <hr class="border-gray-200 dark:border-gray-700">

                {{-- Permisos --}}
                {{-- <div>
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-3">Asignar/Revocar Permisos</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                        @foreach($permisos as $permiso)
                            <label class="flex items-center space-x-2 bg-gray-50 dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-700 p-2 rounded-lg transition">
                                <input 
                                    type="checkbox" 
                                    name="permissions[]" 
                                    value="{{ $permiso->name }}"
                                    class="rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-400 dark:focus:ring-blue-500"
                                    {{ $rol->hasPermissionTo($permiso->name) ? 'checked' : '' }}
                                >
                                <span class="text-sm text-gray-700 dark:text-gray-300">{{ $permiso->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div> --}}
                {{-- Permisos agrupados --}}
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-3">Asignar/Revocar Permisos</h3>

                    @foreach($permisos as $categoria => $grupo)
                        <div class="mb-4">
                            <h4 class="font-semibold text-blue-700 dark:text-blue-400 mb-2 capitalize">
                                {{ $categoria ?? 'Sin categoría' }}
                            </h4>

                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                                @foreach($grupo as $permiso)
                                    <label class="flex items-center space-x-2 bg-gray-50 dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-700 p-2 rounded-lg transition">
                                        <input 
                                            type="checkbox" 
                                            name="permissions[]" 
                                            value="{{ $permiso->name }}"
                                            class="rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-400 dark:focus:ring-blue-500"
                                            {{ in_array($permiso->id, $permisosAsignados) ? 'checked' : '' }}
                                        >
                                        <span class="text-sm text-gray-700 dark:text-gray-300">{{ $permiso->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>


                {{-- Botones --}}
                <div class="flex items-center justify-end space-x-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <a href="{{ route('roles.index') }}"
                       class="px-5 py-2.5 rounded-lg bg-verde-cope dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700
                              text-azul-marino dark:text-gray-300 text-sm font-medium transition">
                        Cancelar
                    </a>

                    <button type="submit"
                            class="px-5 py-2.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition">
                        Actualizar Rol
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
