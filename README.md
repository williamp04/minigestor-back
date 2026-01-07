<p align="center"> <a href="https://laravel.com" target="_blank"> <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="300" alt="Laravel Logo"> </a> </p> <h1 align="center">Mini Gestor de Tareas - Backend</h1>

Desarrollado por William Pinto
GitHub: https://github.com/williamp04

LinkedIn: https://www.linkedin.com/in/william-pg/

Este proyecto es el backend del Mini Gestor de Tareas, construido con Laravel. Proporciona la API para la gestión de usuarios, tareas y autenticación.

Tecnologías utilizadas

Laravel 10

PHP 8

Composer para gestión de dependencias

MySQL / SQLite para base de datos

JWT / Sanctum para autenticación de usuarios

Postman para pruebas de API

Requisitos

PHP >= 8.1

Composer

MySQL / MariaDB

Node.js (opcional si se requiere frontend integrado)

Instalación

Clonar el repositorio:

git clone https://github.com/williamp04/mini-gestor-backend.git
cd mini-gestor-backend


Instalar dependencias de Composer:

composer install


Copiar archivo de entorno y configurarlo:

cp .env.example .env


Configurar la base de datos en .env:

DB_CONNECTION=mysql
DB_HOST=srv1167.hstgr.io
DB_PORT=3306
DB_DATABASE=u580843039_minigestor
DB_USERNAME=u580843039_minigestor
DB_PASSWORD=UDA7>2V:r


Generar la key de Laravel:

php artisan key:generate


Ejecutar migraciones:

php artisan migrate


(Opcional) Poblar datos de prueba con seeders:

php artisan db:seed


Iniciar el servidor de desarrollo:

php artisan serve


El backend quedará corriendo por defecto en http://127.0.0.1:8000
.

Endpoints principales

Todos los endpoints protegidos requieren autenticación con token JWT o Sanctum.

Método	Endpoint	Descripción
POST	/api/auth/login	Iniciar sesión y obtener token
POST	/api/auth/register	Registrar usuario
GET	/api/users	Listar todos los usuarios
GET	/api/users/{id}	Información de usuario por ID
PUT	/api/users/{id}	Actualizar información del usuario
GET	/api/tasks	Listar tareas
POST	/api/tasks	Crear tarea
PUT	/api/tasks/{id}	Actualizar tarea
DELETE	/api/tasks/{id}	Eliminar tarea
Estructura del proyecto
/app
  /Http
    /Controllers   # Controladores de API
  /Models           # Modelos de base de datos
/routes
  api.php           # Rutas de la API
/database
  /migrations       # Migraciones de base de datos
  /seeders          # Datos de prueba

Cómo usar

Iniciar el servidor Laravel (php artisan serve)

Configurar el frontend para apuntar a http://127.0.0.1:8000/api

Usar Postman o frontend para probar la API de usuarios y tareas

Acerca de Laravel

Laravel es un framework web con una sintaxis elegante y expresiva. Facilita tareas comunes en muchos proyectos web, tales como:

Motor de routing simple y rápido

Contenedor de inyección de dependencias

ORM intuitivo y expresivo para bases de datos

Migraciones de esquemas de base de datos

Procesamiento robusto de jobs en segundo plano

Broadcast de eventos en tiempo real

Más información: Documentación de Laravel

Autor

William Pinto
GitHub: https://github.com/williamp04

LinkedIn: https://www.linkedin.com/in/william-pg/