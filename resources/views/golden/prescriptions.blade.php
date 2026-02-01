<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            background-color: #f0f8ff; /* Light blue background */
            color: #333;
            font-family: Arial, sans-serif;
        }
        .container {
            background-color: #e6f7ff; /* Lighter blue container */
            border: 1px solid #b3e0ff;
            border-radius: 8px;
            padding: 20px;
        }
        .bg-white {
            background-color: #ffffff;
        }
        .text-blue-800 {
            color: #003366; /* Dark blue text */
        }
        .shadow-lg {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .rounded-lg {
            border-radius: 8px;
        }
        .p-6 {
            padding: 24px;
        }
        .mt-2 {
            margin-top: 8px;
        }
        .mt-6 {
            margin-top: 24px;
        }
        .mb-4 {
            margin-bottom: 16px;
        }
        .font-bold {
            font-weight: bold;
        }
        .font-semibold {
            font-weight: 600;
        }
        .text-gray-600 {
            color: #666;
        }
    </style>
</head>
<body>

<div class="container mx-auto mt-6">
    <h1 class="text-2xl font-bold text-blue-800 mb-4">Mis Recetas Médicas golden</h1>

    @if ($prescriptions->isEmpty())
        <p class="text-gray-600">No tienes recetas asignadas por el médico.</p>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach ($prescriptions as $prescription)
                <div class="bg-white shadow-lg rounded-lg p-6">
                    <h2 class="text-xl font-semibold text-blue-800">{{ $prescription->medication }}</h2>
                    <p class="mt-2 text-gray-600"><strong>Fecha:</strong> {{ $prescription->date }}</p>
                    <p class="mt-2 text-gray-600"><strong>Descripción:</strong> {{ $prescription->description }}</p>
                    <p class="mt-2 text-gray-600"><strong>Pasos a seguir:</strong> {{ $prescription->steps_to_follow }}</p>
                </div>
            @endforeach
        </div>
    @endif
</div>

</body>
</html>