<html lang="es">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Panel del Usuario - Historial Clínico</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet"/>
    <style>
        body {
            font-family: 'Roboto', sans-serif;
        }
        .fade-in {
            animation: fadeIn 1s ease-in-out;
        }
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .dropdown-menu {
            display: none;
        }
        .dropdown:hover .dropdown-menu {
            display: block;
        }
    </style>
</head>
<body class="bg-gradient-to-r from-blue-900 via-blue-800 to-blue-700 min-h-screen flex flex-col text-white">
    <!-- Navbar -->
    <nav class="bg-blue-900 text-white p-4 shadow-lg">
        <div class="container mx-auto flex justify-between items-center">
            <div class="text-xl font-bold">
                <i class="fas fa-user-md mr-2"></i>
                Panel del Usuario 🩺
            </div>
            <div class="flex items-center space-x-4">
                <button class="md:hidden block text-white focus:outline-none" id="menu-toggle">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="hidden md:flex items-center space-x-4" id="menu">
                    <a class="hover:text-gray-300 transition duration-200" href="#">👤 Mi Perfil</a>
                    
                   
                    <form action="{{ route('logout') }}" class="inline" method="POST">
                        @csrf
                        <button class="bg-red-500 hover:bg-red-600 transition duration-200 text-white py-2 px-4 rounded" type="submit">
                            Cerrar Sesión 🚪
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
    </nav>
    <!-- Main content -->
    <div class="flex flex-1 flex-col md:flex-row">
        <!-- Sidebar -->
        <div class="w-full md:w-1/4 bg-blue-800 text-white p-6 fade-in md:sticky md:top-0">
            <h3 class="text-xl font-semibold mb-4">Historial Clínico 📋</h3>
            <ul class="space-y-4">
                
            <li class="flex flex-col">
    <span class="font-semibold">📅 Próxima Consulta</span>
    <span class="mt-1">
        {{ \Carbon\Carbon::parse(App\Models\Appointment::orderBy('created_at', 'desc')->first()->appointment_time ?? 'Sin asignar')->format('d/m/Y H:i') }}
    </span>
</li>
                <li class="flex flex-col">
                    <span class="font-semibold"> Medico Asignado</span>
                    <p><strong>Médico:</strong> {{ $doctor->name ?? 'Sin asignar' }}</p>
                </li>
                <li class="flex flex-col">
    <span class="font-semibold">📅 Actualizaciones</span>
    <span class="mt-1">
        {{ $appointments->where('appointment_time', '>=', now())->sortBy('appointment_time')->first()->comment ?? 'Sin asignar' }}
    </span>
</li>
            </ul>
            <div class="mt-6">
                <a href="{{ route('user.prescriptions.view') }}" 
                   class="bg-white text-blue-800 px-4 py-2 rounded-lg font-semibold hover:bg-gray-100 block text-center">
                    📜 Ver Mis Recetas
                </a>
            </div>
            <div class="mt-6">
                <a href="{{ route('user.historial.show', ['id' => $user->id]) }}" class="bg-white text-blue-800 px-4 py-2 rounded-lg font-semibold hover:bg-gray-100 block text-center">
                    📜 Ver Historial
                </a>
            </div>
        </div>
        <!-- Main Panel -->
        <div class="w-full md:w-3/4 p-6">
            <h2 class="text-3xl font-bold text-center mb-6">Panel del Usuario - Historial Clínico 📋</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-0">
                <!-- Sección de Citas -->
                <div class="bg-white text-black rounded-l-lg shadow-lg p-6 fade-in">
                    <h3 class="text-xl font-semibold mb-4">Gestión de Citas 📅</h3>
                    <div class="mb-4">
                        <h4 class="text-lg font-semibold mb-2">Próxima Cita</h4>
                        
                        
                        <p><strong>Médico:</strong> {{ $doctor->name ?? 'Sin asignar' }}</p>
                    </div>
                    <p class="mb-4">Aquí puedes agendar tu cita con tu doctor. Selecciona la fecha y hora que más te convenga.</p>
                    <form id="appointment-form" action="{{ route('user.appointments.create') }}" method="POST">
                        @csrf
                        <input name="doctor_id" type="hidden" value="{{ $doctor->id ?? '' }}"/>
                        <label class="block text-left mb-2" for="appointment_time">Selecciona Fecha y Hora:</label>
                        <input class="w-full mb-4 p-2 border rounded" name="appointment_time" required="" type="datetime-local"/>
                        <button class="w-full py-2.5 px-4 bg-blue-500 text-white rounded transition duration-200 hover:bg-blue-600" type="submit">
                            Agendar Cita
                        </button>
                    </form>
                </div>
                <!-- Información de las Citas -->
                <div class="bg-gradient-to-r from-blue-600 to-blue-500 text-white rounded-r-lg shadow-lg p-6 fade-in">
                    <h3 class="text-xl font-semibold mb-4">Información de las Citas 📅</h3>
                    <ul class="space-y-4">
                       
                    <li class="flex flex-col">
    <span class="font-semibold">📅 Próxima Consulta</span>
    <span class="mt-1">
        {{ \Carbon\Carbon::parse(App\Models\Appointment::orderBy('created_at', 'desc')->first()->appointment_time ?? 'Sin asignar')->format('d/m/Y H:i') }}
    </span>
</li>
                        <li class="flex flex-col">
                            <span class="font-semibold">👨‍⚕️ Médico Asignado</span>
                            <p><strong>Médico:</strong> {{ $doctor->name ?? 'Sin asignar' }}</p>
                        </li>
                        <li class="flex flex-col">
                            <span class="font-semibold">🏥 Especialidad</span>
                            
                            <p><strong>Médico:</strong> {{ $doctor->specialization ?? 'Sin asignar' }}</p>
                        </li>
                        <!-- HUBICACIONES
                        <li class="flex flex-col">
                            <span class="font-semibold">📍 Ubicación</span>
                            <span class="mt-1">Clínica Central</span>
                        </li>
                        -->
                    </ul>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-0 mt-12">
                <!-- Formulario para actualizar banco -->
                <div class="bg-white text-black rounded-l-lg shadow-lg p-6 fade-in">
                    <h3 class="text-2xl font-semibold text-center mb-6">Actualizar Información Bancaria 💳</h3>
                    <form action="{{ route('user.update') }}" class="max-w-lg mx-auto" enctype="multipart/form-data" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="mb-4">
                            <label class="block text-left mb-2 font-semibold" for="bank_type">Tipo de banco:</label>
                            <select class="w-full p-2 border rounded" name="bank_type" required="">
                                <option value="Pichincha">Pichincha</option>
                                <option value="Banco Guayaquil">Banco Guayaquil</option>
                                <!-- Más opciones de bancos -->
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="block text-left mb-2 font-semibold" for="comprobante">Subir comprobante:</label>
                            <input accept="image/*" class="w-full p-2 border rounded" name="comprobante" type="file"/>
                        </div>
                        <button class="w-full py-2.5 px-4 bg-blue-500 text-white rounded transition duration-200 hover:bg-blue-600" type="submit">
                            Actualizar
                        </button>
                    </form>
                </div>
                <!-- Beneficios Golden -->
                <div class="bg-gradient-to-r from-blue-600 to-blue-500 text-white rounded-r-lg shadow-lg p-6 fade-in">
                    <h3 class="text-2xl font-semibold text-center mb-6">Beneficios del Plan <span class="font-bold">Golden 🌟</span></h3>
                    <div class="space-y-6">
                        <div>
                            <h4 class="text-xl font-semibold mb-2">📞 Contacto Directo con tu Doctor</h4>
                            <p>Envía y recibe mensajes directos de tu médico asignado.</p>
                        </div>
                        <div>
                            <h4 class="text-xl font-semibold mb-2">🤖 IA Dedicada</h4>
                            <p>Beneficios exclusivos en tratamientos y diagnósticos.</p>
                        </div>
                        <div>
                            <h4 class="text-xl font-semibold mb-2">📅 Actualización Semanal</h4>
                            <p>Recibe informes detallados de tu progreso semanalmente.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.getElementById('menu-toggle').addEventListener('click', function() {
            var menu = document.getElementById('menu');
            var mobileMenu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
            mobileMenu.classList.toggle('hidden');
        });

        document.addEventListener('DOMContentLoaded', () => {
            document.getElementById('appointment-form').addEventListener('submit', function(event) {
                event.preventDefault();
                const appointmentTime = document.querySelector('input[name="appointment_time"]').value;
                const selectedDate = new Date(appointmentTime);
                const currentTime = new Date().toISOString().slice(0, 16);

                if (!appointmentTime) {
                    alert('Por favor, selecciona una fecha y hora para la cita.');
                    return;
                }

                if (appointmentTime < currentTime) {
                    alert('No puedes agendar una cita en una fecha y hora pasada y dentro de las 6 horas siguientes.');
                    return;
                }

                alert('Usted ha agendado su cita con éxito.');
                this.submit();
            });

            document.querySelector('form[action="{{ route('user.update') }}"]').addEventListener('submit', function(event) {
                event.preventDefault();
                const bankType = document.querySelector('select[name="bank_type"]').value;
                const comprobante = document.querySelector('input[name="comprobante"]').files[0];

                if (!bankType) {
                    alert('Por favor, selecciona un tipo de banco.');
                    event.preventDefault();
                    return;
                }

                if (!comprobante) {
                    alert('Por favor, sube un comprobante.');
                    event.preventDefault();
                    return;
                }

                alert('Información bancaria actualizada con éxito.');
                this.submit();
            });
        });
    </script>
    <style>
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
                align-items: flex-start;
            }
            .dropdown-menu {
                position: static;
                width: 100%;
            }
            .dropdown-menu li {
                width: 100%;
            }
            .dropdown:hover .dropdown-menu {
                display: none;
            }
            .dropdown .dropdown-menu {
                display: block;
            }
            .dropdown .dropdown-menu li a {
                padding: 10px;
                display: block;
            }
        }
        @media (min-width: 768px) and (max-width: 1024px) {
            .container {
                flex-direction: row;
                align-items: center;
            }
            .dropdown-menu {
                position: absolute;
                right: 0;
                top: 100%;
            }
            .dropdown-menu li {
                width: auto;
            }
            .dropdown:hover .dropdown-menu {
                display: block;
            }
            .dropdown .dropdown-menu {
                display: none;
            }
            .dropdown .dropdown-menu li a {
                padding: 10px;
                display: block;
            }
            .flex-1 {
                flex-direction: column;
            }
            .w-full {
                width: 100%;
            }
            .md\:w-1\/4 {
                width: 100%;
            }
            .md\:w-3\/4 {
                width: 100%;
            }
        }
    </style>
</body>
</html>