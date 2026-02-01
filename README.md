<p align="center">
  <img src="https://img.icons8.com/color/200/hospital-3.png" alt="Hospital Logo" width="150"/>
</p>

<h1 align="center">🏥 Sistema de Gestión Hospitalaria</h1>

<p align="center">
  <strong>Sistema integral para la administración de hospitales y clínicas</strong>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-10.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel"/>
  <img src="https://img.shields.io/badge/PHP-8.1+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP"/>
  <img src="https://img.shields.io/badge/TailwindCSS-3.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white" alt="Tailwind"/>
  <img src="https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL"/>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Status-Activo-success?style=flat-square" alt="Status"/>
  <img src="https://img.shields.io/badge/License-MIT-blue?style=flat-square" alt="License"/>
  <img src="https://img.shields.io/badge/Version-1.0.0-orange?style=flat-square" alt="Version"/>
</p>

---

## 📋 Descripción

Sistema de Gestión Hospitalaria es una aplicación web completa desarrollada con **Laravel 10** que permite administrar de manera eficiente todas las operaciones de un centro médico u hospital. Incluye gestión de pacientes, médicos, citas médicas, historiales clínicos y prescripciones.

## ✨ Características Principales

### 👥 Gestión de Usuarios
- 🔐 Sistema de autenticación seguro con roles (Admin, Médico, Paciente)
- 👤 Perfiles de usuario personalizables
- 🎫 Control de acceso basado en roles

### 👨‍⚕️ Gestión de Médicos
- 📝 Registro y administración de médicos
- 🏷️ Asignación de especialidades
- 📅 Gestión de horarios y disponibilidad

### 📅 Gestión de Citas
- 🗓️ Programación de citas médicas
- ✏️ Edición y cancelación de citas
- 🔔 Seguimiento del estado de las citas

### 📋 Historiales Clínicos
- 📖 Registro completo del historial médico del paciente
- 🩺 Diagnósticos y tratamientos
- 📊 Seguimiento de evolución del paciente

### 💊 Prescripciones Médicas
- 📝 Generación de recetas médicas
- 💉 Control de medicamentos prescritos
- 📄 Historial de prescripciones

## 🛠️ Tecnologías Utilizadas

| Tecnología | Descripción |
|------------|-------------|
| **Laravel 10** | Framework PHP para el backend |
| **PHP 8.1+** | Lenguaje de programación |
| **MySQL** | Base de datos relacional |
| **Tailwind CSS** | Framework CSS para estilos |
| **Vite** | Bundler para assets |
| **Laravel Breeze** | Autenticación |
| **Blade** | Motor de plantillas |

## 📁 Estructura del Proyecto

```
├── app/
│   ├── Http/
│   │   ├── Controllers/     # Controladores de la aplicación
│   │   ├── Middleware/      # Middlewares personalizados
│   │   └── Requests/        # Form Requests para validación
│   ├── Models/              # Modelos Eloquent
│   │   ├── User.php
│   │   ├── Doctor.php
│   │   ├── Appointment.php
│   │   ├── HistorialClinico.php
│   │   └── Prescription.php
│   └── Policies/            # Políticas de autorización
├── database/
│   ├── migrations/          # Migraciones de base de datos
│   └── seeders/             # Seeders para datos de prueba
├── resources/
│   └── views/
│       ├── admin/           # Vistas del panel de administración
│       ├── medico/          # Vistas para médicos
│       ├── user/            # Vistas para pacientes
│       └── layouts/         # Plantillas base
└── routes/
    ├── web.php              # Rutas web
    └── api.php              # Rutas API
```

## 🚀 Instalación

### Prerrequisitos

- PHP >= 8.1
- Composer
- Node.js y NPM
- MySQL o MariaDB
- Git

### Pasos de Instalación

1. **Clonar el repositorio**
```bash
git clone https://github.com/TU_USUARIO/Sistema-de-Gesti-n-Hospitalaria.git
cd Sistema-de-Gesti-n-Hospitalaria
```

2. **Instalar dependencias de PHP**
```bash
composer install
```

3. **Instalar dependencias de Node.js**
```bash
npm install
```

4. **Configurar el archivo de entorno**
```bash
cp .env.example .env
php artisan key:generate
```

5. **Configurar la base de datos en el archivo `.env`**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hospital_db
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_contraseña
```

6. **Ejecutar las migraciones**
```bash
php artisan migrate
```

7. **Compilar los assets**
```bash
npm run build
```

8. **Iniciar el servidor de desarrollo**
```bash
php artisan serve
```

9. **Acceder a la aplicación**
```
http://localhost:8000
```

## 👤 Roles de Usuario

| Rol | Descripción | Permisos |
|-----|-------------|----------|
| **Administrador** | Gestión completa del sistema | Crear/editar usuarios, médicos, ver reportes |
| **Médico** | Atención de pacientes | Gestionar citas, historiales, prescripciones |
| **Paciente** | Usuario final | Ver citas, historial, prescripciones |

## 📸 Capturas de Pantalla

<p align="center">
  <i>Dashboard del Administrador - Panel de control principal</i>
</p>

<p align="center">
  <i>Gestión de Citas - Visualización y programación</i>
</p>

## 🤝 Contribución

Las contribuciones son bienvenidas. Para contribuir:

1. Haz un Fork del proyecto
2. Crea una rama para tu feature (`git checkout -b feature/AmazingFeature`)
3. Realiza tus cambios y haz commit (`git commit -m 'Add: AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abre un Pull Request

## 📄 Licencia

Este proyecto está bajo la Licencia MIT. Consulta el archivo [LICENSE](LICENSE) para más detalles.

## 📞 Contacto

Si tienes preguntas o sugerencias, no dudes en abrir un issue en el repositorio.

---

<p align="center">
  <strong>⭐ Si este proyecto te ha sido útil, considera darle una estrella ⭐</strong>
</p>

<p align="center">
  Desarrollado con ❤️ usando Laravel
</p>