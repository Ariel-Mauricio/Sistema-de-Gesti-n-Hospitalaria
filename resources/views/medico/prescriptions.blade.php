<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recetas Médicas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"></link>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
        }
    </style>
</head>
<body class="bg-blue-50">
    <div class="bg-blue-900 text-white p-4">
        <div class="container mx-auto flex justify-between items-center">
            <a href="{{ route('medico.dashboard') }}" class="hover:text-gray-300 font-bold"><i class="fas fa-arrow-left"></i> Regresar</a>
            <a href="{{ route('logout') }}" class="hover:text-gray-300 font-bold"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
        </div>
    </div>
    <div class="container mx-auto p-6">
    <h1 class="text-3xl font-bold text-blue-800 mb-6">Recetas Médicas de {{ $user->nombre }} {{ $user->apellido }}</h1>

    @foreach ($prescriptions as $prescription)
        <div class="bg-white p-4 mb-4 rounded-lg shadow-lg">
            <h2 class="text-xl font-semibold text-blue-700 mb-2">Fecha: {{ $prescription->date }}</h2>
            <p class="mb-2"><strong>Medicamento:</strong> {{ $prescription->medication }}</p>
            <p class="mb-2"><strong>Descripción:</strong> {{ $prescription->description }}</p>
            <p class="mb-2"><strong>Pasos a Seguir:</strong> {{ $prescription->steps_to_follow }}</p>

            <div class="flex space-x-4 mt-4">
                
                

                <!-- Botón Eliminar -->
                <form action="{{ route('prescripciones.destroy', $prescription->id) }}" method="POST" 
                      onsubmit="return confirm('¿Estás seguro de que deseas eliminar esta prescripción?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">
                        <i class="fas fa-trash"></i> Eliminar
                    </button>
                </form>
            </div>
        </div>
    @endforeach
</div>

</body>
</html>