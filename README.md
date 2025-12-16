# 🚀 SocialNet - Sistema de Gestión Académica

SocialNet es una demo web diseñada para la gestión de alumnos. Este proyecto implementa una arquitectura híbrida robusta: un panel administrativo dinámico con **Livewire** y una **API RESTful** documentada con Swagger.

## 🛠️ Stack Tecnológico

El proyecto está construido sobre **Laravel 12** utilizando contenedores Docker para un entorno de desarrollo consistente.

* **Backend:** PHP 8.3, Laravel 12.
* **Base de Datos:** MySQL 8.0.
* **Frontend:** Livewire 3, Tailwind CSS, Blade.
* **API:** Laravel Sanctum (Auth), API Resources, Policies.
* **Documentación:** Swagger (OpenAPI 3.0) con L5-Swagger.
* **Testing:** Pest PHP.
* **Infraestructura:** Docker & Docker Compose (Nginx, PHP-FPM, MySQL, PHPMyAdmin).

---

## ⚙️ Instalación y Puesta en Marcha

Sigue estos pasos para levantar el proyecto en tu entorno local.

### 1. Clonar el repositorio

```bash
git clone <URL_DEL_REPOSITORIO>
cd socialnet
```

### 2. Configurar variables de entorno

Copia el archivo de ejemplo para crear tu configuración local:

```bash
cp .env.example .env
```

> **Importante:** Asegúrate de que las credenciales de base de datos en el archivo `.env` coincidan con las de tu `docker-compose.yml` (Generalmente `DB_HOST=socialnet-db`).

### 3. Levantar contenedores Docker

Levanta la infraestructura completa con Docker Compose:

```bash
docker-compose up -d
```

### 4. Instalar dependencias y preparar la App

Ejecuta los siguientes comandos para instalar las dependencias de PHP y configurar la base de datos dentro del contenedor:

```bash
# Instalar dependencias de backend
docker-compose exec socialnet-app composer install

# Generar clave de encriptación de Laravel
docker-compose exec socialnet-app php artisan key:generate

# Correr migraciones y seeders (Datos de prueba iniciales)
docker-compose exec socialnet-app php artisan migrate --seed

# Generar la documentación de la API (Swagger)
docker-compose exec socialnet-app php artisan l5-swagger:generate
```

### 5. Frontend (Opcional)

Si necesitas compilar los assets de CSS/JS (Tailwind/Vite):

```bash
docker-compose exec socialnet-app npm install
docker-compose exec socialnet-app npm run build
```

🚀 **¡Listo!** Accede a la aplicación en: **http://localhost:8080**

---

## 📖 Documentación de la API (Swagger)

La API cuenta con documentación interactiva bajo el estándar OpenAPI. Puedes probar los endpoints directamente desde el navegador, ver los esquemas de datos y las respuestas de error.

👉 **URL de la documentación:** [http://localhost:8080/api/documentation](http://localhost:8080/api/documentation)

### Endpoints Principales:

* `POST /api/login`: Obtener token Bearer.
* `GET /api/students`: Listado de estudiantes (paginado).
* `POST /api/students`: Crear estudiante.
* `GET /api/students/{id}`: Ver detalle.
* `PUT /api/students/{id}`: Actualizar.
* `DELETE /api/students/{id}`: Eliminar.

### 🔐 Cómo autenticarse en Swagger

Para probar los endpoints protegidos dentro de la documentación:
1.  Ejecuta el endpoint `/api/login` con un usuario válido.
2.  Copia el `access_token` de la respuesta JSON.
3.  Haz clic en el botón **Authorize** (arriba a la derecha).
4.  Pega el token y confirma.

---

## ✅ Tests Automatizados

El proyecto utiliza **Pest PHP** para pruebas de integración (Feature Tests), asegurando la calidad del código, las validaciones y la seguridad de la API.

Para ejecutar la suite completa de pruebas:

```bash
docker-compose exec socialnet-app php artisan test
```

Para ejecutar solamente los tests del módulo de Estudiantes:

```bash
docker-compose exec socialnet-app php artisan test --filter=StudentTest
```

---

## 📂 Estructura del Proyecto

La arquitectura sigue las mejores prácticas de Laravel:

* `app/Http/Controllers/Api`: Controladores de la API.
* `app/Http/Resources`: Transformación de datos JSON (API Resources).
* `app/Http/Requests`: Validaciones de formularios (Form Requests).
* `app/Services`: Lógica de negocio (Service Pattern).
* `tests/Feature/Api`: Tests de integración de la API con Pest.
* `docker/`: Configuración de Nginx, PHP y Dockerfile.

---

## 👤 Autor

Desarrollado con ❤️ por **Roberto** como parte de su portfolio profesional Full Stack.