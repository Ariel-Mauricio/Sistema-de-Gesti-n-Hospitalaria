<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Panel de Administración</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet"/>
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            background: linear-gradient(to bottom, #1e3a8a, #3b82f6);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            margin: 0;
        }
        .btn {
            transition: transform 0.3s ease, background-color 0.3s ease, box-shadow 0.3s ease;
            border-radius: 50px;
            color: white;
            padding: 12px 25px;
            font-size: 1em;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
        }
        .btn:hover {
            transform: scale(1.07);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.3);
        }
        .logout-btn {
            background-color: #e53e3e;
            color: white;
            padding: 12px 25px;
            border-radius: 50px;
            font-weight: bold;
            transition: background-color 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
        }
        .logout-btn:hover {
            background-color: #c53030;
            transform: scale(1.07);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.3);
        }
        .card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-radius: 15px;
            padding: 20px;
            background-color: rgba(255, 255, 255, 0.9);
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
        }
        .card:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.3);
        }
        .navbar {
            background-color: #2563eb;
            padding: 15px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
        }
        .navbar .left {
            display: flex;
            gap: 15px;
        }
        .navbar .right {
            margin-right: 15px;
        }
        footer {
            background-color: #2563eb;
            color: white;
            padding: 15px 0;
            text-align: center;
            box-shadow: 0 -5px 10px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <div class="navbar">
        <div class="left">
            <a href="{{ url('/admin/users') }}" class="btn px-4 py-2">👥 Gestionar Usuarios</a>
            <a href="{{ url('/admin/doctors') }}" class="btn px-4 py-2">🩺 Gestionar Doctores</a>
        </div>
        <div class="right">
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="logout-btn">Cerrar Sesión 🚪</button>
            </form>
        </div>
    </div>

    <div class="flex flex-1 flex-col md:flex-row">
        <!-- Sidebar -->
        <div class="w-full md:w-1/4 bg-blue-900 text-white p-6 fade-in md:sticky md:top-0">
            <h3 class="text-xl font-semibold mb-4">Estadísticas del Sistema 📊</h3>
            <ul class="space-y-4">
                <li class="flex justify-between items-center bg-blue-600 p-4 rounded-lg">
                    <div>
                        <i class="fas fa-users fa-2x text-blue-500 mr-2"></i>
                        <strong>Usuarios Registrados</strong>
                    </div>
                    <span class="bg-blue-500 text-white py-1 px-3 rounded-full">{{ $userCount }}</span>
                </li>
                <li class="flex justify-between items-center bg-blue-600 p-4 rounded-lg">
                    <div>
                        <i class="fas fa-user-md fa-2x text-green-500 mr-2"></i>
                        <strong>Doctores Activos</strong>
                    </div>
                    <span class="bg-green-500 text-white py-1 px-3 rounded-full">{{ $doctorCount }}</span>
                </li>
                <li class="flex justify-between items-center bg-blue-600 p-4 rounded-lg">
                    <div>
                        <i class="fas fa-calendar-check fa-2x text-yellow-500 mr-2"></i>
                        <strong>Citas Programadas</strong>
                    </div>
                    <span class="bg-yellow-500 text-white py-1 px-3 rounded-full">{{ $appointmentCount }}</span>
                </li>
            </ul>
        </div>
        <!-- Main Panel -->
        <div class="w-full md:w-3/4 p-6">
            <h2 class="text-3xl font-bold text-center mb-6 text-white">Panel de Administración 🛠️</h2>
            <div class="bg-blue-600 text-white rounded-lg shadow-lg p-6 fade-in mb-6">
                <h2 class="text-2xl font-semibold mb-4">Análisis de Datos 📈</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-blue-500 p-4 rounded-lg text-center card">
                        <i class="fas fa-chart-line fa-3x mb-4"></i>
                        <h3 class="text-xl font-semibold mb-2">Crecimiento de Usuarios</h3>
                        <p>Monitoreo del crecimiento de usuarios en la plataforma.</p>
                    </div>
                    <div class="bg-blue-500 p-4 rounded-lg text-center card">
                        <i class="fas fa-user-md fa-3x mb-4"></i>
                        <h3 class="text-xl font-semibold mb-2">Actividad de Doctores</h3>
                        <p>Seguimiento de la actividad y desempeño de los doctores.</p>
                    </div>
                    <div class="bg-blue-500 p-4 rounded-lg text-center card">
                        <i class="fas fa-calendar-alt fa-3x mb-4"></i>
                        <h3 class="text-xl font-semibold mb-2">Citas Programadas</h3>
                        <p>Revisión de las citas programadas y su cumplimiento.</p>
                    </div>
                    <div class="bg-blue-500 p-4 rounded-lg text-center card">
                        <i class="fas fa-cogs fa-3x mb-4"></i>
                        <h3 class="text-xl font-semibold mb-2">Mantenimiento del Sistema</h3>
                        <p>Actualizaciones y mantenimiento del sistema para un mejor rendimiento.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; 2024 Panel de Administración. Todos los derechos reservados.</p>
    </footer>
</body>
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
</html>

