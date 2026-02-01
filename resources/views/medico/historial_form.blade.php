<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario Historial Médico</title>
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
                <span class="text-xl font-bold">Formulario Historial Médico 🩺</span>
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

    <h1 class="text-3xl font-bold text-center my-6">Formulario Historial Médico</h1>

    <div class="formulario">
        <form id="historial-form" action="{{ route('historial.store', $user->id) }}" method="POST">
            @csrf
            <div id="section1" class="section active">
                <h2 class="text-2xl font-semibold mb-4 text-black">Ficha de Identificación</h2>
                <div class="nombres">
                    <label for="nombre">Nombre</label>
                    <input type="text" name="nombre" id="nombre" required>
                    <label for="apellido">Apellido</label>
                    <input type="text" name="apellido" id="apellido" required>
                    <label for="tipo_documento">Seleccione el tipo de documento</label>
                    <select name="tipo_documento" id="tipo_documento" required>
                        <option value="CI">CI</option>
                        <option value="Pasaporte">Pasaporte</option>
                    </select>
                    <label for="numero_documento">Número de documento</label>
                    <input type="text" name="numero_documento" id="numero_documento" required maxlength="10">
                    <span class="error-message" id="numero_documento_error">El número de documento debe tener 10 dígitos.</span>
                    <label for="fecha_nacimiento">Fecha de Nacimiento</label>
                    <input type="date" name="fecha_nacimiento" id="fecha_nacimiento" required>
                    <label for="sexo">Sexo</label>
                    <select name="sexo" id="sexo" required>
                        <option value="M">Masculino</option>
                        <option value="F">Femenino</option>
                    </select>
                </div>
                <div class="text-center mt-6">
                    <button type="button" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600 transition" onclick="nextSection(2)">
                        Siguiente
                    </button>
                </div>
            </div>

            <div id="section2" class="section">
                <h2 class="text-2xl font-semibold mb-4 text-black">Ficha de Identificación (Continuación)</h2>
                <div class="nombres">
                    <label for="edad">Edad</label>
                    <select name="edad" id="edad" required>
                        @for ($i = 0; $i <= 120; $i++)
                            <option value="{{ $i }}">{{ $i }}</option>
                        @endfor
                    </select>
                    <label for="ocupacion">Ocupación</label>
                    <select name="ocupacion" id="ocupacion">
                        <option value="Estudiante">Estudiante</option>
                        <option value="Empleado">Empleado</option>
                        <option value="Desempleado">Desempleado</option>
                        <option value="Jubilado">Jubilado</option>
                        <!-- Más opciones de ocupaciones -->
                    </select>
                    <label for="pais">País</label>
                    <select name="pais" id="pais" required>
                        <option value="Ecuador">Ecuador</option>
                        <option value="Colombia">Colombia</option>
                        <option value="Perú">Perú</option>
                        <!-- Más opciones de países -->
                    </select>
                    <label for="provincia">Provincia</label>
                    <select name="provincia" id="provincia" required>
                        <!-- Opciones de provincias se llenarán dinámicamente -->
                    </select>
                    <label for="domicilio">Domicilio</label>
                    <input type="text" name="domicilio" id="domicilio">
                    <label for="telefono">Teléfono</label>
                    <input type="text" name="telefono" id="telefono">
                    <label for="telefono_familiares">Teléfono Familiares</label>
                    <input type="text" name="telefono_familiares" id="telefono_familiares">
                </div>
                <div class="text-center mt-6">
                    <button type="button" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600 transition" onclick="nextSection(1)">
                        Anterior
                    </button>
                    <button type="button" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600 transition" onclick="nextSection(3)">
                        Siguiente
                    </button>
                </div>
            </div>

            <div id="section3" class="section">
                <h2 class="text-2xl font-semibold mb-4 text-black">Antecedentes Patológicos</h2>
                <div class="nombres">
                    <label for="enfermedades">Enfermedades</label>
                    <select name="enfermedades" id="enfermedades">
                        <option value="Diabetes">Diabetes</option>
                        <option value="Hipertensión">Hipertensión</option>
                        <option value="Asma">Asma</option>
                        <option value="Cáncer">Cáncer</option>
                        <option value="Enfermedad cardíaca">Enfermedad cardíaca</option>
                        <option value="Enfermedad renal">Enfermedad renal</option>
                        <option value="Enfermedad hepática">Enfermedad hepática</option>
                        <option value="Enfermedad pulmonar">Enfermedad pulmonar</option>
                        <option value="Artritis">Artritis</option>
                        <option value="Osteoporosis">Osteoporosis</option>
                        <option value="Ninguna">Nada</option>
                        <!-- Más opciones de enfermedades -->
                    </select>
                    <label for="alergias">Alergias</label>
                    <select name="alergias" id="alergias">
                        <option value="Polen">Polen</option>
                        <option value="Polvo">Polvo</option>
                        <option value="Medicamentos">Medicamentos</option>
                        <option value="Alimentos">Alimentos</option>
                        <option value="Animales">Animales</option>
                        <option value="Picaduras de insectos">Picaduras de insectos</option>
                        <option value="Ninguno">Nada</option>
                        <!-- Más opciones de alergias -->
                    </select>
                    <label for="cirugias">Cirugías</label>
                    <input type="text" name="cirugias" id="cirugias">
                    <label for="traumatismos">Traumatismos</label>
                    <input type="text" name="traumatismos" id="traumatismos">
                    <label for="medicamentos">Medicamentos</label>
                    <input type="text" name="medicamentos" id="medicamentos">
                </div>
                <div class="text-center mt-6">
                    <button type="button" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600 transition" onclick="nextSection(2)">
                        Anterior
                    </button>
                    <button type="button" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600 transition" onclick="nextSection(4)">
                        Siguiente
                    </button>
                </div>
            </div>

            <div id="section4" class="section">
                <h2 class="text-2xl font-semibold mb-4 text-black">Antecedentes No Patológicos</h2>
                <div class="nombres">
                    <label for="tabaquismo">Tabaquismo</label>
                    <select name="tabaquismo" id="tabaquismo">
                        <option value="Sí">Sí</option>
                        <option value="No">No</option>
                    </select>
                    <label for="alcoholismo">Alcoholismo</label>
                    <select name="alcoholismo" id="alcoholismo">
                        <option value="Sí">Sí</option>
                        <option value="No">No</option>
                    </select>
                    <label for="toxicomanias">Toxicomanías</label>
                    <select name="toxicomanias" id="toxicomanias">
                        <option value="Sí">Sí</option>
                        <option value="No">No</option>
                    </select>
                    <label for="actividad_fisica">Actividad Física</label>
                    <input type="text" name="actividad_fisica" id="actividad_fisica">
                    <label for="alimentacion">Alimentación</label>
                    <select name="alimentacion" id="alimentacion">
                        <option value="Balanceada">Balanceada</option>
                        <option value="Vegetariana">Vegetariana</option>
                        <option value="Vegana">Vegana</option>
                        <option value="Alta en proteínas">Alta en proteínas</option>
                        <option value="Baja en carbohidratos">Baja en carbohidratos</option>
                        <!-- Más opciones de alimentación -->
                    </select>
                </div>
                <div class="text-center mt-6">
                    <button type="button" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600 transition" onclick="nextSection(3)">
                        Anterior
                    </button>
                    <button type="button" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600 transition" onclick="nextSection(5)">
                        Siguiente
                    </button>
                </div>
            </div>

            <div id="section5" class="section">
                <h2 class="text-2xl font-semibold mb-4 text-black">Antecedentes Familiares</h2>
                <div class="nombres">
                    <label for="padre">Padre</label>
                    <select name="padre" id="padre">
                        <option value="Vivo">Vivo</option>
                        <option value="Fallecido">Fallecido</option>
                    </select>
                    <label for="madre">Madre</label>
                    <select name="madre" id="madre">
                        <option value="Vivo">Vivo</option>
                        <option value="Fallecido">Fallecido</option>
                    </select>
                    <label for="hermanos">Hermanos</label>
                    <select name="hermanos" id="hermanos">
                        @for ($i = 0; $i <= 10; $i++)
                            <option value="{{ $i }}">{{ $i }}</option>
                        @endfor
                    </select>
                    <label for="abuelos">Abuelos</label>
                    <input type="text" name="abuelos" id="abuelos">
                    <label for="otros">Otros</label>
                    <input type="text" name="otros" id="otros">
                </div>
                <div class="text-center mt-6">
                    <button type="button" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600 transition" onclick="nextSection(4)">
                        Anterior
                    </button>
                    <button type="button" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600 transition" onclick="nextSection(6)">
                        Siguiente
                    </button>
                </div>
            </div>

            <div id="section6" class="section">
                <h2 class="text-2xl font-semibold mb-4 text-black">Signos Vitales</h2>
                <div class="nombres">
                    <label for="peso">Peso (kg)</label>
                    <select name="peso" id="peso">
                        @for ($i = 2; $i <= 250; $i++)
                            <option value="{{ $i }}">{{ $i }} kg</option>
                        @endfor
                    </select>
                    <label for="altura">Altura (cm)</label>
                    <select name="altura" id="altura">
                        @for ($i = 40 ; $i <= 250; $i++)
                            <option value="{{ $i }}">{{ $i }} cm</option>
                        @endfor
                    </select>
                    <label for="presion_sistolica">Presión Arterial Sistólica (mmHg)</label>
                    <select name="presion_sistolica" id="presion_sistolica">
                        @for ($i = 0; $i <= 300; $i++)
                            <option value="{{ $i }}">{{ $i }} mmHg</option>
                        @endfor
                    </select>
                    <label for="presion_diastolica">Presión Arterial Diastólica (mmHg)</label>
                    <select name="presion_diastolica" id="presion_diastolica">
                        @for ($i = 0; $i <= 200; $i++)
                            <option value="{{ $i }}">{{ $i }} mmHg</option>
                        @endfor
                    </select>
                    <label for="frecuencia_cardiaca">Frecuencia Cardíaca (bpm)</label>
                    <select name="frecuencia_cardiaca" id="frecuencia_cardiaca">
                        @for ($i = 0; $i <= 200; $i++)
                            <option value="{{ $i }}">{{ $i }} bpm</option>
                        @endfor
                    </select>
                    <label for="frecuencia_respiratoria">Frecuencia Respiratoria (rpm)</label>
                    <select name="frecuencia_respiratoria" id="frecuencia_respiratoria">
                        @for ($i = 0; $i <= 60; $i++)
                            <option value="{{ $i }}">{{ $i }} rpm</option>
                        @endfor
                    </select>
                    <label for="temperatura">Temperatura (°C)</label>
                    <select name="temperatura" id="temperatura">
                        @for ($i = 30; $i <= 45; $i += 0.1)
                            <option value="{{ number_format($i, 1) }}">{{ number_format($i, 1) }} °C</option>
                        @endfor
                    </select>
                </div>
                <div class="text-center mt-6">
                    <button type="button" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600 transition" onclick="nextSection(5)">
                        Anterior
                    </button>
                    <button type="submit" class="bg-green-500 text-white px-6 py-2 rounded hover:bg-green-600 transition">
                        Guardar Historial
                    </button>
                </div>
            </div>
        </form>
    </div>
    

    <script>
        function nextSection(section) {
            document.querySelectorAll('.section').forEach((el) => el.classList.remove('active'));
            document.getElementById('section' + section).classList.add('active');
        }

        document.getElementById('historial-form').addEventListener('submit', function(event) {
            const peso = document.getElementById('peso').value;
            const altura = document.getElementById('altura').value;
            const presionSistolica = document.getElementById('presion_sistolica').value;
            const presionDiastolica = document.getElementById('presion_diastolica').value;
            const frecuenciaCardiaca = document.getElementById('frecuencia_cardiaca').value;
            const frecuenciaRespiratoria = document.getElementById('frecuencia_respiratoria').value;
            const temperatura = document.getElementById('temperatura').value;
            const numeroDocumento = document.getElementById('numero_documento').value;
            const telefono = document.getElementById('telefono').value;
            const telefonoFamiliares = document.getElementById('telefono_familiares').value;

            let valid = true;

            if (numeroDocumento.length !== 10) {
                document.getElementById('numero_documento_error').style.display = 'block';
                valid = false;
            } else {
                document.getElementById('numero_documento_error').style.display = 'none';
            }

            if (peso > 300 || peso < 0) {
                alert('El peso debe estar entre 0 y 300 kg.');
                valid = false;
            }

            if (altura > 250 || altura < 0) {
                alert('La altura debe estar entre 0 y 250 cm.');
                valid = false;
            }

            if (presionSistolica > 300 || presionSistolica < 0) {
                alert('La presión arterial sistólica debe estar entre 0 y 300 mmHg.');
                valid = false;
            }

            if (presionDiastolica > 200 || presionDiastolica < 0) {
                alert('La presión arterial diastólica debe estar entre 0 y 200 mmHg.');
                valid = false;
            }

            if (frecuenciaCardiaca > 200 || frecuenciaCardiaca < 0) {
                alert('La frecuencia cardíaca debe estar entre 0 y 200 bpm.');
                valid = false;
            }

            if (frecuenciaRespiratoria > 60 || frecuenciaRespiratoria < 0) {
                alert('La frecuencia respiratoria debe estar entre 0 y 60 rpm.');
                valid = false;
            }

            if (temperatura > 45 || temperatura < 30) {
                alert('La temperatura debe estar entre 30 y 45 °C.');
                valid = false;
            }

            // Validación de teléfono
            const telefonoRegex = /^\d+$/;
            if (!telefonoRegex.test(telefono)) {
                alert('El teléfono solo debe contener números.');
                valid = false;
            }

            if (!telefonoRegex.test(telefonoFamiliares)) {
                alert('El teléfono de familiares solo debe contener números.');
                valid = false;
            }

            // Mostrar mensaje de éxito si el formulario es válido
            if (valid) {
                alert('Formulario guardado con éxito.');
            }

            if (!valid) {
                event.preventDefault();
            }
        });

        const provincesByCountry = {
            Ecuador: ["Azuay", "Bolívar", "Cañar", "Carchi", "Chimborazo", "Cotopaxi", "El Oro", "Esmeraldas", "Galápagos", "Guayas", "Imbabura", "Loja", "Los Ríos", "Manabí", "Morona Santiago", "Napo", "Orellana", "Pastaza", "Pichincha", "Santa Elena", "Santo Domingo de los Tsáchilas", "Sucumbíos", "Tungurahua", "Zamora Chinchipe"],
            Colombia: ["Amazonas", "Antioquia", "Arauca", "Atlántico", "Bolívar", "Boyacá", "Caldas", "Caquetá", "Casanare", "Cauca", "Cesar", "Chocó", "Córdoba", "Cundinamarca", "Guainía", "Guaviare", "Huila", "La Guajira", "Magdalena", "Meta", "Nariño", "Norte de Santander", "Putumayo", "Quindío", "Risaralda", "San Andrés y Providencia", "Santander", "Sucre", "Tolima", "Valle del Cauca", "Vaupés", "Vichada"],
            Perú: ["Amazonas", "Áncash", "Apurímac", "Arequipa", "Ayacucho", "Cajamarca", "Callao", "Cusco", "Huancavelica", "Huánuco", "Ica", "Junín", "La Libertad", "Lambayeque", "Lima", "Loreto", "Madre de Dios", "Moquegua", "Pasco", "Piura", "Puno", "San Martín", "Tacna", "Tumbes", "Ucayali"]
        };

        document.getElementById('pais').addEventListener('change', function() {
            const country = this.value;
            const provinces = provincesByCountry[country] || [];
            const provinceSelect = document.getElementById('provincia');

            provinceSelect.innerHTML = '';
            provinces.forEach(function(province) {
                const option = document.createElement('option');
                option.value = province;
                option.textContent = province;
                provinceSelect.appendChild(option);
            });
        });
    </script>
</body>
</html>