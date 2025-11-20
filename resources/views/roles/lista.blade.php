@extends('layouts.layout')

@section('content')
<div class="w-full px-6 py-8">
    <div class="bg-white dark:bg-gray-900 shadow-lg rounded-2xl overflow-hidden transition-colors duration-300">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Roles de Usuario</h2>
            {{-- Botón de crear nuevo rol --}}
            {{-- <a href="{{ route('admin.roles.create') }}"
               class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm px-5 py-2.5 rounded-lg transition-all">
                + Crear Nuevo Rol
            </a> --}}
        </div>

        <div class="px-6 py-3">
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">
                <code>Lista de roles agregados</code>
            </p>

            <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm text-left">
                    <thead class="bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 uppercase text-xs">
                        <tr>
                            <th scope="col" class="px-4 py-3 font-semibold">Nombre</th>
                            {{-- <th scope="col" class="px-4 py-3 font-semibold">Creación</th> --}}
                            <th scope="col" class="px-4 py-3 font-semibold">Actualización</th>
                            <th scope="col" class="px-4 py-3 text-center font-semibold">Opciones</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @forelse ($roles as $rol)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                                <td class="px-4 py-3 font-medium text-gray-800 dark:text-gray-100">{{ $rol->name }}</td>
                                <td class="px-4 py-3 text-gray-500 dark:text-gray-400">
                                    {{ $rol->created_at ? $rol->created_at->format('d/m/Y h:i A') : 'No disponible' }}
                                </td>
                                    {{--<td class="px-4 py-3 text-gray-500 dark:text-gray-400">
                                    {{ $rol->updated_at ? $rol->updated_at->format('d/m/Y h:i A') : 'No disponible' }}
                                </td> --}}
                                <td class="px-4 py-3 text-center">
                                    <a href="{{ route('roles.edit', $rol->id) }}"
                                       class="inline-flex items-center px-3 py-1.5 bg-verde-cope hover:bg-azul-marino text-white text-xs font-semibold rounded-lg transition">
                                        Asignar Permisos y Editar Rol
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-gray-500 dark:text-gray-400">
                                    No hay roles registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
