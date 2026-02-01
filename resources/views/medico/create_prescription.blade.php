<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Receta Médica</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"></link>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
        }
        .error-message {
            color: red;
            font-size: 0.875rem;
            display: none;
        }
        .success-message {
            color: green;
            font-size: 0.875rem;
            display: none;
        }
    </style>
</head>
<body class="bg-blue-50">
    <div class="bg-blue-900 text-white p-4">
        <div class="container mx-auto flex justify-between items-center">
            <a href="{{ route('medico.dashboard') }}" class="hover:text-gray-300 font-bold"><i class="fas fa-arrow-left"></i> Regresar</a>
            <a href="{{ route('logout') }}" class="hover:text-gray-300 font-bold"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a>
        </div>
    </div>
    <div class="container mx-auto p-6">
        <h1 class="text-3xl font-bold text-blue-800 mb-6">Agregar Receta Médica para {{ $user->nombre }} {{ $user->apellido }}</h1>

        <form id="prescription-form" action="{{ route('prescriptions.store', $user) }}" method="POST" class="bg-white p-6 rounded-lg shadow-lg">
            @csrf
            <div class="mb-4">
                <label for="date" class="block text-blue-700 font-semibold mb-2">Fecha</label>
                <input type="date" name="date" id="date" required class="w-full p-2 border border-blue-300 rounded" min="{{ date('Y-m-d') }}">
                <span class="error-message" id="date_error">La fecha es obligatoria y no puede ser en el pasado.</span>
            </div>
            <div class="mb-4">
                <label for="medication" class="block text-blue-700 font-semibold mb-2">Medicamento</label>
                <input type="text" name="medication" id="medication" required class="w-full p-2 border border-blue-300 rounded">
                <span class="error-message" id="medication_error">El medicamento es obligatorio.</span>
            </div>
            <div class="mb-4">
                <label for="description" class="block text-blue-700 font-semibold mb-2">Descripción</label>
                <textarea name="description" id="description" required class="w-full p-2 border border-blue-300 rounded"></textarea>
                <span class="error-message" id="description_error">La descripción es obligatoria.</span>
            </div>
            <div class="mb-4">
                <label for="steps_to_follow" class="block text-blue-700 font-semibold mb-2">Pasos a Seguir</label>
                <textarea name="steps_to_follow" id="steps_to_follow" required class="w-full p-2 border border-blue-300 rounded"></textarea>
                <span class="error-message" id="steps_to_follow_error">Los pasos a seguir son obligatorios.</span>
            </div>
            <button type="submit" class="w-full bg-blue-600 text-white font-bold py-2 px-4 rounded hover:bg-blue-700 transition duration-300">Guardar Receta</button>
            <span class="success-message" id="success_message" style="display: none;">Su receta se guardó con éxito.</span>
        </form>
    </div>

    <script>
        document.getElementById('prescription-form').addEventListener('submit', function(event) {
            const date = document.getElementById('date').value;
            const medication = document.getElementById('medication').value;
            const description = document.getElementById('description').value;
            const stepsToFollow = document.getElementById('steps_to_follow').value;

            let valid = true;

            if (!date || new Date(date) < new Date()) {
                document.getElementById('date_error').style.display = 'block';
                valid = false;
            } else {
                document.getElementById('date_error').style.display = 'none';
            }

            if (!medication) {
                document.getElementById('medication_error').style.display = 'block';
                valid = false;
            } else {
                document.getElementById('medication_error').style.display = 'none';
            }

            if (!description) {
                document.getElementById('description_error').style.display = 'block';
                valid = false;
            } else {
                document.getElementById('description_error').style.display = 'none';
            }

            if (!stepsToFollow) {
                document.getElementById('steps_to_follow_error').style.display = 'block';
                valid = false;
            } else {
                document.getElementById('steps_to_follow_error').style.display = 'none';
            }

            if (valid) {
                document.getElementById('success_message').style.display = 'block';
                setTimeout(() => {
                    document.getElementById('success_message').style.display = 'none';
                }, 3000);
            } else {
                event.preventDefault();
            }
        });
    </script>
</body>
</html>