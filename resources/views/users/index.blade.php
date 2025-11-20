@extends('layouts.layout')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-10">

    <!-- ✅ Mensajes -->
    @if(session('success'))
        <div id="alert-success" class="bg-teal-100 border-t-4 border-teal-500 rounded-b text-teal-900 px-4 py-3 shadow-md mb-6" role="alert">
            <div class="flex">
                <div class="py-1">
                    <svg class="fill-current h-6 w-6 text-teal-500 mr-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <path d="M2.93 17.07A10 10 0 1 1 17.07 2.93 10 10 0 0 1 2.93 17.07zm12.73-1.41A8 8 0 1 0 4.34 4.34a8 8 0 0 0 11.32 11.32zM9 11V9h2v6H9v-4zm0-6h2v2H9V5z"/>
                    </svg>
                </div>
                <div>
                    <p class="font-bold">Éxito</p>
                    <p class="text-sm">{{ session('success') }}</p>
                </div>
            </div>
        </div>
    @endif

    <!-- ✅ Encabezado -->
    <div class="bg-blue-900 text-white rounded-2xl shadow-md p-6 mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-3xl font-bold mb-2">Gestión de Usuarios</h2>
            <nav class="text-sm">
                <span class="opacity-80">Inicio</span> /
                <span class="font-semibold text-white">Usuarios</span>
            </nav>
        </div>

        <a href="{{ route('users.create') }}" 
           class="mt-4 sm:mt-0 inline-flex items-center gap-1.5 bg-verde-cope hover:bg-green-700 text-white px-4 py-2.5 rounded-lg shadow-md transition-transform duration-200 hover:-translate-y-0.5">
            <img src="{{ Vite::asset('resources/images/interfaz/add.png') }}" alt="Agregar" class="h-5 w-5 object-contain">
            <span class="flex items-center gap-1 font-semibold tracking-wide">
                <i data-lucide="user-plus" class="w-4 h-4"></i> Nuevo Usuario
            </span>
        </a>
    </div>

    <!-- ✅ Tabla con DataTables -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 p-6">
        <div class="overflow-x-auto">
            <table id="users-table" class="min-w-full table-auto text-sm rounded-lg overflow-hidden">
                <thead class="bg-gradient-to-r from-verde-cope to-green-900 text-white uppercase text-xs tracking-wider">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Código</th>
                        <th>Login</th>
                        <th>Tipo</th>
                        <th>Agencia</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- Se llenará dinámicamente con DataTables --}}
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ✅ Scripts -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function() {
    let table = $('#users-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("users.data") }}',
        columns: [
            { data: 'id', name: 'id' },
            { data: 'nombre', name: 'nombre' },
            { data: 'codigo', name: 'codigo' },
            { data: 'login', name: 'login' },
            { data: 'tipo_de_usuario', name: 'tipo_de_usuario' },
            { data: 'agencia', name: 'agencia' },
            { data: 'condicion', name: 'condicion', className: 'text-center' },
            { data: 'acciones', name: 'acciones', orderable: false, searchable: false, className: 'text-center' },
        ],
        language: {
            url: '/js/es-MX.json'
        },
        responsive: true
    });



    // Desaparecer alerta automáticamente
    setTimeout(() => {
        $('#alert-success').fadeOut('slow');
    }, 3000);
});

</script>
@endsection
