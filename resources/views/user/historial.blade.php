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
<body class="bg-gradient-to-r from-blue-900 via-blue-800 to-blue-700 min-h-screen flex flex-col text-white">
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

    <div class="container mx-auto p-4">
        @if($historial)
            <div class="bg-white rounded-lg shadow-lg p-6 mb-6 border-2 border-blue-800 text-gray-800">
                <h5 class="text-2xl font-bold text-blue-800 mb-4">Información General</h5>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold">Nombre</label>
                        <p>{{ $historial->nombre ?? 'No especificado' }}</p>
                    </div>
                    <div>
                        <label class="block font-bold">Apellido</label>
                        <p>{{ $historial->apellido ?? 'No especificado' }}</p>
                    </div>
                    <div>
                        <label class="block font-bold">Tipo de Documento</label>
                        <p>{{ $historial->tipo_documento ?? 'No especificado' }}</p>
                    </div>
                    <div>
                        <label class="block font-bold">Número de Documento</label>
                        <p>{{ $historial->numero_documento ?? 'No especificado' }}</p>
                    </div>
                    <div>
                        <label class="block font-bold">Fecha de Nacimiento</label>
                        <p>{{ $historial->fecha_nacimiento ?? 'No especificado' }}</p>
                    </div>
                    <div>
                        <label class="block font-bold">Sexo</label>
                        <p>{{ $historial->sexo ?? 'No especificado' }}</p>
                    </div>
                    <div>
                        <label class="block font-bold">Edad</label>
                        <p>{{ $historial->edad ?? 'No especificado' }}</p>
                    </div>
                </div>

                <h5 class="text-2xl font-bold text-blue-800 mt-6 mb-4">Información General (Continuación)</h5>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold">Ocupación</label>
                        <p>{{ $historial->ocupacion ?? 'No especificado' }}</p>
                    </div>
                    <div>
                        <label class="block font-bold">País</label>
                        <p>{{ $historial->pais ?? 'No especificado' }}</p>
                    </div>
                    <div>
                        <label class="block font-bold">Provincia</label>
                        <p>{{ $historial->provincia ?? 'No especificado' }}</p>
                    </div>
                    <div>
                        <label class="block font-bold">Domicilio</label>
                        <p>{{ $historial->domicilio ?? 'No especificado' }}</p>
                    </div>
                    <div>
                        <label class="block font-bold">Teléfono</label>
                        <p>{{ $historial->telefono ?? 'No especificado' }}</p>
                    </div>
                    <div>
                        <label class="block font-bold">Teléfono Familiares</label>
                        <p>{{ $historial->telefono_familiares ?? 'No especificado' }}</p>
                    </div>
                </div>

                <h5 class="text-2xl font-bold text-blue-800 mt-6 mb-4">Antecedentes Médicos</h5>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold">Enfermedades</label>
                        <p>{{ $historial->enfermedades ?? 'No especificado' }}</p>
                    </div>
                    <div>
                        <label class="block font-bold">Alergias</label>
                        <p>{{ $historial->alergias ?? 'No especificado' }}</p>
                    </div>
                    <div>
                        <label class="block font-bold">Cirugías</label>
                        <p>{{ $historial->cirugias ?? 'No especificado' }}</p>
                    </div>
                    <div>
                        <label class="block font-bold">Traumatismos</label>
                        <p>{{ $historial->traumatismos ?? 'No especificado' }}</p>
                    </div>
                    <div>
                        <label class="block font-bold">Medicamentos</label>
                        <p>{{ $historial->medicamentos ?? 'No especificado' }}</p>
                    </div>
                </div>

                <h5 class="text-2xl font-bold text-blue-800 mt-6 mb-4">Hábitos y Estilo de Vida</h5>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold">Tabaquismo</label>
                        <p>{{ $historial->tabaquismo ?? 'No especificado' }}</p>
                    </div>
                    <div>
                        <label class="block font-bold">Alcoholismo</label>
                        <p>{{ $historial->alcoholismo ?? 'No especificado' }}</p>
                    </div>
                    <div>
                        <label class="block font-bold">Toxicomanías</label>
                        <p>{{ $historial->toxicomanias ?? 'No especificado' }}</p>
                    </div>
                    <div>
                        <label class="block font-bold">Actividad Física</label>
                        <p>{{ $historial->actividad_fisica ?? 'No especificado' }}</p>
                    </div>
                    <div>
                        <label class="block font-bold">Alimentación</label>
                        <p>{{ $historial->alimentacion ?? 'No especificado' }}</p>
                    </div>
                </div>

                <h5 class="text-2xl font-bold text-blue-800 mt-6 mb-4">Antecedentes Familiares</h5>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold">Padre</label>
                        <p>{{ $historial->padre ?? 'No especificado' }}</p>
                    </div>
                    <div>
                        <label class="block font-bold">Madre</label>
                        <p>{{ $historial->madre ?? 'No especificado' }}</p>
                    </div>
                    <div>
                        <label class="block font-bold">Hermanos</label>
                        <p>{{ $historial->hermanos ?? 'No especificado' }}</p>
                    </div>
                    <div>
                        <label class="block font-bold">Abuelos</label>
                        <p>{{ $historial->abuelos ?? 'No especificado' }}</p>
                    </div>
                    <div>
                        <label class="block font-bold">Otros</label>
                        <p>{{ $historial->otros ?? 'No especificado' }}</p>
                    </div>
                </div>

                <h5 class="text-2xl font-bold text-blue-800 mt-6 mb-4">Signos Vitales</h5>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold">Peso</label>
                        <p>{{ $historial->peso ?? 'No especificado' }} kg</p>
                    </div>
                    <div>
                        <label class="block font-bold">Altura</label>
                        <p>{{ $historial->altura ?? 'No especificado' }} cm</p>
                    </div>
                    <div>
                        <label class="block font-bold">Presión Sistólica</label>
                        <p>{{ $historial->presion_sistolica ?? 'No especificado' }} mmHg</p>
                    </div>
                    <div>
                        <label class="block font-bold">Presión Diastólica</label>
                        <p>{{ $historial->presion_diastolica ?? 'No especificado' }} mmHg</p>
                    </div>
                    <div>
                        <label class="block font-bold">Frecuencia Cardíaca</label>
                        <p>{{ $historial->frecuencia_cardiaca ?? 'No especificado' }} bpm</p>
                    </div>
                    <div>
                        <label class="block font-bold">Frecuencia Respiratoria</label>
                        <p>{{ $historial->frecuencia_respiratoria ?? 'No especificado' }} rpm</p>
                    </div>
                    <div>
                        <label class="block font-bold">Temperatura</label>
                        <p>{{ $historial->temperatura ?? 'No especificado' }} °C</p>
                    </div>
                </div>
            </div>
        @else
            <div class="bg-red-600 text-white p-4 rounded-lg mb-6">
                No se encontró un historial clínico para este usuario.
            </div>
        @endif
    </div>
</body>
</html>