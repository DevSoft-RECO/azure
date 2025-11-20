<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Listas MP</title>
        {{-- Favicon --}}
    <link rel="icon" type="image/x-icon" href="{{ Vite::asset('resources/images/logo/lg.png') }}">


    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-lime-200 text-gray-900 dark:bg-gray-900 dark:text-white">

    <div id="app" class="flex h-screen">
        <!-- Sidebar -->
           @include('layouts.sidebar')      
 
        <div class="flex-1 flex flex-col">
            <!-- Navbar -->
            @include('layouts.navbar')

            <!-- Main Content -->
            <main class="flex-1 p-6 overflow-auto">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Toast notifications for validation errors -->
    <script>
        @if (!empty($errors->all()))
            @foreach ($errors->all() as $error)
                toastr.error("{{$error}}");
            @endforeach
        @endif
    </script>


    <script>
  // Al cargar la página
  document.documentElement.classList.toggle(
    "dark",
    localStorage.theme === "dark" ||
      (!("theme" in localStorage) && window.matchMedia("(prefers-color-scheme: dark)").matches)
  );

  // Función para alternar tema
  function toggleTheme() {
    if (document.documentElement.classList.contains("dark")) {
      document.documentElement.classList.remove("dark");
      localStorage.theme = "light";
    } else {
      document.documentElement.classList.add("dark");
      localStorage.theme = "dark";
    }
  }
</script>
{{-- para las alertas --}}
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>


    @stack('scripts')
</body>

</html>
