<html lang="en">
 <head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <meta content="ie=edge" http-equiv="X-UA-Compatible"/>
  <title>
   Sistema Hospitalario
  </title>
  <script src="https://cdn.tailwindcss.com">
  </script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&amp;display=swap" rel="stylesheet"/>
  <style>
   body {
            font-family: 'Poppins', sans-serif;
        }
        .content {
            animation: fadeIn 1s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
  </style>
 </head>
 <body class="bg-gray-100 flex items-center justify-center min-h-screen">
  <div class="content bg-white rounded-lg shadow-lg overflow-hidden max-w-4xl w-full flex flex-col md:flex-row">
   <!-- Login Section -->
   <div class="login-section flex-1 p-8 bg-gray-50">
    <div class="login-header text-center mb-6">
     <h2 class="text-2xl font-semibold text-blue-600">
      Iniciar Sesión
     </h2>
     <p class="text-gray-600">
      Accede a tu cuenta para gestionar servicios médicos 💊
     </p>
    </div>
    <form action="{{ route('login') }}" method="POST">
     @csrf
     <div class="mb-4">
      <label class="block text-gray-700" for="email">
       {{ __('Email') }}
      </label>
      <input autocomplete="username" autofocus="" class="form-control w-full p-3 mt-2 bg-green-50 rounded-lg border-none focus:ring-2 focus:ring-blue-300" id="email" name="email" required="" type="email" value="{{ old('email') }}"/>
      @error('email')
      <span class="text-red-500 text-sm mt-2">
       {{ $message }}
      </span>
      @enderror
     </div>
     <div class="mb-4">
      <label class="block text-gray-700" for="password">
       {{ __('Password') }}
      </label>
      <input autocomplete="current-password" class="form-control w-full p-3 mt-2 bg-green-50 rounded-lg border-none focus:ring-2 focus:ring-blue-300" id="password" name="password" required="" type="password"/>
      @error('password')
      <span class="text-red-500 text-sm mt-2">
       {{ $message }}
      </span>
      @enderror
     </div>
     <div class="mb-4 flex items-center">
      <input class="form-check-input mr-2" id="remember_me" name="remember" type="checkbox"/>
      <label class="text-gray-700" for="remember_me">
       {{ __('Remember me') }}
      </label>
     </div>
     <div class="flex justify-between items-center mb-4">
      @if (Route::has('password.request'))
      <a class="text-blue-600 hover:underline" href="{{ route('password.request') }}">
       {{ __('Forgot your password?') }}
      </a>
      @endif
      <button class="btn btn-primary bg-blue-600 text-white py-2 px-6 rounded-full hover:bg-blue-700 transition-transform transform hover:scale-105" type="submit">
       {{ __('Log in') }}
      </button>
     </div>
     <div class="text-center">
      <a class="btn btn-secondary bg-gray-300 text-gray-700 py-2 px-6 rounded-full hover:bg-gray-400 transition-transform transform hover:scale-105" href="{{ url('/') }}">
       Regresar
      </a>
     </div>
    </form>
   </div>
   <!-- Info Section -->
   <div class="info-section flex-1 p-8 bg-gradient-to-r from-blue-600 to-blue-500 text-white flex flex-col justify-center text-center">
    <h1 class="text-3xl font-semibold mb-4">
     ¡Bienvenidos al Sistema Hospitalario! 🏥
    </h1>
    <p class="text-lg mb-6">
     Tu portal para gestionar servicios de salud de manera rápida y sencilla:
    </p>
    <ul class="list-none mb-6">
     <li class="flex items-center mb-2">
      <i class="fas fa-check-circle mr-2">
      </i>
      Reservar citas médicas 🗓️
     </li>
     <li class="flex items-center mb-2">
      <i class="fas fa-check-circle mr-2">
      </i>
      Consultar a especialistas 👨‍⚕️
     </li>
     <li class="flex items-center mb-2">
      <i class="fas fa-check-circle mr-2">
      </i>
      Revisar tu historial médico 📋
     </li>
     <li class="flex items-center mb-2">
      <i class="fas fa-check-circle mr-2">
      </i>
      Acceder a servicios de emergencia 🚑
     </li>
    </ul>
    <img alt="Servicios hospitalarios con ilustraciones de médicos y pacientes" class="rounded-lg shadow-lg" src="https://th.bing.com/th/id/OIP.qFzo9WyZ2hG_yszxw4FXuQHaE8?rs=1&pid=ImgDetMain"/>
   </div>
  </div>
 </body>
</html>
