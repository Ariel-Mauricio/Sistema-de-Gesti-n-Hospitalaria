<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial Clínico</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet"/>
    <style>
        body {
            font-family: 'Roboto', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col text-gray-800">
    <!-- Navbar -->
    <nav class="bg-blue-900 text-white p-4 shadow-lg">
        <div class="container mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <a href="{{ url()->previous() }}" class="hover:text-gray-300 font-bold"><i class="fas fa-arrow-left"></i> Regresar</a>
                <i class="fas fa-user-md text-xl"></i>
                <span class="text-xl font-bold">Historial Clínico 🩺</span>
            </div>
            <div class="flex items-center space-x-4">
                <form action="{{ route('logout') }}" class="inline" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas cerrar sesión?')">
                    @csrf
                    <button class="hover:text-gray-300 font-bold" type="submit"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Search Bar -->
    <div class="container mx-auto p-6">
        

        <h1 class="text-3xl font-bold text-center mb-6">Historial Clínico de {{ $user->nombre }} {{ $user->apellido }}</h1>

        @if($historial)
            <div class="bg-blue-900 text-white rounded-lg shadow-lg p-6 mb-6">
                <h2 class="text-2xl font-bold mb-4">Información General</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-blue-800 p-4 rounded-lg shadow-md">
                        <label class="block font-bold">Nombre</label>
                        <p class="text-lg">{{ $historial->nombre ?? 'No especificado' }}</p>
                    </div>
                    <div class="bg-blue-800 p-4 rounded-lg shadow-md">
                        <label class="block font-bold">Apellido</label>
                        <p class="text-lg">{{ $historial->apellido ?? 'No especificado' }}</p>
                    </div>
                    <div class="bg-blue-800 p-4 rounded-lg shadow-md">
                        <label class="block font-bold">Tipo de Documento</label>
                        <p class="text-lg">{{ $historial->tipo_documento ?? 'No especificado' }}</p>
                    </div>
                    <div class="bg-blue-800 p-4 rounded-lg shadow-md">
                        <label class="block font-bold">Número de Documento</label>
                        <p class="text-lg">{{ $historial->numero_documento ?? 'No especificado' }}</p>
                    </div>
                    <div class="bg-blue-800 p-4 rounded-lg shadow-md">
                        <label class="block font-bold">Fecha de Nacimiento</label>
                        <p class="text-lg">{{ $historial->fecha_nacimiento ?? 'No especificado' }}</p>
                    </div>
                    <div class="bg-blue-800 p-4 rounded-lg shadow-md">
                        <label class="block font-bold">Sexo</label>
                        <p class="text-lg">{{ $historial->sexo ?? 'No especificado' }}</p>
                    </div>
                    <div class="bg-blue-800 p-4 rounded-lg shadow-md">
                        <label class="block font-bold">Edad</label>
                        <p class="text-lg">{{ $historial->edad ?? 'No especificado' }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-blue-900 text-white rounded-lg shadow-lg p-6 mb-6">
                <h2 class="text-2xl font-bold mb-4">Información General (Continuación)</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-blue-800 p-4 rounded-lg shadow-md">
                        <label class="block font-bold">Ocupación</label>
                        <p class="text-lg">{{ $historial->ocupacion ?? 'No especificado' }}</p>
                    </div>
                    <div class="bg-blue-800 p-4 rounded-lg shadow-md">
                        <label class="block font-bold">País</label>
                        <p class="text-lg">{{ $historial->pais ?? 'No especificado' }}</p>
                    </div>
                    <div class="bg-blue-800 p-4 rounded-lg shadow-md">
                        <label class="block font-bold">Provincia</label>
                        <p class="text-lg">{{ $historial->provincia ?? 'No especificado' }}</p>
                    </div>
                    <div class="bg-blue-800 p-4 rounded-lg shadow-md">
                        <label class="block font-bold">Domicilio</label>
                        <p class="text-lg">{{ $historial->domicilio ?? 'No especificado' }}</p>
                    </div>
                    <div class="bg-blue-800 p-4 rounded-lg shadow-md">
                        <label class="block font-bold">Teléfono</label>
                        <p class="text-lg">{{ $historial->telefono ?? 'No especificado' }}</p>
                    </div>
                    <div class="bg-blue-800 p-4 rounded-lg shadow-md">
                        <label class="block font-bold">Teléfono Familiares</label>
                        <p class="text-lg">{{ $historial->telefono_familiares ?? 'No especificado' }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-blue-900 text-white rounded-lg shadow-lg p-6 mb-6">
                <h2 class="text-2xl font-bold mb-4">Antecedentes Médicos</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-blue-800 p-4 rounded-lg shadow-md">
                        <label class="block font-bold">Enfermedades</label>
                        <p class="text-lg">{{ $historial->enfermedades ?? 'No especificado' }}</p>
                    </div>
                    <div class="bg-blue-800 p-4 rounded-lg shadow-md">
                        <label class="block font-bold">Alergias</label>
                        <p class="text-lg">{{ $historial->alergias ?? 'No especificado' }}</p>
                    </div>
                    <div class="bg-blue-800 p-4 rounded-lg shadow-md">
                        <label class="block font-bold">Cirugías</label>
                        <p class="text-lg">{{ $historial->cirugias ?? 'No especificado' }}</p>
                    </div>
                    <div class="bg-blue-800 p-4 rounded-lg shadow-md">
                        <label class="block font-bold">Traumatismos</label>
                        <p class="text-lg">{{ $historial->traumatismos ?? 'No especificado' }}</p>
                    </div>
                    <div class="bg-blue-800 p-4 rounded-lg shadow-md">
                        <label class="block font-bold">Medicamentos</label>
                        <p class="text-lg">{{ $historial->medicamentos ?? 'No especificado' }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-blue-900 text-white rounded-lg shadow-lg p-6 mb-6">
                <h2 class="text-2xl font-bold mb-4">Hábitos y Estilo de Vida</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-blue-800 p-4 rounded-lg shadow-md">
                        <label class="block font-bold">Tabaquismo</label>
                        <p class="text-lg">{{ $historial->tabaquismo ?? 'No especificado' }}</p>
                    </div>
                    <div class="bg-blue-800 p-4 rounded-lg shadow-md">
                        <label class="block font-bold">Alcoholismo</label>
                        <p class="text-lg">{{ $historial->alcoholismo ?? 'No especificado' }}</p>
                    </div>
                    <div class="bg-blue-800 p-4 rounded-lg shadow-md">
                        <label class="block font-bold">Toxicomanías</label>
                        <p class="text-lg">{{ $historial->toxicomanias ?? 'No especificado' }}</p>
                    </div>
                    <div class="bg-blue-800 p-4 rounded-lg shadow-md">
                        <label class="block font-bold">Actividad Física</label>
                        <p class="text-lg">{{ $historial->actividad_fisica ?? 'No especificado' }}</p>
                    </div>
                    <div class="bg-blue-800 p-4 rounded-lg shadow-md">
                        <label class="block font-bold">Alimentación</label>
                        <p class="text-lg">{{ $historial->alimentacion ?? 'No especificado' }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-blue-900 text-white rounded-lg shadow-lg p-6 mb-6">
                <h2 class="text-2xl font-bold mb-4">Antecedentes Familiares</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-blue-800 p-4 rounded-lg shadow-md">
                        <label class="block font-bold">Padre</label>
                        <p class="text-lg">{{ $historial->padre ?? 'No especificado' }}</p>
                    </div>
                    <div class="bg-blue-800 p-4 rounded-lg shadow-md">
                        <label class="block font-bold">Madre</label>
                        <p class="text-lg">{{ $historial->madre ?? 'No especificado' }}</p>
                    </div>
                    <div class="bg-blue-800 p-4 rounded-lg shadow-md">
                        <label class="block font-bold">Hermanos</label>
                        <p class="text-lg">{{ $historial->hermanos ?? 'No especificado' }}</p>
                    </div>
                    <div class="bg-blue-800 p-4 rounded-lg shadow-md">
                        <label class="block font-bold">Abuelos</label>
                        <p class="text-lg">{{ $historial->abuelos ?? 'No especificado' }}</p>
                    </div>
                    <div class="bg-blue-800 p-4 rounded-lg shadow-md">
                        <label class="block font-bold">Otros</label>
                        <p class="text-lg">{{ $historial->otros ?? 'No especificado' }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-blue-900 text-white rounded-lg shadow-lg p-6 mb-6">
                <h2 class="text-2xl font-bold mb-4">Signos Vitales</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-blue-800 p-4 rounded-lg shadow-md">
                        <label class="block font-bold">Peso</label>
                        <p class="text-lg">{{ $historial->peso ?? 'No especificado' }} kg</p>
                    </div>
                    <div class="bg-blue-800 p-4 rounded-lg shadow-md">
                        <label class="block font-bold">Altura</label>
                        <p class="text-lg">{{ $historial->altura ?? 'No especificado' }} cm</p>
                    </div>
                    <div class="bg-blue-800 p-4 rounded-lg shadow-md">
                        <label class="block font-bold">Presión Sistólica</label>
                        <p class="text-lg">{{ $historial->presion_sistolica ?? 'No especificado' }} mmHg</p>
                    </div>
                    <div class="bg-blue-800 p-4 rounded-lg shadow-md">
                        <label class="block font-bold">Presión Diastólica</label>
                        <p class="text-lg">{{ $historial->presion_diastolica ?? 'No especificado' }} mmHg</p>
                    </div>
                    <div class="bg-blue-800 p-4 rounded-lg shadow-md">
                        <label class="block font-bold">Frecuencia Cardíaca</label>
                        <p class="text-lg">{{ $historial->frecuencia_cardiaca ?? 'No especificado' }} bpm</p>
                    </div>
                    <div class="bg-blue-800 p-4 rounded-lg shadow-md">
                        <label class="block font-bold">Frecuencia Respiratoria</label>
                        <p class="text-lg">{{ $historial->frecuencia_respiratoria ?? 'No especificado' }} rpm</p>
                    </div>
                    <div class="bg-blue-800 p-4 rounded-lg shadow-md">
                        <label class="block font-bold">Temperatura</label>
                        <p class="text-lg">{{ $historial->temperatura ?? 'No especificado' }} °C</p>
                    </div>
                </div>
            </div>
        @else
            <div class="bg-red-500 text-white p-4 rounded-lg mb-6">
                No se encontró un historial clínico para este usuario.
            </div>
        @endif
    </div>
    @if(Auth::user()->role == 'medico')
        <div class="text-center mt-6">
            <a href="{{ route('historial.edit', $user->id) }}" class="bg-yellow-500 text-white px-6 py-2 rounded hover:bg-yellow-600 transition">
                Editar Historial
            </a>
        </div>
    @endif
</body>
</html>