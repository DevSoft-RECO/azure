<nav class="antialiased bg-azul-marino dark:bg-[#0f172a] text-white shadow-md relative">
  <div class="max-w-10x2 mx-auto px-10">
    <div class="flex  justify-between items-center py-2">

      <!-- 🔹 IZQUIERDA: LOGO + BUSCADOR -->
      <div class="flex items-center space-x-5 flex-shrink-0">
        <a href="/">
          <img src="{{ Vite::asset('resources/images/logo/lg.png') }}" alt="Logo" class="h-15 w-auto">
        </a>
        <div class="relative hidden sm:block w-64">
          <p style="font-weight: bold; font-size: 25px; text-shadow: 2px 2px 4px #000000;">
              <span style="color: white;">YAMAN</span> 
              <span style="color: #5aba03;">KUTX</span>
          </p>
        </div>
      </div>

      <!-- 🔹 CENTRO: MENÚ PRINCIPAL -->
      <div class="hidden sm:flex flex-1 justify-center items-center space-x-6">

        <!-- 🏠 INICIO -->
        <a href="/" class="p-2 rounded-lg hover:bg-verde-cope flex items-center justify-center transition">
          <svg class="w-6 h-6 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h10a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
          </svg>
        </a>

        <!-- 📁 GESTIÓN -->
      @can('Lista MP')
        <div class="relative">
          <button id="menu-gestion-btn" class="p-2 rounded-lg hover:bg-verde-cope transition flex items-center justify-center">
            <svg class="w-6 h-6 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9" />
            </svg>
          </button>
          <div id="menu-gestion" class="dropdown-menu absolute hidden bg-azul-marino mt-2 rounded-md shadow-lg w-56 z-50 p-2">
                  <div class="px-4 py-2 border-b border-verde-cope text-white font-semibold text-sm flex items-center space-x-2">
                    <i class="fas fa-cogs text-verde-cope"></i>
                    <span>Listas MP</span>
                  </div>
            <a href="{{ route('listamp.create') }}" 
              class="block px-4 py-2 text-sm rounded-md hover:bg-verde-cope transition">
              Agregar a lista MP
            </a>
            <a href="{{ route('listamp.index') }}" 
              class="block px-4 py-2 text-sm rounded-md hover:bg-verde-cope transition">
              Ver lista MP
            </a>
              <a href="{{ route('tipo_identidad.index') }}" 
              class="block px-4 py-2 text-sm rounded-md hover:bg-verde-cope transition">
              Tipos de identidad
            </a>
          </div>
        </div>
      @endcan

        <!-- 📊 REPORTES -->
        @can('Lista Credito')

          <div class="relative">
            <button id="menu-reportes-btn" class="p-2 rounded-lg hover:bg-verde-cope transition flex items-center justify-center">
              <svg class="w-6 h-6 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M8 13v-1m4 1v-3m4 3V8M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z" />
              </svg>
            </button>
            <div id="menu-reportes" class="dropdown-menu absolute hidden bg-azul-marino mt-2 rounded-md shadow-lg w-56 z-50 p-2">
                    <div class="px-4 py-2 border-b border-verde-cope text-white font-semibold text-sm flex items-center space-x-2">
                      <i class="fas fa-cogs text-verde-cope"></i>
                      <span>Lista Negra de Creditos</span>
                    </div>
              <a href="{{ route('listaCredito.create') }}" 
                class="block px-4 py-2 text-sm rounded-md hover:bg-verde-cope transition">
                Agregar a Lista
              </a>
              <a href="{{ route('listaCredito.index') }}" 
                class="block px-4 py-2 text-sm rounded-md hover:bg-verde-cope transition">
                Ver Lista Negra
              </a>
            </div>
          </div>
          
         @endcan

                <!-- 📊 REPORTES MP Y LISTA CREDITO-->
        <div class="relative">
          <button id="menu-reportesmp-btn" class="p-2 rounded-lg hover:bg-verde-cope transition flex items-center justify-center">
          <img src="{{ Vite::asset('resources/images/interfaz/report.svg') }}" alt="Logo" class="h-7 w-auto">
          </button>
          <div id="menu-reportesmp" class="dropdown-menu absolute hidden bg-azul-marino mt-2 rounded-md shadow-lg w-56 z-50 p-2">
                <div class="px-4 py-2 border-b border-verde-cope text-white font-semibold text-sm flex items-center space-x-2">
                    <i class="fas fa-cogs text-verde-cope"></i>
                    <span>Reportes MP y Créditos</span>
                </div>
                  {{-- 🔹 Reporte MP --}}
                  @can('Generar Reportes MP')
                    <a href="{{ route('reportes.listaMP.index') }}" 
                      class="block px-4 py-2 text-sm rounded-md hover:bg-verde-cope transition">
                      MP
                    </a>
                  @endcan

                  {{-- 🔹 Reporte MP + Créditos --}}
                  @can('Generar Reportes MPCD')
                    <a href="{{ route('mpCredito.index') }}" 
                      class="block px-4 py-2 text-sm rounded-md hover:bg-verde-cope transition">
                      Créditos
                    </a>
                  @endcan

                  {{-- 🔹 Bandeja de Solicitudes --}}
                  @can('ver-boton-bandeja-solicitudes')
                    <a href="{{ route('solicitudes.index') }}" 
                      class="block px-4 py-2 text-sm rounded-md hover:bg-verde-cope transition">
                      Bandeja de Solicitudes
                    </a>
                  @endcan
             
                  @can('ver-botones-solicitud-Aut-Rech')
  
                    <a href="{{ route('solicitudes.autorizadas') }}" 
                      class="block px-4 py-2 text-sm rounded-md hover:bg-verde-cope transition">
                      Solicitudes Autorizadas
                    </a>
                    

                  
                    <a href="{{ route('solicitudes.rechazadas') }}" 
                      class="block px-4 py-2 text-sm rounded-md hover:bg-verde-cope transition">
                      Solicitudes Rechazadas
                    </a>
                  @endcan

                  @can('Solicitudes-sin-resultados')
                    <a href="{{ route('consultas-sin-resultados.index') }}" 
                      class="block px-4 py-2 text-sm rounded-md hover:bg-verde-cope transition">
                      Solicitudes sin Resultados
                    </a>
                  @endcan
          </div>
        </div>

        <!-- 👥 USUARIOS -->
        @role('Super Admin')
          <div class="relative">
            <button id="menu-usuarios-btn" class="p-2 rounded-lg hover:bg-verde-cope transition flex items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
              </svg>

            </button>
            <div id="menu-usuarios" class="dropdown-menu absolute hidden bg-azul-marino mt-2 rounded-md shadow-lg w-56 z-50 p-2">
                    <div class="px-4 py-2 border-b border-verde-cope text-white font-semibold text-sm flex items-center space-x-2">
                      <i class="fas fa-cogs text-verde-cope"></i>
                      <span>Administrador</span>
                    </div>
              <a href="{{ route('users.index') }}" 
                class="block px-4 py-2 text-sm rounded-md hover:bg-verde-cope transition">
                Usuarios
              </a>
              <a href="{{ route('agencias.index') }}" 
                class="block px-4 py-2 text-sm rounded-md hover:bg-verde-cope transition">
                Agencias
              </a>

                <a href="{{ route('roles.index') }}" 
                class="block px-4 py-2 text-sm rounded-md hover:bg-verde-cope transition">
                Roles
              </a>
              {{-- <a href="#" class="block px-4 py-2 text-sm rounded-md hover:bg-verde-cope transition">Permisos</a> --}}
            </div>
          </div>
        @endrole
      </div>



         <!-- Modo Obscuro -->
          <!-- Botón de modo oscuro -->
        <button onclick="toggleTheme()" class="p-1 rounded-full focus:outline-none" title="Modo Obscuro">
          <img 
            id="theme-icon"
            src="{{ Vite::asset('resources/images/dark-mode.png') }}" 
            alt="Cambiar tema" 
            class="w-8 h-8 object-contain rounded-full transition-transform duration-300 hover:scale-110"
          >
        </button>


        <!-- 🔹 DERECHA: PERFIL + LOGOUT -->

          @php
              $user = Auth::user()->load('agencia');
          @endphp

          <div class="relative ml-6">
              <div id="menu-perfil-btn" 
                  class="flex items-center bg-azul-marino dark:bg-[#0f172a] hover:bg-verde-cope rounded-full px-3 py-1 cursor-pointer">
                  <img src="{{ Vite::asset('resources/images/login/yk.jpg') }}" alt="User" class="w-8 h-8 rounded-full mr-2">
                  <div class="flex flex-col">
                      <span class="font-semibold text-sm">{{ $user->nombre }}</span>
                      <span class="text-xs text-gray-200">{{ $user->agencia->nombre ?? 'Sin agencia'}}</span>
                  </div>
                  <svg class="w-4 h-4 ml-2 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                      xmlns="http://www.w3.org/2000/svg">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                  </svg>
              </div>

              <div id="menu-perfil" 
                  class="dropdown-menu absolute right-0 mt-2 w-48 bg-azul-marino border border-gray-200 rounded-md shadow-lg z-50"
                  style="display: none;">
              <a class="block px-4 py-2 text-sm rounded-md hover:bg-verde-cope transition">
                {{ $user->nombre }}
              </a>
              <a class="block px-4 py-2 text-sm rounded-md hover:bg-verde-cope transition">
                {{ $user->tipo_de_usuario?? 'Sin Ususario definido' }}
              </a>
              <a class="block px-4 py-2 text-sm rounded-md hover:bg-verde-cope transition">
                {{ $user->agencia->nombre ?? 'Sin agencia'}}
              </a>

                  <form method="POST" action="{{ route('logout') }}" 
                        id="logout-form"
                        class="block px-4 py-2 text-sm text-white hover:bg-verde-cope hover:text-white transition duration-150 ease-in-out"
                        onsubmit="disableLogoutButton()">
                      @csrf
                      <button type="submit" id="logout-button" class="w-full text-left flex items-center">
                          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2 text-red-500" fill="none" viewBox="0 0 24 24"
                              stroke="currentColor">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v1" />
                          </svg>
                          Cerrar sesión
                      </button>
                  </form>
                  
              </div>
          </div>

        <!-- Botón móvil -->
        <div class="flex sm:hidden">
          <button id="sidebar-toggle" class="p-2 rounded-md hover:bg-azul-marino focus:outline-none">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75" />
          </svg>
          </button>
        </div>

  

    </div>
  </div>
</nav>

<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // ======================================================================
    // LOGIC FOR DESKTOP DROPDOWNS (NAVBAR)
    // ======================================================================
    
    // Desplegables de escritorio (los que ya tenías)
    const menus = [
        { btn: 'menu-gestion-btn', menu: 'menu-gestion' },
        { btn: 'menu-reportes-btn', menu: 'menu-reportes' },
        { btn: 'menu-reportesmp-btn', menu: 'menu-reportesmp' },
        { btn: 'menu-usuarios-btn', menu: 'menu-usuarios' },
        { btn: 'menu-perfil-btn', menu: 'menu-perfil' }, 
    ];

    const toggleMenu = (menuId) => {
        const menu = document.getElementById(menuId);
        if (!menu) return;
        
        const isVisible = menu.style.display === 'block';
        document.querySelectorAll('.dropdown-menu').forEach(m => {
            if (m.id !== menuId) m.style.display = 'none';
        });
        
        menu.style.display = isVisible ? 'none' : 'block';
    };

    menus.forEach(({ btn, menu }) => {
        const btnElement = document.getElementById(btn);
        if (btnElement) {
            btnElement.addEventListener('click', (e) => {
                e.stopPropagation();
                toggleMenu(menu);
            });
        }
    });

    // Cerrar menús desktop al hacer clic fuera
    document.addEventListener('click', () => {
        document.querySelectorAll('.dropdown-menu').forEach(m => {
            m.style.display = 'none';
        });
    });

    // Prevenir que los menús desktop se cierren al hacer clic dentro de ellos
    document.querySelectorAll('.dropdown-menu').forEach(menu => {
        menu.addEventListener('click', (e) => {
            e.stopPropagation();
        });
    });

    // ======================================================================
    // ANTI-DOBLE-CLIC (LOGOUT BUTTONS)
    // ======================================================================

    /**
     * Deshabilita el botón de logout para prevenir envíos múltiples.
     * Usado en el formulario de la barra de navegación (desktop).
     */
    window.disableLogoutButton = function() {
        const button = document.getElementById('logout-button');
        if (button) {
            button.disabled = true;
            button.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2 text-gray-400 animate-spin" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 0014 4h-1V3a1 1 0 00-2 0v1H9a8 8 0 00-6.914 4.093l-.865.234a1 1 0 00.584 1.834l.865-.234A6.001 6.001 0 0112 6a6 6 0 016 6 6 6 0 01-6 6h-1V19a1 1 0 102 0v-1h2a8.001 8.001 0 005.656-2.344l.865-.234a1 1 0 00.584-1.834zM12 20a1 1 0 00-2 0v1a1 1 0 102 0v-1z"/></svg>Cerrando...';
            button.classList.add('opacity-50', 'cursor-not-allowed', 'text-gray-400');
        }
    };
    
    /**
     * Deshabilita el botón de logout para el sidebar móvil.
     */
    window.disableLogoutButtonMobile = function() {
        const button = document.getElementById('logout-button-mobile');
        if (button) {
            button.disabled = true;
            // Quitamos la clase de color y le damos feedback
            button.classList.remove('bg-red-600', 'hover:bg-red-700', 'text-white');
            button.classList.add('bg-gray-500', 'cursor-not-allowed', 'opacity-75');
            button.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 animate-spin" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 0014 4h-1V3a1 1 0 00-2 0v1H9a8 8 0 00-6.914 4.093l-.865.234a1 1 0 00.584 1.834l.865-.234A6.001 6.001 0 0112 6a6 6 0 016 6 6 6 0 01-6 6h-1V19a1 1 0 102 0v-1h2a8.001 8.001 0 005.656-2.344l.865-.234a1 1 0 00.584-1.834zM12 20a1 1 0 00-2 0v1a1 1 0 102 0v-1z"/></svg><span>Cerrando...</span>';
        }
    };


    // ======================================================================
    // SIDEBAR MOBILE LOGIC
    // ======================================================================
    
    const sidebar = document.getElementById('mobile-sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    const toggleBtn = document.getElementById('sidebar-toggle'); 
    const closeBtn = document.getElementById('sidebar-close');

    function openSidebar() {
        if (sidebar) {
            sidebar.classList.remove('-translate-x-full');
            sidebar.classList.add('translate-x-0');
        }
        if (overlay) {
            overlay.classList.remove('hidden');
        }
        document.body.style.overflow = 'hidden'; 
    }

    function closeSidebar() {
        if (sidebar) {
            sidebar.classList.add('-translate-x-full');
            sidebar.classList.remove('translate-x-0');
        }
        if (overlay) {
            overlay.classList.add('hidden');
        }
        document.body.style.overflow = 'auto'; 
    }

    // Event listeners para la apertura y cierre
    if (toggleBtn) {
        toggleBtn.addEventListener('click', openSidebar);
    }
    if (closeBtn) {
        closeBtn.addEventListener('click', closeSidebar);
    }
    if (overlay) {
        overlay.addEventListener('click', closeSidebar);
    }

    // ⭐ NUEVA LÓGICA: Cerrar sidebar al hacer clic en cualquier enlace
    const sidebarLinks = sidebar?.querySelectorAll('a');
    sidebarLinks?.forEach(link => {
        // Añadimos el listener para que cierre el sidebar en cualquier enlace
        link.addEventListener('click', closeSidebar);
    });

    // Lógica de Dropdowns (Submenús)
    const mobileMenuBtns = document.querySelectorAll('.mobile-menu-btn');
    
    mobileMenuBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation(); 
            
            const submenu = this.nextElementSibling;
            const icon = this.querySelector('svg:last-child'); 
            
            const isCurrentlyOpen = !submenu.classList.contains('hidden');

            // 1. Cerrar otros submenús (Efecto acordeón)
            document.querySelectorAll('.mobile-submenu').forEach(menu => {
                if (menu !== submenu) {
                    menu.classList.add('hidden');
                    menu.previousElementSibling.querySelector('svg:last-child')?.classList.remove('rotate-180');
                }
            });
            
            // 2. Alternar (Toggle) el submenú actual
            if (isCurrentlyOpen) {
                submenu.classList.add('hidden');
                icon?.classList.remove('rotate-180');
            } else {
                submenu.classList.remove('hidden');
                icon?.classList.add('rotate-180');
            }
        });

        // Aseguramos que los clics dentro del grupo no cierren el menú inmediatamente.
        const menuGroup = btn.closest('.mobile-menu-group');
        menuGroup?.addEventListener('click', function(e) {
            e.stopPropagation();
        });
    });

    // Cierre de Submenús al Clic Externo (Listener Global)
    document.addEventListener('click', function(e) {
        if (sidebar && !sidebar.classList.contains('-translate-x-full')) {
            if (!e.target.closest('.mobile-menu-group')) {
                document.querySelectorAll('.mobile-submenu').forEach(menu => {
                    menu.classList.add('hidden');
                });
                document.querySelectorAll('.mobile-menu-btn svg:last-child').forEach(icon => {
                    icon.classList.remove('rotate-180');
                });
            }
        }
    });

});
</script>