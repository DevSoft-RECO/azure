@extends('layouts.layout')

@section('content')
<div class="w-full px-12 py-6">
    <!-- Encabezado con breadcrumb -->
    <div class="bg-blue-900 text-white rounded-2xl shadow-md p-3 mb-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-3xl font-bold text-verde-cope mb-2">Crear Usuario</h2>
                <nav class="text-sm text-gray-200">
                    <span class="hover:text-green-300 transition">Inicio</span> /
                    <span class="text-green-300 font-semibold">Usuarios</span> /
                    <span class="text-gray-200 font-medium">Crear</span>
                </nav>
            </div>
            <a href="{{ route('users.index') }}" 
               class="mt-4 sm:mt-0 inline-flex items-center gap-1.5 bg-verde-cope hover:bg-gray-400 text-white px-4 py-2.5 rounded-lg shadow-md transition">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Volver
            </a>
        </div>
    </div>

    <!-- Mensajes de éxito o error -->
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

    <!-- Caja del formulario -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700 p-8 max-w-6xl mx-auto">
        <form action="{{ route('users.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @csrf

            <div class="col-span-1">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nombre</label>
                <input type="text" name="nombre" 
                       class="w-full mt-1 p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-green-700 focus:border-transparent"
                       value="{{ old('nombre') }}" required>
            </div>

            <div class="col-span-1">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Codigo</label>
                <input type="text" name="codigo" 
                       class="w-full mt-1 p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-green-700 focus:border-transparent"
                       value="{{ old('codigo') }}">
            </div>

            <div class="col-span-1">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Login</label>
                <input type="text" name="login" 
                       class="w-full mt-1 p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-green-700 focus:border-transparent"
                       value="{{ old('login') }}" required>
            </div>

            <div class="col-span-1">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Clave (Contraseña)</label>
                <input type="text" name="clave" 
                       class="w-full mt-1 p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-green-700 focus:border-transparent"
                       value="{{ old('clave') }}" required>
            </div>

            <div class="col-span-1">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tipo de Usuario</label>
                <select name="tipo_de_usuario" 
                        class="w-full mt-1 p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-green-700 focus:border-transparent"
                        required>
                    <option value="Administrador" {{ old('tipo_de_usuario') == 'Administrador' ? 'selected' : '' }}>Administrador</option>
                    <option value="Jefe de Agencia" {{ old('tipo_de_usuario') == 'Jefe de Agencia' ? 'selected' : '' }}>Jefe de Agencia</option>
                    <option value="Jefe de Créditos" {{ old('tipo_de_usuario') == 'Jefe de Agencia' ? 'selected' : '' }}>Jefe de Créditos</option>
                    <option value="Cumplimiento" {{ old('tipo_de_usuario') == 'Cumplimiento' ? 'selected' : '' }}>Cumplimiento</option>
                    <option value="Supervisor" {{ old('tipo_de_usuario') == 'Supervisor' ? 'selected' : '' }}>Supervisor</option>
                    <option value="Asesor de Créditos" {{ old('tipo_de_usuario') == 'Asesor de Créditos' ? 'selected' : '' }}>Asesor de Créditos</option>
                    <option value="Secretaria" {{ old('tipo_de_usuario') == 'Secretaria' ? 'selected' : '' }}>Secretaria</option>
                </select>
            </div>

            <div class="col-span-1">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Agencia</label>
                <select name="idagencia" 
                        class="w-full mt-1 p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-green-700 focus:border-transparent"
                        required>
                    @foreach($agencias as $agencia)
                        <option value="{{ $agencia->id }}" {{ old('idagencia') == $agencia->id ? 'selected' : '' }}>
                            {{ $agencia->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Botón ocupa toda la fila -->
            <div class="col-span-1 md:col-span-2">
                <button type="submit" 
                        class="w-full inline-flex justify-center items-center gap-2 bg-verde-cope hover:bg-green-700 text-white font-semibold py-3 rounded-lg shadow-md transition-all duration-200">
                    <i data-lucide="save" class="w-5 h-5"></i> Guardar Usuario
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
