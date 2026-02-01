<html lang="es">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Panel del Usuario - Historial Clínico</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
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
        .success-message {
            color: green;
            font-size: 0.875rem;
            display: none;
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
                    <div class="relative dropdown">
                        <button class="hover:text-gray-300 transition duration-200 flex items-center">
                            <i class="fas fa-folder mr-2"></i>
                            Opciones 📂
                            <i class="fas fa-chevron-down ml-1"></i>
                        </button>
                        <ul class="absolute right-0 mt-2 w-48 bg-white text-gray-800 rounded-lg shadow-lg dropdown-menu">
                            <li><a class="block px-4 py-2 hover:bg-gray-200" href="#">💊 Recetas</a></li>
                            <li><a class="block px-4 py-2 hover:bg-gray-200" href="#">🩺 Diagnóstico</a></li>
                            <li><a class="block px-4 py-2 hover:bg-gray-200" href="#citas">📅 Citas</a></li>
                        </ul>
                    </div>
                    <a class="hover:text-gray-300 transition duration-200" href="#paga">
                        <i class="fas fa-star mr-2"></i>
                        Modo GOLDEN 🌟
                    </a>
                    <form action="{{ route('logout') }}" class="inline" method="POST">
                        @csrf
                        <button class="bg-red-500 hover:bg-red-600 transition duration-200 text-white py-2 px-4 rounded" type="submit">
                            Cerrar Sesión 🚪
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <div class="md:hidden hidden" id="mobile-menu">
            <a class="block py-2 px-4 text-white hover:bg-blue-700 transition duration-200" href="#">👤 Mi Perfil</a>
            <div class="relative dropdown">
                <button class="w-full text-left py-2 px-4 text-white hover:bg-blue-700 transition duration-200 flex items-center justify-between">
                    <span><i class="fas fa-folder mr-2"></i>Opciones 📂</span>
                    <i class="fas fa-chevron-down"></i>
                </button>
                <ul class="bg-blue-800 text-white mt-2 rounded-lg shadow-lg">
                    <li><a class="block px-4 py-2 hover:bg-blue-700" href="#">💊 Recetas</a></li>
                    <li><a class="block px-4 py-2 hover:bg-blue-700" href="#">🩺 Diagnóstico</a></li>
                    <li><a class="block px-4 py-2 hover:bg-blue-700" href="#citas">📅 Citas</a></li>
                </ul>
            </div>
            <a class="block py-2 px-4 text-white hover:bg-blue-700 transition duration-200" href="#paga">
                <i class="fas fa-star mr-2"></i>
                Modo GOLDEN 🌟
            </a>
            <form action="{{ route('logout') }}" class="inline" method="POST">
                @csrf
                <button class="w-full py-2 px-4 bg-red-500 hover:bg-red-600 transition duration-200 text-white rounded" type="submit">
                    Cerrar Sesión 🚪
                </button>
            </form>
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
    <span class="font-semibold">📅 Actualizaciones</span>
    <span class="mt-1">
        {{ $appointments->where('appointment_time', '>=', now())->sortBy('appointment_time')->first()->comment ?? 'Sin asignar' }}
    </span>
</li>
<li class="flex flex-col">
                    <span class="font-semibold"> Medico Asignado</span>
                    <p><strong>Médico:</strong> {{ $doctor->name ?? 'Sin asignar' }}</p>
                </li>
            </ul>
            <div class="mt-6">
                <a href="{{ route('golden.prescriptions.view') }}" class="bg-white text-blue-800 px-4 py-2 rounded-lg font-semibold hover:bg-gray-100 block text-center">
                    📜 Ver Mis Recetas
                </a>
            </div>
            <div class="mt-6">
                <a href="{{ route('golden.historial.show', ['id' => $user->id]) }}" class="bg-white text-blue-800 px-4 py-2 rounded-lg font-semibold hover:bg-gray-100 block text-center">
                    📜 Ver Historial
                </a>
            </div>
        </div>
        <!-- Main Panel -->
        <div class="w-full md:w-3/4 p-6">
            <h2 class="text-3xl font-bold text-center mb-6">Panel del Usuario - Historial Clínico 📋</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Sección de Citas -->
                <div class="bg-white text-black rounded-lg shadow-lg p-6 fade-in">
                    <h3 class="text-xl font-semibold mb-4">Gestión de Citas 📅</h3>
                    <p class="mb-4">Aquí puedes agendar tu cita con tu doctor. Selecciona la fecha y hora que más te convenga.</p>
                    <form id="appointment-form" action="{{ route('golden.appointments.create') }}" method="POST">
                        @csrf
                        <input name="doctor_id" type="hidden" value="{{ $doctor->id ?? '' }}"/>
                        <label class="block text-left mb-2" for="appointment_time">Selecciona Fecha y Hora:</label>
                        <input class="w-full mb-4 p-2 border rounded" name="appointment_time" required type="datetime-local"/>
                        <button class="w-full py-2.5 px-4 bg-blue-500 text-white rounded transition duration-200 hover:bg-blue-600" type="submit">
                            Agendar Cita
                        </button>
                        <span class="success-message" id="success_message">Usted ha agendado su cita con éxito.</span>
                    </form>
                </div>
                <!-- Información de las Citas -->
                <div class="bg-gradient-to-r from-blue-600 to-blue-500 text-white rounded-lg shadow-lg p-6 fade-in">
                    <h3 class="text-xl font-semibold mb-4">Información de las Citas 📅</h3>
                    <ul class="space-y-4">
                    <li class="flex flex-col">
    <span class="font-semibold">📅 Próxima Consulta</span>
    <span class="mt-1">
        {{ \Carbon\Carbon::parse(App\Models\Appointment::orderBy('created_at', 'desc')->first()->appointment_time ?? 'Sin asignar')->format('d/m/Y H:i') }}
    </span>
</li>
                        <li class="flex flex-col">
                            <span class="font-semibold">👨‍⚕ Médico Asignado</span>
                            <p><strong>Médico:</strong> {{ $doctor->name ?? 'Sin asignar' }}</p>
                        </li>
                        <li class="flex flex-col">
                            <span class="font-semibold">🏥 Especialidad</span>
                            
                            <p><strong>Médico:</strong> {{ $doctor->specialization ?? 'Sin asignar' }}</p>
                        </li>
                        
                        
                    </ul>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-12">
                <!-- Beneficios Golden -->
                <div class="bg-gradient-to-r from-blue-600 to-blue-500 text-white rounded-lg shadow-lg p-6 fade-in">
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
   <!-- Botón para abrir el chatbot -->
<button class="chatbot-toggler fixed bottom-4 right-4 z-50 bg-gradient-to-r from-blue-500 to-blue-700 text-white rounded-full w-14 h-14 flex items-center justify-center text-2xl shadow-xl hover:shadow-2xl transition duration-300 transform hover:scale-110">+</button>

<!-- Contenedor del chatbot -->
<div class="chatbot card fixed bottom-4 right-4 w-11/12 md:w-1/3 h-3/4 border border-gray-300 rounded-lg bg-white shadow-2xl flex flex-col overflow-hidden hidden">
    <header class="card-header bg-gradient-to-r from-blue-500 to-blue-700 text-white p-4 flex justify-between items-center">
        <h2 class="text-lg font-semibold mb-0">Chatbot Médico</h2>
        <button class="close-btn text-white text-2xl hover:text-gray-300 transition duration-300">X</button>
    </header>
    <ul class="chatbox flex-1 overflow-y-auto p-4 list-none bg-gray-100">
        <li class="chat incoming p-2 border-b border-gray-300">
            <p class="text-black">¡Hola! Soy tu asistente médico. ¿En qué puedo ayudarte hoy?</p>
        </li>
        <!-- Aquí se mostrarán los mensajes -->
    </ul>
    <div class="chat-input p-3 border-t border-gray-300 bg-gray-200 flex items-center">
        <div class="input-group flex w-full">
            <textarea id="message-input" class="flex-1 p-2 border rounded resize-none text-black focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Ingresa un mensaje relacionado con medicina..." required></textarea>
            <div class="input-group-append flex items-center ml-2">
                <button id="send-btn" class="bg-gradient-to-r from-blue-500 to-blue-700 text-white rounded px-4 py-2 hover:bg-blue-600 transition duration-300">Enviar</button>
                <button id="voice-btn" class="bg-gradient-to-r from-green-500 to-green-700 text-white rounded px-4 py-2 ml-2 hover:bg-green-600 transition duration-300"><i class="fas fa-microphone"></i></button>
                <button id="reset-chat" class="bg-gray-500 text-white rounded px-4 py-2 ml-2 hover:bg-gray-600 transition duration-300">Nuevo Chat</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const sendBtn = document.getElementById('send-btn');
        const voiceBtn = document.getElementById('voice-btn');
        const resetChatBtn = document.getElementById('reset-chat');
        const chatbox = document.querySelector('.chatbox');
        const chatbotToggler = document.querySelector('.chatbot-toggler');
        const chatbot = document.querySelector('.chatbot');
        const closeBtn = document.querySelector('.close-btn');
        const messageInput = document.getElementById('message-input');

        chatbotToggler.addEventListener('click', () => {
            chatbot.classList.toggle('hidden');
            chatbox.scrollTop = chatbox.scrollHeight;
        });

        closeBtn.addEventListener('click', () => {
            chatbot.classList.add('hidden');
        });

        sendBtn.addEventListener('click', () => {
            const message = messageInput.value.trim();
            if (message) {
                addMessageToChatbox(message, 'outgoing');
                sendMessageToChatbot(message);
                messageInput.value = '';
            }
        });

        function addMessageToChatbox(message, type) {
            const messageElement = document.createElement('li');
            messageElement.classList.add('chat', type, 'p-2', 'border-b', 'border-gray-300', 'mb-2');
            messageElement.innerHTML = `<p class="text-black">${message}</p>`;
            chatbox.appendChild(messageElement);
            chatbox.scrollTop = chatbox.scrollHeight;
        }

        function sendMessageToChatbot(message, isContinuation = false) {
            const medicalKeywords = ['medicina', 'dolor', 'cabeza', 'síntomas', 'tratamiento', 'receta', 'doctor', 'médico', 'caí', 'pierna', 'fractura', 'herida', 'fiebre', 'tos', 'resfriado', 'gripe', 'infección', 'alergia', 'medicamento', 'consulta', 'diagnóstico'];
            const isMedicalQuery = medicalKeywords.some(keyword => message.toLowerCase().includes(keyword));

            if (!isMedicalQuery) {
                addMessageToChatbox("Lo siento, solo puedo responder preguntas relacionadas con medicina.", 'incoming');
                return;
            }

            const data = JSON.stringify({
                messages: [
                    {
                        role: 'user',
                        content: message
                    }
                ],
                web_access: false
            });

            const xhr = new XMLHttpRequest();
            xhr.withCredentials = true;

            xhr.addEventListener('readystatechange', function () {
                if (this.readyState === this.DONE) {
                    if (this.status === 200) {
                        try {
                            const response = JSON.parse(this.responseText);
                            let botMessage = response.result ? response.result : "Lo siento, solo puedo responder preguntas relacionadas con medicina.";
                            if (botMessage.length > 300 && !isContinuation) {
                                botMessage = botMessage.substring(0, 300) + "... <button class='continue-btn text-blue-500'>Continuar</button>";
                            }
                            addMessageToChatbox(botMessage.replace(/\n/g, '<br>'), 'incoming');
                        } catch (error) {
                            addMessageToChatbox("Error al procesar la respuesta del chatbot.", 'incoming');
                        }
                    } else if (this.status === 429) {
                        addMessageToChatbox("Demasiadas solicitudes. Por favor, inténtelo de nuevo más tarde.", 'incoming');
                    } else if (this.status === 502) {
                        addMessageToChatbox("Error en la solicitud al servidor. Código de estado: 502", 'incoming');
                    } else if (this.status === 403) {
                        addMessageToChatbox("Acceso prohibido. Verifica tu clave API y permisos.", 'incoming');
                    } else {
                        addMessageToChatbox("Error en la solicitud al servidor. Código de estado: " + this.status, 'incoming');
                    }
                }
            });

            xhr.open('POST', 'https://chatgpt-42.p.rapidapi.com/gpt4');
            xhr.setRequestHeader('x-rapidapi-key', '54a5c99990msh7f5e864486d13bcp1d1588jsn1d4a80f28eda');
            xhr.setRequestHeader('x-rapidapi-host', 'chatgpt-42.p.rapidapi.com');
            xhr.setRequestHeader('Content-Type', 'application/json');

            xhr.send(data);

            addMessageToChatbox("Pensando...", 'incoming');
        }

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

        chatbox.addEventListener('click', (event) => {
            if (event.target.classList.contains('continue-btn')) {
                const message = event.target.closest('li').querySelector('p').textContent.replace('... Continuar', '');
                sendMessageToChatbot(message, true);
            }
        });

        resetChatBtn.addEventListener('click', () => {
            chatbox.innerHTML = '<li class="chat incoming p-2 border-b border-gray-300"><p class="text-black">¡Hola! Soy tu asistente médico. ¿En qué puedo ayudarte hoy?</p></li>';
        });

        voiceBtn.addEventListener('click', () => {
            const recognition = new (window.SpeechRecognition || window.webkitSpeechRecognition)();
            recognition.lang = 'es-ES';
            recognition.start();

            recognition.onresult = function(event) {
                const transcript = event.results[0][0].transcript;
                messageInput.value = transcript;
            };

            recognition.onerror = function(event) {
                console.error('Error en el reconocimiento de voz:', event.error);
                alert('Error en el reconocimiento de voz: ' + event.error);
            };
        });
    });

    // Validaciones y mensajes emergentes
    document.getElementById('appointment-form').addEventListener('submit', function(event) {
        event.preventDefault();
        const appointmentTime = document.querySelector('input[name="appointment_time"]').value;
        const currentTime = new Date().toISOString().slice(0, 16);
        if (!appointmentTime) {
            alert('Por favor, selecciona una fecha y hora para la cita.');
            return;
        }
        if (appointmentTime < currentTime) {
            alert('No puedes agendar una cita en una fecha y hora pasada y dentro de las 6 horas siguientes');
            return;
        }
        // Aquí puedes agregar más validaciones si es necesario
        this.submit();
        document.getElementById('success_message').style.display = 'block';
    });
</script>

</body>
</html>