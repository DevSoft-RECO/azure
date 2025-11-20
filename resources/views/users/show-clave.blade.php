@extends('layouts.layout')

@section('content')
<div class="max-w-3xl mx-auto bg-white dark:bg-gray-800 shadow-md rounded-2xl p-8 mt-10">
    <h2 class="text-2xl font-bold text-verde-cope dark:text-gray-100 mb-6 text-center">
        Detalles del Usuario
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <p class="text-gray-600 dark:text-gray-300 font-semibold">Nombre:</p>
            <p class="text-gray-800 dark:text-gray-100">{{ $user->nombre }}</p>
        </div>

        <div>
            <p class="text-gray-600 dark:text-gray-300 font-semibold">Código:</p>
            <p class="text-gray-800 dark:text-gray-100">{{ $user->codigo }}</p>
        </div>

        <div>
            <p class="text-gray-600 dark:text-gray-300 font-semibold">Login:</p>
            <p class="text-gray-800 dark:text-gray-100">{{ $user->login }}</p>
        </div>

        <div>
            <p class="text-gray-600 dark:text-gray-300 font-semibold">Tipo de Usuario:</p>
            <p class="text-gray-800 dark:text-gray-100">{{ $user->tipo_de_usuario }}</p>
        </div>

        <div>
            <p class="text-gray-600 dark:text-gray-300 font-semibold">Agencia:</p>
            <p class="text-gray-800 dark:text-gray-100">{{ $user->agencia->nombre ?? 'Sin agencia' }}</p>
        </div>

        <div>
            <p class="text-gray-600 dark:text-gray-300 font-semibold">Estado:</p>
            <span class="px-3 py-1 text-sm rounded-full 
                {{ $user->condicion ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                {{ $user->condicion ? 'Activo' : 'Inactivo' }}
            </span>
        </div>

        <div>
            <p class="text-gray-600 dark:text-gray-300 font-semibold">Contraseña:</p>
            <p class="text-gray-800 dark:text-gray-100">{{ $user->clave }}</p>
        </div>
    </div>

    <div class="mt-8 flex justify-center space-x-4">
        <a href="{{ route('users.index') }}" 
           class="px-6 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition">
           Volver
        </a>

        <a href="{{ route('users.edit', $user->id) }}" 
           class="px-6 py-2 bg-verde-cope text-white rounded-lg hover:bg-green-700 transition">
           Editar
        </a>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        lucide.createIcons();

        const toggleBtn = document.getElementById('toggleClave');
        const claveInput = document.getElementById('clave');

        toggleBtn.addEventListener('click', () => {
            if(claveInput.type === "password"){
                claveInput.type = "text";
                toggleBtn.innerHTML = '<i data-lucide="eye-off" class="w-4 h-4"></i> Ocultar';
            } else {
                claveInput.type = "password";
                toggleBtn.innerHTML = '<i data-lucide="eye" class="w-4 h-4"></i> Ver';
            }
            lucide.createIcons(); // recrear íconos al cambiar contenido
        });
    });
</script>
@endsection
