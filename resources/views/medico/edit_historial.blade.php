<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Historial Clínico</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet"/>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        html, body {
            height: 100%;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        .formulario form {
            background: #ffffff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }
        .nombres input, .nombres select, .nombres textarea {
            background-color: #f7fafc;
            border: 1px solid #cbd5e0;
            color: #2d3748;
            padding: 10px;
            width: 100%;
        }
        .nombres label {
            color: #2d3748;
            padding: 10px;
            width: 100%;
        }
        .nombres input:focus, .nombres select:focus, .nombres textarea:focus {
            border-color: #63b3ed;
            outline: none;
            box-shadow: 0 0 5px rgba(99, 179, 237, 0.5);
        }
        button {
            transition: transform 0.2s ease-in-out;
        }
        button:hover {
            transform: scale(1.05);
        }
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #1a202c;
            color: #2d3748;
        }
        .formulario {
            display: flex;
            justify-content: center;
            padding: 20px;
        }
        .formulario form {
            background: #ffffff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 800px;
        }
        .nombres {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        .nombres label {
            font-weight: bold;
            background-color: #f7fafc;
        }
        .section {
            display: none;
        }
        .section.active {
            display: block;
        }
        @media (max-width: 768px) {
            .nombres {
                grid-template-columns: 1fr;
            }
        }
        .error-message {
            color: red;
            font-size: 0.875rem;
            display: none;
        }
    </style>
</head>
<body class="bg-gradient-to-r from-blue-900 via-blue-800 to-blue-700 min-h-screen flex flex-col text-white">
    <!-- Navbar -->
    <nav class="bg-blue-900 text-white p-4 shadow-lg">
        <div class="container mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <i class="fas fa-user-md text-xl"></i>
                <span class="text-xl font-bold">Editar Historial Clínico 🩺</span>
            </div>



            
            <div class="flex items-center space-x-4">
                <a href="{{ route('medico.dashboard') }}" class="hover:text-gray-300 font-bold"><i class="fas fa-arrow-left"></i> Regresar</a>
                <form action="{{ route('logout') }}" class="inline" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas cerrar sesión?')">
                    @csrf
                    <button class="hover:text-gray-300 font-bold" type="submit"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</button>
                </form>
            </div>
        </div>
    </nav>

    <h1 class="text-3xl font-bold text-center my-6">Editar Historial Clínico de {{ $user->nombre }} {{ $user->apellido }}</h1>

    <div class="formulario">
        <form action="{{ route('historial.update', $user->id) }}" method="POST">
            @csrf
            @method('PATCH')

            <!-- Información General -->
            <div class="nombres">
                <label for="nombre">Nombre</label>
                <input type="text" name="nombre" id="nombre" value="{{ old('nombre', $historial->nombre) }}">
                <label for="apellido">Apellido</label>
                <input type="text" name="apellido" id="apellido" value="{{ old('apellido', $historial->apellido) }}">
                <label for="tipo_documento">Tipo de Documento</label>
                <input type="text" name="tipo_documento" id="tipo_documento" value="{{ old('tipo_documento', $historial->tipo_documento) }}">
                <label for="numero_documento">Número de Documento</label>
                <input type="text" name="numero_documento" id="numero_documento" value="{{ old('numero_documento', $historial->numero_documento) }}">
                <label for="fecha_nacimiento">Fecha de Nacimiento</label>
                <input type="date" name="fecha_nacimiento" id="fecha_nacimiento" value="{{ old('fecha_nacimiento', $historial->fecha_nacimiento) }}">
                <label for="sexo">Sexo</label>
                <input type="text" name="sexo" id="sexo" value="{{ old('sexo', $historial->sexo) }}">
                <label for="edad">Edad</label>
                <input type="text" name="edad" id="edad" value="{{ old('edad', $historial->edad) }}">
                <label for="ocupacion">Ocupación</label>
                <input type="text" name="ocupacion" id="ocupacion" value="{{ old('ocupacion', $historial->ocupacion) }}">
                <label for="pais">Pais</label>
                <input type="text" name="pais" id="pais" value="{{ old('pais', $historial->pais) }}">
                <label for="provincia">Provincia</label>
                <input type="text" name="provincia" id="provincia" value="{{ old('provincia', $historial->provincia) }}">
                <label for="telefono">Teléfono</label>
                <input type="text" name="telefono" id="telefono" value="{{ old('telefono', $historial->telefono) }}">
                <label for="telefono_familiares">Teléfono Familiares</label>
                <input type="text" name="telefono_familiares" id="telefono_familiares" value="{{ old('telefono_familiares', $historial->telefono_familiares) }}">
                <label for="enfermedades">Enfermedades</label>
                <textarea name="enfermedades" id="enfermedades">{{ old('enfermedades', $historial->enfermedades) }}</textarea>
                <label for="alergias">Alergias</label>
                <textarea name="alergias" id="alergias">{{ old('alergias', $historial->alergias) }}</textarea>
                <label for="cirugias">Cirugías</label>
                <textarea name="cirugias" id="cirugias">{{ old('cirugias', $historial->cirugias) }}</textarea>
                <label for="traumatismos">Traumatismos</label>
                <textarea name="traumatismos" id="traumatismos">{{ old('traumatismos', $historial->traumatismos) }}</textarea>
                <label for="medicamentos">Medicamentos</label>
                <textarea name="medicamentos" id="medicamentos">{{ old('medicamentos', $historial->medicamentos) }}</textarea>
                <label for="tabaquismo">Tabaquismo</label>
                <input type="text" name="tabaquismo" id="tabaquismo" value="{{ old('tabaquismo', $historial->tabaquismo) }}">
                <label for="alcoholismo">Alcoholismo</label>
                <input type="text" name="alcoholismo" id="alcoholismo" value="{{ old('alcoholismo', $historial->alcoholismo) }}">
                <label for="toxicomanias">Toxicomanías</label>
                <input type="text" name="toxicomanias" id="toxicomanias" value="{{ old('toxicomanias', $historial->toxicomanias) }}">
                <label for="padre">Padre</label>
                <input type="text" name="padre" id="padre" value="{{ old('padre', $historial->padre) }}">
                <label for="madre">Madre</label>
                <input type="text" name="madre" id="madre" value="{{ old('madre', $historial->madre) }}">
                <label for="hermanos">Hermanos</label>
                <input type="text" name="hermanos" id="hermanos" value="{{ old('hermanos', $historial->hermanos) }}">
                <label for="abuelos">Abuelos</label>
                <input type="text" name="abuelos" id="abuelos" value="{{ old('abuelos', $historial->abuelos) }}">
                <label for="otros">Otros Familiares</label>
                <input type="text" name="otros" id="otros" value="{{ old('otros', $historial->otros) }}">
                <label for="peso">Peso</label>
                <input type="number" step="0.01" name="peso" id="peso" value="{{ old('peso', $historial->peso) }}">
                <label for="altura">Altura</label>
                <input type="number" step="0.01" name="altura" id="altura" value="{{ old('altura', $historial->altura) }}">
                <label for="presion_sistolica">Presión Sistólica</label>
                <input type="number" name="presion_sistolica" id="presion_sistolica" value="{{ old('presion_sistolica', $historial->presion_sistolica) }}">
                <label for="presion_diastolica">Presión Diastólica</label>
                <input type="number" name="presion_diastolica" id="presion_diastolica" value="{{ old('presion_diastolica', $historial->presion_diastolica) }}">
                <label for="frecuencia_cardiaca">Frecuencia Cardiaca</label>
                <input type="number" name="frecuencia_cardiaca" id="frecuencia_cardiaca" value="{{ old('frecuencia_cardiaca', $historial->frecuencia_cardiaca) }}">
                <label for="frecuencia_respiratoria">Frecuencia Respiratoria</label>
                <input type="number" name="frecuencia_respiratoria" id="frecuencia_respiratoria" value="{{ old('frecuencia_respiratoria', $historial->frecuencia_respiratoria) }}">
                <label for="temperatura">Temperatura</label>
                <input type="number" step="0.01" name="temperatura" id="temperatura" value="{{ old('temperatura', $historial->temperatura) }}">
            </div>

            <div class="text-center mt-6">
                <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600 transition">
                    Guardar Cambios
                </button>
            </div>
        </form>
    </div>
</body>
</html>