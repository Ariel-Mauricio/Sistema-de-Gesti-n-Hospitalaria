<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Custom CSS -->
    <style>
        /* General Styling */
        body {
            font-family: 'Figtree', sans-serif;
            background-color:rgb(251, 251, 251);
            margin: 0;
            padding: 0;
            color: #333;
            line-height: 1.6;
        }

        /* Container for the form */
        .container {
            max-width: 900px;
            margin: 0 auto;
            padding: 0 15px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* Form Card */
        .form-card {
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 30px;
            margin-top: 50px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .form-card:hover {
            transform: scale(1.02);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        /* Header */
        .text-center h2 {
            font-size: 2.5rem;
            color: #4a90e2;
            margin-bottom: 10px;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
        }

        .text-center p {
            font-size: 1.2rem;
            color: #666;
            margin-bottom: 20px;
        }

        /* Form Inputs */
        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            display: inline-block;
        }

        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 1rem;
            background-color: #e0f2ff;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
            resize: vertical;
        }

        .form-control:focus {
            border-color: #4a90e2;
            outline: none;
            box-shadow: 0 0 5px rgba(74, 144, 226, 0.5);
        }

        /* Buttons */
        .btn {
            padding: 12px 30px;
            border-radius: 6px;
            font-size: 1rem;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease-in-out;
        }

        .btn-primary {
            background-color: #4a90e2;
            color: #fff;
            border: none;
        }

        .btn-primary:hover {
            background-color: #357abd;
            transform: scale(1.05);
        }

        .btn-secondary {
            background-color: #f0f0f0;
            color: #333;
            border: 1px solid #ddd;
        }

        .btn-secondary:hover {
            background-color: #ddd;
            transform: scale(1.05);
        }

        /* Footer */
        .form-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
        }

    </style>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-light">

    <div class="container py-5">
        <!-- Header -->
        <div class="text-center mb-4">
            <h2 class="display-4">Editar Cita</h2>
            <p class="lead">Actualiza la información de la cita de manera sencilla.</p>
        </div>

        <!-- Edit Appointment Form -->
        <div class="form-card shadow-lg p-4 bg-white rounded">
            <form action="{{ route('medico.update', $appointment->id) }}" method="POST">
                @csrf
                @method('PATCH')

                <div class="mb-3">
                    <label for="appointment_time" class="form-label">Fecha y Hora</label>
                    <input type="datetime-local" name="appointment_time" id="appointment_time" class="form-input" 
                           value="{{ old('appointment_time', \Carbon\Carbon::parse($appointment->appointment_time)->format('Y-m-d\TH:i')) }}" required>
                </div>
                <div class="form-group mb-3">
    <label for="comment" class="form-label">Comentario</label>
    <textarea name="comment" id="comment" rows="4" class="form-control">{{ old('comment', $appointment->comment) }}</textarea>
</div>


                <div class="form-footer">
                    <button type="submit" class="btn btn-primary">Actualizar Cita</button>
                    <a href="{{ route('medico.dashboard') }}" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Custom JS (Optional) -->
    <script src="{{ asset('js/scripts.js') }}"></script>
</body>
</html>
   