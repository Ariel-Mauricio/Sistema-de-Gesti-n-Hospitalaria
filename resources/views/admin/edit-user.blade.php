<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario</title>
    <!-- Incluye Tailwind CSS y Google Fonts -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            background: linear-gradient(to bottom, #1e3a8a, #3b82f6);
            color: #333;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            margin: 0;
        }
        .container {
            background-color: rgba(255, 255, 255, 0.9);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            max-width: 600px;
            width: 100%;
            position: relative;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .container:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 25px rgba(0, 0, 0, 0.3);
        }
        .header {
            background-color: #2563eb;
            color: white;
            padding: 15px;
            border-radius: 15px 15px 0 0;
            text-align: center;
            margin: -40px -40px 30px -40px;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
        }
        h1 {
            font-size: 2.2em;
            font-weight: 700;
            margin: 0;
        }
        label {
            font-weight: 600;
            color: #444;
            margin-bottom: 8px;
            display: block;
        }
        .form-control {
            border-radius: 8px;
            padding: 14px;
            font-size: 1em;
            box-shadow: none;
            border: 1px solid #ccc;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }
        .form-control:focus {
            border-color: #2563eb;
            outline: none;
            box-shadow: 0 0 8px rgba(37, 99, 235, 0.5);
        }
        .btn-primary {
            background-color: #2563eb;
            border: none;
            border-radius: 50px;
            padding: 14px 30px;
            font-size: 1.2em;
            transition: background-color 0.3s ease, transform 0.3s, box-shadow 0.3s ease;
            width: 100%;
            color: white;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
        }
        .btn-primary:hover {
            background-color: #1d4ed8;
            transform: scale(1.07);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.3);
        }
        .btn-secondary {
            margin-top: 15px;
            border-radius: 50px;
            padding: 12px 25px;
            transition: background-color 0.3s ease, transform 0.3s, box-shadow 0.3s ease;
            width: 100%;
            background-color: #444;
            color: white;
            border: none;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
        }
        .btn-secondary:hover {
            transform: scale(1.07);
            background-color: #222;
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.3);
        }
        .form-group {
            margin-bottom: 25px;
        }
        .input-group-text {
            background-color: #f0f1f5;
            border: none;
            padding: 12px;
            border-right: 1px solid #ccc;
        }
        .input-group {
            display: flex;
            align-items: center;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #ccc;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }
        .input-group:focus-within {
            border-color: #2563eb;
            box-shadow: 0 0 8px rgba(37, 99, 235, 0.5);
        }
        /* Opcional: Estilos para mensajes de error */
        .invalid-feedback {
            display: block;
            color: #dc3545;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>Editar Usuario</h1>
    </div>
    <form action="{{ route('admin.updateUser', $user->id) }}" method="POST">
        @csrf
        @method('PATCH')
        
        <!-- Nombre -->
        <div class="form-group">
            <label for="name">Nombre</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-user"></i></span>
                <input type="text" id="name" name="name" value="{{ $user->name }}" class="form-control" required>
            </div>
        </div>
        
        <!-- Email -->
        <div class="form-group">
            <label for="email">Email</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                <input type="email" id="email" name="email" value="{{ $user->email }}" class="form-control" required>
            </div>
        </div>
        
        <!-- Rol -->
        <div class="form-group">
            <label for="role">Rol</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-users"></i></span>
                <select id="role" name="role" class="form-control">
                    <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>Usuario</option>
                    <option value="medico" {{ $user->role == 'medico' ? 'selected' : '' }}>Médico</option>
                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Administrador</option>
                    <option value="golden" {{ $user->role == 'golden' ? 'selected' : '' }}>Golden</option> <!-- Nuevo rol -->
                </select>
            </div>
        </div>
        
        <!-- Botón de guardar -->
        <button type="submit" class="btn btn-primary w-100">Guardar Cambios</button>
    </form>
    <a href="{{ route('admin.manageUsers') }}" class="btn btn-secondary mt-3">Regresar</a>
</div>

</body>
</html>