<html lang="es">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta content="ie=edge" http-equiv="X-UA-Compatible"/>
    <title>Panel del Doctor</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet"/>
    <link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet"/>
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.css" rel="stylesheet"/>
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
        .fc-toolbar-title {
            color: #2b6cb0;
            font-size: 1.5rem;
            font-weight: bold;
        }
        .fc-button {
            background-color: #4a90e2;
            border-radius: 0.5rem;
            border: none;
            color: #ffffff;
            transition: background-color 0.3s ease, transform 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .fc-button:hover {
            background-color: #357ab8;
            transform: scale(1.05);
        }
        .fc-event {
            background: linear-gradient(135deg, #4a90e2, #2b6cb0);
            border-radius: 0.5rem;
            border: none;
            color: #ffffff;
            transition: background-color 0.3s ease, transform 0.3s ease;
        }
        .fc-event:hover {
            background: linear-gradient(135deg, #357ab8, #2b6cb0);
            transform: scale(1.05);
        }
        .fc-daygrid-day {
            background-color: #f7fafc;
            border: 1px solid #e2e8f0;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
            border-radius: 0.5rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .fc-daygrid-day:hover {
            background-color: #e2e8f0;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        .fc-daygrid-day-number {
            color: #2b6cb0;
            font-size: 1.1rem;
            font-weight: bold;
        }
        .fc-daygrid-day-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.5rem;
            border-bottom: 1px solid #e2e8f0;
        }
        .fc-daygrid-day-top .fc-daygrid-day-number {
            font-size: 1.1rem;
            font-weight: bold;
        }
        .fc-daygrid-day-events .fc-daygrid-event {
            margin-top: 0.25rem;
            padding: 0.5rem 0.75rem;
            border-radius: 0.5rem;
            background: linear-gradient(135deg, #4a90e2, #2b6cb0);
            color: #ffffff;
            font-size: 0.9rem;
            font-weight: bold;
            transition: background-color 0.3s ease, transform 0.3s ease;
        }
        .fc-daygrid-day-events .fc-daygrid-event:hover {
            background: linear-gradient(135deg, #357ab8, #2c5282);
            transform: scale(1.05);
        }
        /* Dark mode styles */
        .dark-mode {
            background-color: #18191a;
            color: #e4e6eb;
        }
        .dark-mode .bg-blue-900,
        .dark-mode .bg-blue-800,
        .dark-mode .bg-blue-700,
        .dark-mode .bg-blue-500,
        .dark-mode .bg-green-500,
        .dark-mode .bg-yellow-500,
        .dark-mode .bg-purple-500,
        .dark-mode .bg-red-500 {
            background-color: #242526;
        }
        .dark-mode .text-black {
            color: #e4e6eb;
        }
        .dark-mode .text-white {
            color: #e4e6eb;
        }
        .dark-mode .shadow-lg {
            box-shadow: none;
        }
        .dark-mode .rounded-lg,
        .dark-mode .rounded {
            border: 1px solid #3a3b3c;
        }
        .dark-mode .hover\:bg-blue-600:hover,
        .dark-mode .hover\:bg-red-600:hover,
        .dark-mode .hover\:bg-gray-600:hover,
        .dark-mode .hover\:bg-gray-700:hover,
        .dark-mode .hover\:bg-green-600:hover,
        .dark-mode .hover\:bg-yellow-600:hover,
        .dark-mode .hover\:bg-purple-600:hover,
        .dark-mode .hover\:bg-blue-600:hover,
        .dark-mode .hover\:bg-blue-700:hover,
        .dark-mode .hover\:bg-blue-800:hover,
        .dark-mode .hover\:bg-blue-900:hover,
        .dark-mode .hover\:bg-gray-800:hover,
        .dark-mode .hover\:bg-gray-900:hover {
            background-color: #4a4b4d;
        }
        .dark-mode .bg-white {
            background-color: #242526;
        }
        .dark-mode .text-black {
            color: #e4e6eb;
        }
        .dark-mode .border {
            border-color: #3a3b3c;
        }
        .dark-mode .bg-gradient-to-r {
            background: linear-gradient(to right, #18191a, #18191a, #18191a);
        }
        .dark-mode .fc-daygrid-day {
            background-color: #242526;
            border: 1px solid #3a3b3c;
        }
        .dark-mode .fc-daygrid-day:hover {
            background-color: #3a3b3c;
        }
        .dark-mode .fc-toolbar-title {
            color: #e4e6eb;
        }
        .dark-mode .fc-daygrid-day-number {
            color: #e4e6eb;
        }
        .dark-mode .fc-event {
            background-color: #4a4b4d;
            color: #e4e6eb;
        }
        .dark-mode .fc-event:hover {
            background-color: #5a5b5d;
        }
    </style>
</head>
<body class="bg-gradient-to-r from-blue-900 via-blue-800 to-blue-700 min-h-screen flex flex-col text-white">
    <!-- Navbar -->
    <nav class="bg-blue-900 text-white p-4 shadow-lg">
        <div class="container mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <i class="fas fa-user-md text-xl"></i>
                <span class="text-xl font-bold">Panel del Doctor 🩺</span>
                <button id="dark-mode-toggle" class="bg-gray-800 hover:bg-gray-700 transition duration-200 text-white py-2 px-4 rounded">
                    🌙
                </button>
                
            </div>
            <div class="flex items-center space-x-4">
                <form action="{{ route('logout') }}" class="inline" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas cerrar sesión?')">
                    @csrf
                    <button class="bg-red-500 hover:bg-red-600 transition duration-200 text-white py-2 px-4 rounded" type="submit">
                        <i class="fas fa-sign-out-alt"></i>
                        Cerrar Sesión 🚪
                    </button>
                </form>
            </div>
        </div>
    </nav>
    <!-- Main content -->
    <div class="flex flex-1 flex-col md:flex-row">
        <!-- Sidebar -->
        <div class="w-full md:w-1/4 bg-blue-800 text-white p-6 fade-in md:sticky md:top-0">
            <h3 class="text-xl font-semibold mb-4">Pacientes Asignados 👨‍⚕️👩‍⚕️</h3>
            <div class="space-y-4">
                @forelse ($users as $user)
                    <div class="bg-blue-700 p-4 rounded-lg shadow-lg hover:shadow-xl transition duration-300">
                        <div>
                            <strong>{{ $user->name }}</strong>
                            <br/>
                            <small>{{ $user->email }}</small>
                        </div>
                        <div class="flex flex-col space-y-2 mt-2">
                            <a href="{{ route('historial.form', $user->id) }}" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 transition duration-200">Agregar Historial</a>
                            <a href="{{ route('medico.historial.show', $user->id) }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">Ver Historial</a>
                            <a href="{{ route('prescriptions.create', $user->id) }}" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600 transition">Crear Prescripción</a>
                            <a href="{{ route('prescriptions.show', $user->id) }}" class="bg-purple-500 text-white px-4 py-2 rounded hover:bg-purple-600 transition">Ver Prescripciones</a>
                        </div>
                    </div>
                @empty
                    <div class="bg-blue-700 p-4 rounded-lg shadow-lg">No tienes pacientes asignados.</div>
                @endforelse
            </div>
        </div>

        <!-- Main Panel -->
        <div class="w-full md:w-3/4 p-6">
            <h2 class="text-3xl font-bold text-center mb-6">Panel del Doctor 🩺</h2>
            <!-- Citas asignadas -->
            <div class="overflow-x-auto">
                <div id="calendar" class="bg-white text-black rounded-lg shadow-lg fade-in p-4">
                    <!-- Aquí se puede agregar más interactividad, como un efecto de hover para los eventos del calendario -->
                    <style>
                        .fc-event:hover {
                            background-color: #5a5b5d;
                            transform: scale(1.05);
                            transition: transform 0.3s ease;
                        }
                    </style>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            flatpickr(".flatpickr", {
                enableTime: true,
                dateFormat: "d/m/Y H:i",
                time_24hr: true
            });

            document.getElementById('dark-mode-toggle').addEventListener('click', function() {
                document.body.classList.toggle('dark-mode');
                localStorage.setItem('dark-mode', document.body.classList.contains('dark-mode'));
            });

            if (localStorage.getItem('dark-mode') === 'true') {
                document.body.classList.add('dark-mode');
            }

            document.querySelectorAll('form[action*="destroy"]').forEach(form => {
                form.addEventListener('submit', function(event) {
                    if (!confirm('¿Estás seguro de que deseas eliminar esta cita?')) {
                        event.preventDefault();
                    }
                });
            });

            document.querySelectorAll('form[action*="edit"]').forEach(form => {
                form.addEventListener('submit', function(event) {
                    const appointmentTime = form.querySelector('.flatpickr').value;
                    const selectedDate = new Date(appointmentTime);
                    const currentDate = new Date();

                    if (!appointmentTime) {
                        alert('Por favor, selecciona una fecha y hora para la cita.');
                        event.preventDefault();
                        return;
                    }

                    if (selectedDate < currentDate) {
                        alert('No se puede agendar una cita en una fecha pasada.');
                        event.preventDefault();
                        return;
                    }

                    alert('Usted ha agendado su cita con éxito.');
                    sendNotification('Nueva cita agendada', 'Se ha agendado una nueva cita con el doctor.');
                    updateNotificationCount();
                });
            });

            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                locale: 'es',
                events: [
                    @foreach ($appointments as $appointment)
                    {
                        title: '{{ $appointment->user->name ?? 'Sin asignar' }}',
                        start: '{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('Y-m-d\TH:i:s') }}',
                        description: '{{ $appointment->comment ?? 'N/A' }}',
                        extendedProps: {
                            id: '{{ $appointment->id }}'
                        }
                    },
                    @endforeach
                ],
                eventClick: function(info) {
                    info.jsEvent.preventDefault();
                    var eventObj = info.event;
                    var modalContent = `
                        <div class="p-4">
                            <h3 class="text-lg font-bold mb-2 text-white">${eventObj.title}</h3>
                            <p class="text-white"><strong>Fecha y Hora:</strong> ${eventObj.start.toLocaleString()}</p>
                            <p class="text-white"><strong>Comentario:</strong> ${eventObj.extendedProps.description}</p>
                            <div class="mt-4 flex justify-between">
                                <a class="bg-blue-700 text-white px-4 py-2 rounded hover:bg-blue-800 transition duration-200" href="{{ route('medico.edit', '') }}/${eventObj.extendedProps.id}">Editar</a>
                                <form action="{{ route('medico.destroy', '') }}/${eventObj.extendedProps.id}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 transition duration-200" type="submit">Eliminar</button>
                                </form>
                            </div>
                        </div>
                    `;
                    var modal = document.createElement('div');
                    modal.classList.add('fixed', 'inset-0', 'bg-black', 'bg-opacity-50', 'flex', 'items-center', 'justify-center', 'z-50');
                    modal.innerHTML = `
                        <div class="bg-blue-900 text-white rounded-lg shadow-lg p-4 w-10/12 md:w-1/3">
                            ${modalContent}
                            <button class="mt-4 bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition duration-200" onclick="this.parentElement.parentElement.remove()">Cerrar</button>
                        </div>
                    `;
                    document.body.appendChild(modal);
                }
            });
            calendar.render();
        });

        function sendNotification(title, message) {
            if (Notification.permission === 'granted') {
                new Notification(title, { body: message });
            } else if (Notification.permission !== 'denied') {
                Notification.requestPermission().then(permission => {
                    if (permission === 'granted') {
                        new Notification(title, { body: message });
                    }
                });
            }
        }

        function updateNotificationCount() {
            const notificationCountElement = document.getElementById('notification-count');
            let count = parseInt(notificationCountElement.textContent);
            notificationCountElement.textContent = count + 1;
        }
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
            .md\\:w-1\\/4 {
                width: 100%;
            }
            .md\\:w-3\\/4 {
                width: 100%;
            }
        }
    </style>
</body>
</html>