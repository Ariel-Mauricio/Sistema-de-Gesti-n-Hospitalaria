<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Lista de Usuarios y Médicos</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet"/>
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(to bottom, #1e3a8a, #3b82f6);
        }
        .error-message {
            color: red;
            font-size: 0.875rem;
            display: none;
        }
        .bg-blue-100 {
            background-color: #f0f9ff;
            border: 1px solid #d1e7ff;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .bg-blue-100:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
        }
        .text-blue-500:hover {
            color: #1d4ed8;
        }
        .text-green-500:hover {
            color: #059669;
        }
        .text-red-500:hover {
            color: #b91c1c;
        }
        .rounded-lg {
            border-radius: 0.5rem;
        }
        .shadow-md {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }
        .p-4 {
            padding: 1.25rem;
        }
        .p-6 {
            padding: 1.5rem;
        }
        .mb-4 {
            margin-bottom: 1rem;
        }
        .mt-4 {
            margin-top: 1rem;
        }
        .text-center {
            text-align: center;
        }
        .text-white {
            color: #ffffff;
        }
        .text-blue-900 {
            color: #1e3a8a;
        }
        .font-bold {
            font-weight: 700;
        }
        .font-semibold {
            font-weight: 600;
        }
        .text-lg {
            font-size: 1.125rem;
        }
        .text-2xl {
            font-size: 1.5rem;
        }
        .text-4xl {
            font-size: 2.25rem;
        }
        .min-h-screen {
            min-height: 100vh;
        }
        .flex {
            display: flex;
        }
        .flex-col {
            flex-direction: column;
        }
        .justify-between {
            justify-content: space-between;
        }
        .items-center {
            align-items: center;
        }
        .space-y-2 > :not([hidden]) ~ :not([hidden]) {
            --tw-space-y-reverse: 0;
            margin-top: calc(0.5rem * calc(1 - var(--tw-space-y-reverse)));
            margin-bottom: calc(0.5rem * var(--tw-space-y-reverse));
        }
        .cursor-pointer {
            cursor: pointer;
        }
        .underline {
            text-decoration: underline;
        }
        .hidden {
            display: none;
        }
        .block {
            display: block;
        }
        .w-full {
            width: 100%;
        }
        .rounded-full {
            border-radius: 9999px;
        }
        .border {
            border-width: 1px;
        }
        .border-blue-900 {
            border-color: #1e3a8a;
        }
        .bg-white {
            background-color: #ffffff;
        }
        .bg-blue-900 {
            background-color: #1e3a8a;
        }
        .bg-gradient-to-b {
            background-image: linear-gradient(to bottom, var(--tw-gradient-stops));
        }
        .from-blue-900 {
            --tw-gradient-from: #1e3a8a;
            --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to, rgba(30, 58, 138, 0));
        }
        .to-blue-500 {
            --tw-gradient-to: #3b82f6;
        }
        .flex.items-center img {
            border: 2px solid #1e3a8a;
        }
        .flex.items-center div {
            margin-left: 1rem;
        }
        .flex-col.space-y-2 button, .flex-col.space-y-2 a, .flex-col.space-y-2 form {
            display: flex;
            align-items: center;
        }
        .flex-col.space-y-2 button i, .flex-col.space-y-2 a i, .flex-col.space-y-2 form i {
            margin-right: 0.5rem;
        }
    </style>
</head>
<body class="bg-gradient-to-b from-blue-900 to-blue-500 min-h-screen flex flex-col justify-between font-roboto">
    <!-- Navbar -->
    <div class="bg-blue-900 p-4 flex justify-between items-center">
        <a class="text-white font-bold" href="javascript:history.back()">Regresar</a>
        <form action="{{ route('logout') }}" class="inline" method="POST">
            @csrf
            <button class="text-white font-bold" type="submit">Cerrar Sesión</button>
        </form>
    </div>
    <!-- Main Panel -->
    <div class="w-full p-6">
        <h1 class="text-white text-4xl font-bold mb-4">Usuarios y Médicos</h1>
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h2 class="text-2xl font-semibold mb-4 text-blue-900">Lista de Usuarios y Médicos</h2>
            <div class="mb-4">
                <input class="w-full p-2 border border-blue-900 rounded-lg" id="search" placeholder="Buscar usuario..." type="text"/>
            </div>
            <div class="mb-4">
                <select class="w-full p-2 border border-blue-900 rounded-lg" id="filter">
                    <option value="">Filtrar por rol</option>
                    <option value="user">Users</option>
                    <option value="medico">Médico</option>
                    <option value="golden">Golden</option>
                </select>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4" id="user-list">
                @foreach ($users as $user)
                <div class="bg-blue-100 p-4 rounded-lg shadow-md">
                    <div class="flex items-center mb-4">
                        <img alt="Imagen de perfil de {{ $user->name }}" class="w-12 h-12 rounded-full mr-4" height="50" src="https://storage.googleapis.com/a1aa/image/q51DXBV911mD-eNfZRYmTC3B5jYg3dT4vSjy0o0LRhg.jpg" width="50"/>
                        <div>
                            <h3 class="text-lg font-bold">{{ $user->name }}</h3>
                            <p class="text-sm text-gray-600">{{ $user->email }}</p>
                            <p class="text-sm text-gray-600">{{ ucfirst($user->role) }}</p>
                        </div>
                    </div>
                    <div class="flex flex-col space-y-2">
                        <button class="text-blue-500 font-bold" onclick="toggleDetails(this)"><i class="fas fa-info-circle"></i>Ver Detalles</button>
                        <a class="text-green-500 font-bold" href="{{ url('/admin/users/edit/' . $user->id) }}"><i class="fas fa-edit"></i>Editar</a>
                        <form action="{{ url('/admin/users/' . $user->id) }}" class="inline" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este usuario?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-500 font-bold" type="submit"><i class="fas fa-trash-alt"></i>Eliminar</button>
                        </form>
                    </div>
                    <div class="details hidden mt-4">
                        <p><strong>Tipo de banco:</strong> {{ $user->bank_type }}</p>
                        <p><strong>Comprobante:</strong>
                            @if ($user->comprobante)
                            <a class="text-blue-500 underline" href="{{ asset('storage/' . $user->comprobante) }}" target="_blank">Ver comprobante</a>
                            @else
                            <span class="text-gray-500">Sin comprobante</span>
                            @endif
                        </p>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="text-center mt-4">
                <span class="view-more cursor-pointer text-blue-900 font-bold" onclick="viewMore()">Ver Todos</span>
            </div>
        </div>
    </div>
    <!-- Footer -->
    <footer class="bg-blue-900 text-white text-center py-4">
        <p>© 2024 Lista de Usuarios y Médicos. Todos los derechos reservados.</p>
    </footer>
    <script>
        function toggleDetails(button) {
            const details = button.closest('.bg-blue-100').querySelector('.details');
            details.classList.toggle('hidden');
        }

        function viewMore() {
            const userList = document.getElementById('user-list');
            userList.innerHTML = `
                @foreach ($users as $user)
                <div class="bg-blue-100 p-4 rounded-lg shadow-md">
                    <div class="flex items-center mb-4">
                        <img src="https://placehold.co/50x50" alt="Imagen de perfil de {{ $user->name }}" class="w-12 h-12 rounded-full mr-4">
                        <div>
                            <h3 class="text-lg font-bold">{{ $user->name }}</h3>
                            <p class="text-sm text-gray-600">{{ $user->email }}</p>
                            <p class="text-sm text-gray-600">{{ ucfirst($user->role) }}</p>
                        </div>
                    </div>
                    <div class="flex flex-col space-y-2">
                        <button class="text-blue-500 font-bold" onclick="toggleDetails(this)"><i class="fas fa-info-circle"></i>Ver Detalles</button>
                        <a class="text-green-500 font-bold" href="{{ url('/admin/users/edit/' . $user->id) }}"><i class="fas fa-edit"></i>Editar</a>
                        <form action="{{ url('/admin/users/' . $user->id) }}" class="inline" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este usuario?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-500 font-bold" type="submit"><i class="fas fa-trash-alt"></i>Eliminar</button>
                        </form>
                    </div>
                    <div class="details hidden mt-4">
                        <p><strong>Tipo de banco:</strong> {{ $user->bank_type }}</p>
                        <p><strong>Comprobante:</strong>
                            @if ($user->comprobante)
                            <a href="{{ asset('storage/' . $user->comprobante) }}" target="_blank" class="text-blue-500 underline">Ver comprobante</a>
                            @else
                            <span class="text-gray-500">Sin comprobante</span>
                            @endif
                        </p>
                    </div>
                </div>
                @endforeach
            `;
            document.querySelector('.view-more').style.display = 'none';
        }

        document.getElementById('search').addEventListener('input', function() {
            const searchValue = this.value.toLowerCase();
            const users = document.querySelectorAll('#user-list > div');
            users.forEach(user => {
                const name = user.querySelector('h3').textContent.toLowerCase();
                const email = user.querySelector('p').textContent.toLowerCase();
                if (name.includes(searchValue) || email.includes(searchValue)) {
                    user.style.display = 'block';
                } else {
                    user.style.display = 'none';
                }
            });
        });

        document.getElementById('filter').addEventListener('change', function() {
            const filterValue = this.value.toLowerCase();
            const users = document.querySelectorAll('#user-list > div');
            users.forEach(user => {
                const role = user.querySelector('p:nth-child(3)').textContent.toLowerCase();
                if (filterValue === '' || role.includes(filterValue)) {
                    user.style.display = 'block';
                } else {
                    user.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>
