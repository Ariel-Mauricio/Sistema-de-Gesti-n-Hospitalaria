@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <h2 class="text-3xl font-bold mb-6 text-center text-blue-800">Editar Cita 📝</h2>

        <!-- Edit Appointment Form -->
        <form action="{{ route('medico.update', $appointment->id) }}" method="POST" class="bg-white p-8 rounded-lg shadow-lg">
            @csrf
            @method('PATCH')

            <div class="form-group mb-4">
                <label for="appointment_time" class="form-label text-blue-700 font-semibold">Fecha y Hora</label>
                <input type="datetime-local" name="appointment_time" id="appointment_time" class="form-control w-full p-3 border border-blue-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                       value="{{ old('appointment_time', \Carbon\Carbon::parse($appointment->appointment_time)->format('Y-m-d\TH:i')) }}" required>
            </div>

            <div class="form-group mb-4">
                <label for="comment" class="form-label text-blue-700 font-semibold">Comentario</label>
                <textarea name="comment" id="comment" rows="4" class="form-control w-full p-3 border border-blue-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('comment', $appointment->comment) }}</textarea>
            </div>

            <div class="d-flex justify-content-between">
                <button type="submit" class="btn btn-primary bg-blue-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-blue-700 transition duration-300 transform hover:scale-105">Actualizar Cita</button>
                <a href="{{ route('medico.dashboard') }}" class="btn btn-secondary bg-gray-600 text-white font-bold py-2 px-4 rounded hover:bg-gray-500 transition duration-300 transform hover:scale-105">Cancelar</a>
            </div>
        </form>
    </div>
@endsection
