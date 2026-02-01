<html lang="es">
 <head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>
   Sistema de Gestión Médica
  </title>
  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com">
  </script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400..700;1,400..700&amp;display=swap" rel="stylesheet"/>
 </head>
 <body class="bg-blue-50 font-sans leading-normal tracking-normal">
  <!-- Navigation -->
  <nav class="bg-blue-800 p-4">
   <div class="container mx-auto flex justify-between items-center">
    <a class="text-white text-2xl font-bold" href="#">
     Nombre del Proyecto
    </a>
   <button class="text-white block lg:hidden" id="menu-button">
    <i class="fas fa-bars">
    </i>
   </button>
    <div class="hidden lg:flex lg:items-center lg:w-auto w-full" id="menu">
     <ul class="lg:flex items-center justify-between text-base text-white pt-4 lg:pt-0">
      <li>
       <a class="lg:p-4 py-3 px-0 block" href="#">
        Home
       </a>
      </li>
      <li>
       <a class="lg:p-4 py-3 px-0 block" href="#servicios">
        Servicios
       </a>
      </li>
      <li>
      <a class="lg:p-4 py-3 px-0 block" href="https://wa.me/593997946898?text=Hola%20necesito%20informacion" target="_blank">
    <i class="fab fa-whatsapp"></i>
    WhatsApp
</a>
      </li>
      <li>
       <a class="lg:p-4 py-3 px-0 block" href="{{ route('login') }}">
        Iniciar Sesión
       </a>
      </li>
      <li>
       <a class="lg:p-4 py-3 px-0 block" href="{{ route('register') }}">
        Registrarse
       </a>
      </li>
     </ul>
    </div>
   </div>
  </nav>
  <!-- Carousel -->
  <div class="relative" data-bs-ride="carousel" id="carouselExampleFade">
   <div class="carousel-inner relative w-full overflow-hidden">
    <div class="carousel-item active relative float-left w-full">
     <img alt="Imagen de fondo con un hospital moderno" class="block w-full" src="https://rosenotaryservices.com/wp-content/uploads/2020/04/Fotosearch_k6381076.jpg"/>
     <div class="absolute inset-0 bg-blue-900 bg-opacity-50 flex items-center justify-center">
      <h1 class="text-white text-4xl font-bold">
       Tu salud, nuestra prioridad.
      </h1>
     </div>
    </div>
    <div class="carousel-item relative float-left w-full">
     <img alt="Imagen de fondo con un equipo médico" class="block w-full" src="https://cdn.lecturio.com/assets/Featured-image-Student-Blog-Hospital-Team.jpg"/>
     <div class="absolute inset-0 bg-blue-900 bg-opacity-50 flex items-center justify-center">
      <h1 class="text-white text-4xl font-bold">
       Atención personalizada.
      </h1>
     </div>
    </div>
    <div class="carousel-item relative float-left w-full">
     <img alt="Imagen de fondo con tecnología médica avanzada" class="block w-full" src="https://th.bing.com/th/id/R.af3baa15602228f681100c73d6f4228d?rik=6yVFPMFX%2buLFiQ&amp;pid=ImgRaw&amp;r=0"/>
     <div class="absolute inset-0 bg-blue-900 bg-opacity-50 flex items-center justify-center">
      <h1 class="text-white text-4xl font-bold">
       Innovación en salud.
      </h1>
     </div>
    </div>
   </div>
   <button class="carousel-control-prev absolute top-0 bottom-0 flex items-center justify-center p-0 text-center border-0 hover:outline-none hover:no-underline focus:outline-none focus:no-underline left-0" data-bs-slide="prev" data-bs-target="#carouselExampleFade" type="button">
    <span aria-hidden="true" class="carousel-control-prev-icon inline-block bg-no-repeat">
    </span>
    <span class="visually-hidden">
     Previous
    </span>
   </button>
   <button class="carousel-control-next absolute top-0 bottom-0 flex items-center justify-center p-0 text-center border-0 hover:outline-none hover:no-underline focus:outline-none focus:no-underline right-0" data-bs-slide="next" data-bs-target="#carouselExampleFade" type="button">
    <span aria-hidden="true" class="carousel-control-next-icon inline-block bg-no-repeat">
    </span>
    <span class="visually-hidden">
     Next
    </span>
   </button>
  </div>
  <!-- Main Content -->
  <div class="container mx-auto py-8">
   <!-- Vision and Mission -->
   <div class="flex flex-wrap mb-8">
    <div class="w-full md:w-1/2 p-4">
     <h2 class="text-3xl font-bold text-blue-800 mb-4">
      Visión
     </h2>
     <p class="text-gray-700">
      Ser la plataforma líder en el apoyo y seguimiento de tratamientos médicos personalizados, facilitando una comunicación efectiva y segura entre pacientes, doctores y administradores de la salud. Aspiramos a mejorar la calidad de vida de nuestros usuarios al ofrecer una gestión médica centralizada, confiable y accesible, contribuyendo al bienestar y salud de la sociedad.
     </p>
    </div>
    <div class="w-full md:w-1/2 p-4">
     <img alt="Imagen representativa de la visión de la empresa, mostrando un futuro brillante y saludable" class="rounded-lg shadow-lg" src="https://th.bing.com/th/id/OIP.8GBblArNrwqKHLt7vHgDaQHaE8?rs=1&amp;pid=ImgDetMain"/>
    </div>
    <div class="w-full md:w-1/2 p-4">
     <img alt="Imagen representativa de la misión de la empresa, mostrando atención médica personalizada" class="rounded-lg shadow-lg" src="https://gooapps.es/wp-content/uploads/2023/03/tipos-de-sistemas-de-gestion-de-hospitales.png"/>
    </div>
    <div class="w-full md:w-1/2 p-4">
     <h2 class="text-3xl font-bold text-blue-800 mb-4">
      Misión
     </h2>
     <p class="text-gray-700">
      Proveer una plataforma integral y segura que permita a pacientes, doctores y administradores gestionar eficientemente la información médica, incluyendo prescripciones, tratamientos y datos médicos personales. Nuestro compromiso es simplificar y mejorar la experiencia de los usuarios en el acceso y monitoreo de su salud, facilitando la interacción con profesionales médicos y promoviendo una atención de calidad en cada etapa del proceso de cuidado.
     </p>
    </div>
   </div>
   <!-- Services -->
   <div class="mb-8" id="servicios">
    <h2 class="text-3xl font-bold text-blue-800 mb-4 text-center">
     Nuestros Servicios
    </h2>
    <div class="flex flex-wrap justify-center">
     <div class="max-w-sm rounded overflow-hidden shadow-lg m-4">
      <img alt="Imagen representativa de atención médica 24 horas" class="w-full" src="https://th.bing.com/th/id/OIP.35BnPMLR_k5OtUxjIs-YVQHaE8?rs=1&amp;pid=ImgDetMain"/>
      <div class="px-6 py-4">
       <div class="font-bold text-xl mb-2">
        Atención 24h
       </div>
       <p class="text-gray-700 text-base">
        Atención médica disponible las 24 horas del día, los 7 días de la semana.
       </p>
      </div>
     </div>
     <div class="max-w-sm rounded overflow-hidden shadow-lg m-4">
      <img alt="Imagen representativa de médicos especializados" class="w-full" src="https://th.bing.com/th/id/R.292388053ccb17e42408da4b2814f1a8?rik=iYPDlTX13VKnsg&amp;pid=ImgRaw&amp;r=0"/>
      <div class="px-6 py-4">
       <div class="font-bold text-xl mb-2">
        Médicos especializados
       </div>
       <p class="text-gray-700 text-base">
        Contamos con un equipo de médicos altamente especializados en diversas áreas.
       </p>
      </div>
     </div>
     <div class="max-w-sm rounded overflow-hidden shadow-lg m-4">
      <img alt="Imagen representativa de inteligencia artificial en medicina" class="w-full" src="https://th.bing.com/th/id/R.42457435386ef555450439c2988739f0?rik=2TYRC8Gg6vTiFA&amp;pid=ImgRaw&amp;r=0"/>
      <div class="px-6 py-4">
       <div class="font-bold text-xl mb-2">
        Doctora IA
       </div>
       <p class="text-gray-700 text-base">
        Utilizamos inteligencia artificial para mejorar la precisión y eficiencia en los diagnósticos.
       </p>
      </div>
     </div>
     <div class="max-w-sm rounded overflow-hidden shadow-lg m-4">
      <img alt="Imagen representativa de historial médico" class="w-full" src="https://th.bing.com/th/id/OIP.m4q4boktbYmq7wCmZeElUgHaEK?rs=1&pid=ImgDetMain"/>
      <div class="px-6 py-4">
       <div class="font-bold text-xl mb-2">
        Historial Médico
       </div>
       <p class="text-gray-700 text-base">
        Acceso fácil y seguro a tu historial médico completo.
       </p>
      </div>
     </div>
     <div class="max-w-sm rounded overflow-hidden shadow-lg m-4">
      <img alt="Imagen representativa de telemedicina" class="w-full" src="https://th.bing.com/th/id/OIP.dNFrZ3FMmj55bUoRCQRFLwHaE8?rs=1&pid=ImgDetMain"/>
      <div class="px-6 py-4">
       <div class="font-bold text-xl mb-2">
        Telemedicina
       </div>
       <p class="text-gray-700 text-base">
        Consultas médicas a distancia a través de videollamadas.
       </p>
      </div>
     </div>
     <div class="max-w-sm rounded overflow-hidden shadow-lg m-4">
      <img alt="Imagen representativa de recordatorios de medicación" class="w-full" src="https://th.bing.com/th/id/R.bf983fb30330dea4ffb424a68489813d?rik=hJ2UcpxA%2bEefoA&pid=ImgRaw&r=0"/>
      <div class="px-6 py-4">
       <div class="font-bold text-xl mb-2">
        Recordatorios de Medicación
       </div>
       <p class="text-gray-700 text-base">
        Recibe recordatorios para tomar tus medicamentos a tiempo.
       </p>
      </div>
     </div>
    </div>
   </div>
   <!-- Plans -->
   <div class="mb-8">
    <h2 class="text-3xl font-bold text-blue-800 mb-4 text-center">
     Nuestros Planes
    </h2>
    <div class="flex flex-wrap justify-center">
     <div class="w-full md:w-1/2 lg:w-1/3 p-4">
      <div class="bg-white rounded-lg shadow-lg overflow-hidden transform transition duration-500 hover:scale-105">
       <div class="bg-blue-800 p-4 text-center">
        <h3 class="text-2xl font-bold text-white mb-2">
         Silver
        </h3>
        <p class="text-blue-200">
         Plan básico con acceso a servicios esenciales.
        </p>
       </div>
       <div class="p-4">
        <ul class="list-disc list-inside text-gray-700 mb-4">
         <li>
          Consultas médicas ilimitadas
         </li>
         <li>
          Acceso a historial médico
         </li>
         <li>
          Soporte 24/7
         </li>
         
         
        </ul>
        <img alt="Imagen representativa del plan Silver" class="rounded-lg shadow-lg" src="https://www.tevafarmacia.es/sites/default/files/las-5-mejores-apps-para-recordar-tomar-la-medicacion.jpg"/>
       </div>
       <div class="bg-blue-800 p-4 text-center">
        <span class="text-3xl font-bold text-white">
         $0
        </span>
        <span class="text-blue-200">
         
        </span>
       </div>
      </div>
     </div>
     <div class="w-full md:w-1/2 lg:w-1/3 p-4">
      <div class="bg-white rounded-lg shadow-lg overflow-hidden transform transition duration-500 hover:scale-105">
       <div class="bg-yellow-500 p-4 text-center">
        <h3 class="text-2xl font-bold text-white mb-2">
         Gold
        </h3>
        <p class="text-yellow-200">
         Plan avanzado con servicios premium.
        </p>
       </div>
       <div class="p-4">
        <ul class="list-disc list-inside text-gray-700 mb-4">
         <li>
          Consultas médicas ilimitadas
         </li>
         <li>
          Acceso a historial médico
         </li>
         <li>
          Soporte 24/7
         </li>
         <li>
          Acceso a médicos especializados
         </li>
         <li>
          Descuentos en tratamientos
         </li>
         </li>
        </ul>
        <img alt="Imagen representativa del plan Gold" class="rounded-lg shadow-lg" src="https://th.bing.com/th/id/OIP.nnIMJZffNUeiQoRhHtkgZQHaE7?rs=1&pid=ImgDetMain"/>
       </div>
       <div class="bg-yellow-500 p-4 text-center">
        <span class="text-3xl font-bold text-white">
         $49
        </span>
        <span class="text-yellow-200">
         
        </span>
       </div>
      </div>
     </div>
    </div>
   </div>
  </div>
  <!-- Footer -->
  <footer class="bg-blue-800 text-white py-8">
   <div class="container mx-auto text-center">
    <div class="mb-4">
     <h3 class="text-2xl font-bold">
      Contactos
     </h3>
     <p>
      Teléfono: 0997946898
     </p>
     <p>
      Email: contacto@gestionmedica.com
     </p>
     <div class="flex justify-center mt-4">
      <a class="mx-2" href="https://www.facebook.com" target="_blank">
       <i class="fab fa-facebook-f text-2xl">
       </i>
      </a>
      <a class="mx-2" href="https://www.twitter.com" target="_blank">
       <i class="fab fa-twitter text-2xl">
       </i>
      </a>
      <a class="mx-2" href="https://www.instagram.com" target="_blank">
       <i class="fab fa-instagram text-2xl">
       </i>
      </a>
      <a class="mx-2" href="https://www.linkedin.com" target="_blank">
       <i class="fab fa-linkedin-in text-2xl">
       </i>
      </a>
     </div>
    </div>
    <div>
        <p class="text-sm">
            © 2024 Todos los Derechos Reservados
        </p>
     <p>
      © 2024 Todos los Derechos Reservados
     </p>
    </div>
   </div>
  </footer>
<script>
 document.getElementById('menu-button').addEventListener('click', function() {
   var menu = document.getElementById('menu');
   if (menu.classList.contains('hidden')) {
     menu.classList.remove('hidden');
   } else {
     menu.classList.add('hidden');
   }
 });
</script>
</body>
 
<!-- Media Queries for Responsiveness -->
<style>
 @media (max-width: 768px) {
    .carousel-item h1 {
     font-size: 2xl;
    }
    .nav ul {
     flex-direction: column;
    }
    .nav ul li {
     margin-bottom: 10px;
    }
 }
 @media (max-width: 640px) {
    .carousel-item h1 {
     font-size: xl;
    }
    .nav ul {
     flex-direction: column;
    }
    .nav ul li {
     margin-bottom: 8px;
    }
 }
 @media (max-width: 768px) {
    #menu-button {
        display: block;
    }
    #menu {
        display: none;
    }
    #menu.hidden {
        display: block;
    }
 }
 @media (min-width: 769px) {
    #menu-button {
        display: none;
    }
    #menu {
        display: flex;
    }
 }
/* Additional Styles for Better Appearance */
body {
    font-family: 'Lora', serif;
}

.nav a {
    transition: color 0.3s ease;
}

.nav a:hover {
    color: #ffeb3b;
}

.carousel-item img {
    height: 500px;
    object-fit: cover;
}

.carousel-item h1 {
    font-size: 3rem;
}

@media (max-width: 768px) {
    .carousel-item h1 {
        font-size: 2rem;
    }
}

@media (max-width: 640px) {
    .carousel-item h1 {
        font-size: 1.5rem;
    }
}

footer a {
    transition: color 0.3s ease;
}

footer a:hover {
    color: #ffeb3b;
}
</style>
</html>

