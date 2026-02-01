<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{ \Carbon\Carbon::parse(App\Models\Appointment::orderBy('created_at', 'desc')->first()->appointment_time ?? 'Sin asignar')->format('d/m/Y H:i') }}
                </div>
            </div>
        </div>
    </div>

    <script>
    document.querySelector('form[action="{{ route('user.update') }}"]').addEventListener('submit', function(event) {
        event.preventDefault();
        const appointmentTime = document.querySelector('input[name="appointment_time"]').value;
        const selectedDate = new Date(appointmentTime);
        const currentTime = new Date().toISOString().slice(0, 16);

        if (!appointmentTime) {
            alert('Por favor, selecciona una fecha y hora para la cita.');
            return;
        }

        if (appointmentTime < currentTime) {
            alert('No puedes agendar una cita en una fecha y hora pasada.');
            return;
        }

        alert('Información bancaria actualizada con éxito.');
        this.submit();
    });
    </script>
</x-app-layout>
