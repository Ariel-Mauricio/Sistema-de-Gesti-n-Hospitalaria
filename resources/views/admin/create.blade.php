<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Doctor</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet"/>
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(to bottom, #1e3a8a, #3b82f6);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            max-width: 500px;
            width: 100%;
            position: relative;
            overflow: hidden;
        }
        .container::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(to bottom, #1e3a8a, #3b82f6);
            z-index: -1;
            transform: rotate(45deg);
            transition: transform 0.5s ease;
        }
        .container:hover::before {
            transform: rotate(0deg);
        }
        .header {
            background-color: #1e3a8a;
            color: white;
            padding: 10px;
            border-radius: 12px 12px 0 0;
            text-align: center;
            margin: -20px -20px 20px -20px;
        }
        h1 {
            font-size: 1.5em;
            font-weight: 600;
            color: white;
            margin: 0;
        }
        label {
            font-weight: 600;
            color: #555;
        }
        .form-control {
            border-radius: 8px;
            padding: 10px;
            font-size: 0.9em;
            width: 100%;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            transition: border-color 0.3s ease;
        }
        .form-control:focus {
            border-color: #1e3a8a;
            outline: none;
        }
        .btn-primary {
            background-color: #1e3a8a;
            border-radius: 50px;
            padding: 10px 20px;
            font-size: 0.9em;
            transition: background-color 0.3s ease, transform 0.3s;
            width: 100%;
            color: white;
            border: none;
        }
        .btn-primary:hover {
            background-color: #3b82f6;
            transform: scale(1.05);
        }
        .btn-secondary {
            margin-top: 10px;
            border-radius: 50px;
            padding: 10px 20px;
            transition: background-color 0.3s ease, transform 0.3s;
            width: 100%;
            background-color: #555;
            color: white;
            border: none;
        }
        .btn-secondary:hover {
            transform: scale(1.05);
            background-color: #333;
        }
        .input-group-text {
            background-color: #f4f6f9;
            border: none;
        }
        .input-group {
            display: flex;
            align-items: center;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #ddd;
            transition: border-color 0.3s ease;
        }
        .input-group:focus-within {
            border-color: #1e3a8a;
        }
        .input-group-text {
            padding: 10px;
            background-color: #f4f6f9;
            border-right: 1px solid #ddd;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>Crear Nuevo Doctor</h1>
    </div>

    <!-- Mensajes de éxito o error -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Formulario para crear doctor -->
    <form action="{{ route('admin.store') }}" method="POST">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="mb-4">
                <label for="name" class="form-label">Nombre del Doctor</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>
            </div>

            <div class="mb-4">
                <label for="email" class="form-label">Correo Electrónico</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
            </div>

            <div class="mb-4">
                <label for="specialization" class="form-label">Especialización</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-briefcase-medical"></i></span>
                    <input type="text" class="form-control" id="specialization" name="specialization" required>
                </div>
            </div>

            <div class="mb-4">
                <label for="codigo" class="form-label">Código</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-id-badge"></i></span>
                    <input type="text" class="form-control" id="codigo" name="codigo" required>
                </div>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Contraseña</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
            </div>

            <div class="mb-4">
                <label for="password_confirmation" class="form-label">Confirmar Contraseña</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Crear Doctor</button>
    </form>
    
    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary mt-3">Regresar</a>
</div>

</body>
</html>