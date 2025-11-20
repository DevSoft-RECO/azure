<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1" name="viewport">
    <title>Cooperativa Yaman Kutx</title>

    {{-- Carga CSS/JS compilados por Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Favicon --}}
    <link rel="icon" type="image/x-icon" href="{{ Vite::asset('resources/images/logo/logo1.png') }}">
</head>

<body class="min-h-screen w-full flex items-center justify-center p-4 py-12 bg-gradient-to-br from-blue-900 to-green-700">

    <div class="w-full max-w-md relative">
        <div class="bg-white bg-opacity-90 rounded-2xl shadow-xl overflow-hidden">

            <!-- Barra superior -->
            <div class="h-2 bg-gradient-to-r from-blue-900 to-green-700"></div>

            <div class="p-8">
                <!-- Logo -->
                <div class="flex justify-center mb-6">
                    <img src="{{ Vite::asset('resources/images/login/logoyk.svg') }}" alt="Logo" class="w-64 mx-auto">
                </div>

                <!-- Mostrar errores -->
                @if(session('error'))
                    <div class="mb-4 text-red-600 text-sm text-center">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 text-red-600 text-sm">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Formulario -->
                <form method="POST" action="{{ url('/login') }}">
                    @csrf

                    <!-- Login Input -->
                    <div class="mb-6">
                        <label for="login" class="block text-sm font-medium text-gray-700 mb-1 pl-1">Usuario</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-green-700">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </span>
                            <input id="login" name="login" type="text" placeholder="Usuario" required autofocus
                                   class="pl-10 w-full px-4 py-3 bg-gray-50 border border-gray-200 text-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-700 focus:border-transparent hover:border-gray-300"
                                   value="{{ old('login') }}">
                        </div>
                    </div>

                    <!-- Clave Input -->
                    <div class="mb-6">
                        <label for="clave" class="block text-sm font-medium text-gray-700 mb-1 pl-1">Clave</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-blue-900">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </span>
                            <input id="clave" name="clave" type="password" placeholder="••••••••" required
                                   class="pl-10 w-full px-4 py-3 bg-gray-50 border border-gray-200 text-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-900 focus:border-transparent hover:border-gray-300">
                        </div>
                    </div>

                    <!-- Remember me -->
                    <div class="flex items-center justify-between mb-6">
                        <label class="flex items-center text-sm text-gray-600">
                            <input type="checkbox" name="remember" class="mr-2 rounded border-gray-300 text-green-700 focus:ring-green-700">
                            Recordarme
                        </label>
                    </div>

                    <!-- Submit Button -->
                   <button type="submit" onclick="this.disabled=true; this.form.submit();"
                            class="w-full bg-gradient-to-r from-blue-900 to-green-700 text-white font-semibold py-3 rounded-lg shadow-md hover:from-green-700 hover:to-blue-900 transition">
                        Iniciar Sesión
                    </button>
                </form>
            </div>

            <div class="h-2 bg-gradient-to-r from-green-700 to-blue-900"></div>
        </div>
    </div>

</body>
</html>
