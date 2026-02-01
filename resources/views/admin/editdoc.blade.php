<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Médico</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet"/>
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #1a202c;
            color: #cbd5e0;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #4a5568;
            border-radius: 5px;
            background-color: #2d3748;
            color: #cbd5e0;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #4299e1;
            color: white;
            border-radius: 5px;
            text-decoration: none;
            transition: background-color 0.3s;
        }
        .btn:hover {
            background-color: #3182ce;
        }
        .btn-primary {
            background-color: #3182ce;
        }
        .btn-primary:hover {
            background-color: #2b6cb0;
        }
        .btn-secondary {
            background-color: #63b3ed;
        }
        .btn-secondary:hover {
            background-color: #4299e1;
        }
    </style>
</head>
<body class="bg-gradient-to-r from-blue-900 via-blue-800 to-blue-700 min-h-screen flex flex-col text-white">
    <div class="container bg-blue-800 p-8 rounded-lg shadow-lg">
        <h1 class="text-3xl font-bold text-center mb-6">Editar Médico</h1>
        <form action="{{ route('admin.update', $doctor->id) }}" method="POST">
            @csrf
            @method('PATCH')
            <div class="form-group">
                <label for="name">Nombre del Médico</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ $doctor->name }}" required>
            </div>
            <div class="form-group">
                <label for="specialty">Especialidad</label>
                <input type="text" name="specialty" id="specialty" class="form-control" value="{{ $doctor->specialty }}" required>
            </div>
            <div class="flex justify-between mt-6">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Regresar
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Actualizar
                </button>
            </div>
        </form>
    </div>
</body>
</html>