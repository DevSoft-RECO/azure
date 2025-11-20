<div id="mobile-sidebar" class="fixed inset-y-0 left-0 w-64 bg-gray-800 text-gray-200 transform -translate-x-full transition-transform duration-300 z-50 sm:hidden shadow-2xl border-r border-gray-700 flex flex-col">
    
    {{-- Encabezado del Sidebar: Logo, Nombre de Usuario y Botón de Cerrar --}}
    @php
        $user = Auth::user()->load('agencia');
    @endphp

    <div class="p-4 flex flex-col border-b border-gray-700 bg-gray-900 sticky top-0 shadow-lg">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center space-x-3">
                {{-- Aquí podrías poner un logo corporativo más pequeño o el logo del sistema --}}
                <img src="{{ Vite::asset('resources/images/logo/lg.png') }}" alt="Logo Corporativo" class="h-8 w-auto">
                <p class="font-bold text-lg leading-tight">
                    <span class="text-white">YAMAN</span> 
                    <span class="text-verde-cope">KUTX</span>
                </p>
            </div>
            <button id="sidebar-close" class="p-2 rounded-full text-gray-400 hover:bg-gray-700 hover:text-white transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        
        <div class="flex items-center space-x-3 pb-3 border-b border-gray-700">
            <img src="{{ Vite::asset('resources/images/login/yk.jpg') }}" alt="Avatar de Usuario" class="w-10 h-10 rounded-full border-2 border-verde-cope">
            <div class="flex flex-col">
                <span class="font-semibold text-base text-white">{{ $user->nombre }}</span>
                <span class="text-xs text-gray-400">{{ $user->agencia->nombre ?? 'Sin agencia'}}</span>
            </div>
        </div>
        
        {{-- Botón de Modo Oscuro --}}
        {{-- <button onclick="toggleTheme()" class="mt-4 p-2 rounded-lg bg-gray-700 hover:bg-verde-cope transition text-white flex items-center justify-center space-x-2 text-sm font-medium" title="Modo Obscuro">
             <img 
                id="theme-icon-mobile"
                src="{{ Vite::asset('resources/images/dark-mode.png') }}" 
                alt="Cambiar tema" 
                class="w-5 h-5 mr-2 filter brightness-125" 
              >
            <span>Cambiar Tema</span>
        </button> --}}
    </div>

    {{-- Contenido del Menú: Navegación Principal --}}
    <nav id="sidebar-nav" class="mt-4 overflow-y-auto flex-1 px-3 custom-scrollbar"> {{-- Añadido custom-scrollbar si necesitas estilos específicos --}}
        
        {{-- 🏠 INICIO --}}
        <a href="/" class="flex items-center space-x-3 px-3 py-2 rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white transition mb-2 text-sm font-medium">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h10a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
            </svg>
            <span>Inicio</span>
        </a>

        {{-- 📁 GESTIÓN (Con Validación) --}}
        @can('Lista MP')
        <div class="mobile-menu-group mb-2">
            <button class="mobile-menu-btn flex items-center justify-between w-full px-3 py-2 rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white transition text-sm font-medium">
                <div class="flex items-center space-x-3">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9" />
                    </svg>
                    <span>Gestión</span>
                </div>
                <svg class="w-4 h-4 transform transition-transform text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            <div class="mobile-submenu hidden pl-8 pr-2 py-1 space-y-1 mt-1 bg-gray-700 rounded-md"> {{-- Fondo más oscuro para submenú --}}
                <p class="px-3 py-1 text-verde-cope font-semibold text-xs border-b border-gray-600">Listas MP</p>
                <a href="{{ route('listamp.create') }}" class="block py-2 px-3 rounded hover:bg-gray-600 transition text-xs">
                    Agregar a lista MP
                </a>
                <a href="{{ route('listamp.index') }}" class="block py-2 px-3 rounded hover:bg-gray-600 transition text-xs">
                    Ver lista MP
                </a>
                <a href="{{ route('tipo_identidad.index') }}" class="block py-2 px-3 rounded hover:bg-gray-600 transition text-xs">
                    Tipos de identidad
                </a>
            </div>
        </div>
        @endcan

        {{-- 📊 LISTA NEGRA DE CRÉDITOS (Con Validación) --}}
        @can('Lista Credito')
        <div class="mobile-menu-group mb-2">
            <button class="mobile-menu-btn flex items-center justify-between w-full px-3 py-2 rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white transition text-sm font-medium">
                <div class="flex items-center space-x-3">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 13v-1m4 1v-3m4 3V8M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z" />
                    </svg>
                    <span>Lista Negra de Créditos</span>
                </div>
                <svg class="w-4 h-4 transform transition-transform text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            <div class="mobile-submenu hidden pl-8 pr-2 py-1 space-y-1 mt-1 bg-gray-700 rounded-md">
                <p class="px-3 py-1 text-verde-cope font-semibold text-xs border-b border-gray-600">Listas Crédito</p>
                <a href="{{ route('listaCredito.create') }}" class="block py-2 px-3 rounded hover:bg-gray-600 transition text-xs">
                    Agregar a Lista
                </a>
                <a href="{{ route('listaCredito.index') }}" class="block py-2 px-3 rounded hover:bg-gray-600 transition text-xs">
                    Ver Lista Negra
                </a>
            </div>
        </div>
        @endcan
        
        {{-- 📊 REPORTES Y SOLICITUDES (Con Sub-Validaciones) --}}
        <div class="mobile-menu-group mb-2">
            <button class="mobile-menu-btn flex items-center justify-between w-full px-3 py-2 rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white transition text-sm font-medium">
                <div class="flex items-center space-x-3">
                    <img src="{{ Vite::asset('resources/images/interfaz/report.svg') }}" alt="Reportes" class="w-5 h-5 filter invert opacity-80"> {{-- Invertir color para que se vea bien en fondo oscuro --}}
                    <span>Reportes y Solicitudes</span>
                </div>
                <svg class="w-4 h-4 transform transition-transform text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            <div class="mobile-submenu hidden pl-8 pr-2 py-1 space-y-1 mt-1 bg-gray-700 rounded-md">
                <p class="px-3 py-1 text-verde-cope font-semibold text-xs border-b border-gray-600">Reportes Generales</p>
                @can('Generar Reportes MP')
                <a href="{{ route('reportes.listaMP.index') }}" class="block py-2 px-3 rounded hover:bg-gray-600 transition text-xs">
                    Reportes MP
                </a>
                @endcan
                @can('Generar Reportes MPCD')
                <a href="{{ route('mpCredito.index') }}" class="block py-2 px-3 rounded hover:bg-gray-600 transition text-xs">
                    Reportes Créditos
                </a>
                @endcan

                <p class="px-3 py-1 text-verde-cope font-semibold text-xs border-b border-gray-600 mt-2">Bandeja de Solicitudes</p>
                @can('ver-boton-bandeja-solicitudes')
                <a href="{{ route('solicitudes.index') }}" class="block py-2 px-3 rounded hover:bg-gray-600 transition text-xs">
                    Bandeja Principal
                </a>
                @endcan
                
                @can('ver-botones-solicitud-Aut-Rech')
                <a href="{{ route('solicitudes.autorizadas') }}" class="block py-2 px-3 rounded hover:bg-gray-600 transition text-xs">
                    Solicitudes Autorizadas
                </a>
                <a href="{{ route('solicitudes.rechazadas') }}" class="block py-2 px-3 rounded hover:bg-gray-600 transition text-xs">
                    Solicitudes Rechazadas
                </a>
                @endcan
                
                @can('Solicitudes-sin-resultados')
                <a href="{{ route('consultas-sin-resultados.index') }}" class="block py-2 px-3 rounded hover:bg-gray-600 transition text-xs">
                    Solicitudes sin Resultados
                </a>
                @endcan
            </div>
        </div>

        {{-- 👥 ADMINISTRACIÓN (Con Validación de Rol) --}}
        @role('Super Admin')
        <div class="mobile-menu-group mb-2">
            <button class="mobile-menu-btn flex items-center justify-between w-full px-3 py-2 rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white transition text-sm font-medium">
                <div class="flex items-center space-x-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                    </svg>
                    <span>Administración</span>
                </div>
                <svg class="w-4 h-4 transform transition-transform text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>
            <div class="mobile-submenu hidden pl-8 pr-2 py-1 space-y-1 mt-1 bg-gray-700 rounded-md">
                <p class="px-3 py-1 text-verde-cope font-semibold text-xs border-b border-gray-600">Configuración de Usuario</p>
                <a href="{{ route('users.index') }}" class="block py-2 px-3 rounded hover:bg-gray-600 transition text-xs">
                    Usuarios
                </a>
                <a href="{{ route('agencias.index') }}" class="block py-2 px-3 rounded hover:bg-gray-600 transition text-xs">
                    Agencias
                </a>
                <a href="{{ route('roles.index') }}" class="block py-2 px-3 rounded hover:bg-gray-600 transition text-xs">
                    Roles
                </a>
                <a href="#" class="block py-2 px-3 rounded hover:bg-gray-600 transition text-xs">
                    Permisos
                </a>
            </div>
        </div>
        @endrole
        
    </nav>
    
    {{-- Footer: Cerrar Sesión --}}
    <div class="p-4 border-t border-gray-700 bg-gray-900 sticky bottom-0 shadow-lg"> {{-- Fondo más oscuro y sombra para el footer --}}
        <form method="POST" action="{{ route('logout') }}" id="logout-form-mobile" onsubmit="disableLogoutButtonMobile()">
            @csrf
            <button type="submit" id="logout-button-mobile" class="flex items-center justify-center space-x-2 w-full px-3 py-2 rounded-lg bg-red-700 hover:bg-red-800 transition text-white text-sm font-medium">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v1" />
                </svg>
                <span>Cerrar Sesión</span>
            </button>
        </form>
    </div>
</div>

<div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-10 z-40 hidden sm:hidden"></div> {{-- Overlay más oscuro --}}