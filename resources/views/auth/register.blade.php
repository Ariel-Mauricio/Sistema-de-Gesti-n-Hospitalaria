<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Registro Mejorado</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"></link>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>
<body class="bg-blue-100 flex justify-center items-center min-h-screen">

    <div class="bg-white p-8 rounded-lg shadow-lg max-w-4xl w-full animate-slideIn">
        <!-- Encabezado -->
        <div class="text-center mb-6 text-blue-600">
            <h2 class="text-2xl font-semibold">Registro</h2>
            <p>Crea tu cuenta fácilmente</p>
        </div>

        <!-- Formulario de Registro -->
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- División en dos columnas -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Primera columna -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Información Personal</h4>
                    <!-- Nombre -->
                    <div class="mb-4">
                        <label for="name" class="block text-gray-700">Nombre</label>
                        <input id="name" type="text" name="name" class="form-control bg-green-100 rounded-lg border-none focus:ring-2 focus:ring-blue-500 w-full p-3" value="{{ old('name') }}" required autofocus autocomplete="name">
                        <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-500" />
                        @if ($errors->has('name'))
                            <p class="text-red-500 text-sm mt-1">{{ $errors->first('name') }}</p>
                        @endif
                    </div>

                    <!-- Email -->
                    <div class="mb-4">
                        <label for="email" class="block text-gray-700">Correo Electrónico</label>
                        <input id="email" type="email" name="email" class="form-control bg-green-100 rounded-lg border-none focus:ring-2 focus:ring-blue-500 w-full p-3" value="{{ old('email') }}" required autocomplete="username">
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500" />
                        @if ($errors->has('email'))
                            <p class="text-red-500 text-sm mt-1">{{ $errors->first('email') }}</p>
                        @endif
                    </div>

                    <!-- Nombre del médico -->
                    <div class="mb-4">
                        <label for="doctor" class="block text-gray-700">Nombre del Médico</label>
                        <select id="doctor" name="doctor" class="form-select bg-green-100 rounded-lg border-none focus:ring-2 focus:ring-blue-500 w-full p-3" required>
                            <option value="">Seleccione un médico</option>
                            @foreach ($doctors as $doctor)
                                <option value="{{ $doctor->id }}">
                                    {{ $doctor->id }} - {{ $doctor->name }}
                                </option>
                            @endforeach
                        </select>
                        @if ($errors->has('doctor'))
                            <p class="text-red-500 text-sm mt-1">{{ $errors->first('doctor') }}</p>
                        @endif
                    </div>

                    <!-- Código de Doctor -->
                    <div class="mb-4">
                        <label for="codigo" class="block text-gray-700">Código de Doctor</label>
                        <input type="text" id="codigo" name="codigo" class="form-control bg-green-100 rounded-lg border-none focus:ring-2 focus:ring-blue-500 w-full p-3" required>
                        <a href="https://wa.me/?text=Hola,%20necesito%20el%20código%20de%20doctor" target="_blank" class="text-blue-600 text-sm hover:text-blue-800">Solicitar código por WhatsApp</a>
                        @if ($errors->has('codigo'))
                            <p class="text-red-500 text-sm mt-1">{{ $errors->first('codigo') }}</p>
                        @endif
                    </div>
                </div>

                <!-- Segunda columna -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Seguridad de Cuenta</h4>
                    <!-- Contraseña -->
                    <div class="mb-4">
                        <label for="password" class="block text-gray-700">Contraseña</label>
                        <input id="password" type="password" name="password" class="form-control bg-green-100 rounded-lg border-none focus:ring-2 focus:ring-blue-500 w-full p-3" required autocomplete="new-password">
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500" />
                        @if ($errors->has('password'))
                            <p class="text-red-500 text-sm mt-1">{{ $errors->first('password') }}</p>
                        @endif
                    </div>

                    <!-- Confirmar Contraseña -->
                    <div class="mb-4">
                        <label for="password_confirmation" class="block text-gray-700">Confirmar Contraseña</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" class="form-control bg-green-100 rounded-lg border-none focus:ring-2 focus:ring-blue-500 w-full p-3" required autocomplete="new-password">
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-500" />
                        @if ($errors->has('password_confirmation'))
                            <p class="text-red-500 text-sm mt-1">{{ $errors->first('password_confirmation') }}</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Botón Registrar -->
            <div class="flex justify-between items-center mt-6">
                <a href="{{ route('login') }}" class="text-blue-600 text-sm hover:text-blue-800">¿Ya estás registrado?</a>
                <button type="submit" class="btn btn-primary bg-blue-600 text-white py-2 px-6 rounded-full hover:bg-blue-700 transform hover:scale-105 transition-all">Registrar</button>
            </div>
        </form>
    </div>

    <script>
        // Animación de entrada
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelector('.animate-slideIn').classList.add('opacity-0', 'translate-y-12');
            setTimeout(() => {
                document.querySelector('.animate-slideIn').classList.remove('opacity-0', 'translate-y-12');
            }, 100);
        });
    </script>
</body>
</html>