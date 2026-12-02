# API de estudiantes — III-UNIDAD-ISC305

API CRUD de estudiantes en Laravel 13 para la asignatura **ISC-305 Programación Web**. Responde únicamente en JSON (sin vistas Blade) y trabaja con datos ficticios. Es un proyecto independiente de la API de personas (`backend/`): tiene su propia base de datos y se ejecuta en el puerto **8001**.

## Requisitos

- PHP 8.3 o superior, con las extensiones que requiere Laravel y `pdo_mysql`
- Composer 2
- Git
- MySQL activo (por ejemplo, el de XAMPP)
- Postman (para probar los endpoints)

## Estructura del repositorio

```
III-UNIDAD-ISC305/
├── README.md
├── postman/               Colección de Postman exportada (JSON)
├── backend/               API de personas (puerto 8000)
└── backend-estudiantes/   API de estudiantes (puerto 8001)
```

Todos los comandos de `php artisan` de esta API se ejecutan dentro de `backend-estudiantes/`.

## Configuración de MySQL

1. Cree la base de datos:

   ```sql
   CREATE DATABASE isc305_estudiantes
   CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

2. Copie `backend-estudiantes/.env.example` como `backend-estudiantes/.env` y reemplace el usuario y la contraseña por los de su MySQL local:

   ```env
   APP_NAME="API Estudiantes ISC305"
   APP_URL=http://127.0.0.1:8001
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=isc305_estudiantes
   DB_USERNAME=TU_USUARIO_MYSQL
   DB_PASSWORD="TU_CLAVE_MYSQL"
   SESSION_DRIVER=file
   CACHE_STORE=file
   QUEUE_CONNECTION=sync
   ```

   El archivo `.env` contiene credenciales locales y **no se publica** en el repositorio.

## Instalación y ejecución

Desde la raíz del repositorio:

```bash
cd backend-estudiantes
composer install
cp .env.example .env      # luego edite DB_USERNAME y DB_PASSWORD
php artisan key:generate
php artisan config:clear
php artisan migrate
php artisan serve --port=8001
```

La API queda disponible en `http://127.0.0.1:8001`. Se usa el puerto 8001 para que pueda ejecutarse al mismo tiempo que la API de personas (8000).

## Endpoints

Las rutas de `routes/api.php` llevan el prefijo `/api` automáticamente. En todas las solicitudes envíe el encabezado `Accept: application/json`; en POST y PUT agregue también `Content-Type: application/json`.

| Método | Ruta | Descripción | Respuesta esperada |
|--------|------|-------------|--------------------|
| GET | `/api/hola` | Mensaje de bienvenida | 200 |
| GET | `/api/estudiantes` | Lista todos los estudiantes | 200 (arreglo, vacío si no hay registros) |
| GET | `/api/estudiantes/{id}` | Consulta un estudiante | 200, o 404 si no existe |
| POST | `/api/estudiantes` | Crea un estudiante | 201 con el estudiante creado, o 422 si la validación falla |
| PUT | `/api/estudiantes/{id}` | Actualiza un estudiante | 200, 404 o 422 |
| DELETE | `/api/estudiantes/{id}` | Elimina un estudiante | 204 sin cuerpo, o 404 |

### Modelo Estudiante

| Campo | Tipo | Reglas |
|-------|------|--------|
| `id` | entero | Clave primaria automática |
| `numero_cuenta` | texto (11) | Obligatorio, exactamente 11 dígitos, único |
| `nombre` | texto (100) | Obligatorio, máximo 100 caracteres |
| `carrera` | texto (100) | Obligatoria, máximo 100 caracteres |
| `correo` | texto (100) | Obligatorio, formato de correo válido, único |
| `fecha_ingreso` | fecha | Obligatoria, no puede ser futura |

Al actualizar (PUT), un estudiante puede conservar su propio número de cuenta y correo; solo se rechazan si pertenecen a otro estudiante.

### Ejemplo de cuerpo para POST y PUT

```json
{
  "numero_cuenta": "20231000123",
  "nombre": "Ana López",
  "carrera": "Ingeniería en Sistemas Computacionales",
  "correo": "ana.lopez@unah.hn",
  "fecha_ingreso": "2023-01-20"
}
```

### Respuesta de error de validación (422)

```json
{
  "message": "...",
  "errors": {
    "numero_cuenta": ["..."],
    "correo": ["..."]
  }
}
```

## Archivos principales (dentro de `backend-estudiantes/`)

| Ruta | Responsabilidad |
|------|-----------------|
| `routes/api.php` | Relaciona las URL con las operaciones de la API |
| `app/Http/Controllers/EstudianteController.php` | Recibe peticiones y construye las respuestas |
| `app/Models/Estudiante.php` | Representa los registros mediante Eloquent |
| `database/migrations/` | Define la estructura de las tablas |
| `.env` | Configura la conexión y el entorno local (no se publica) |

## Colección de Postman

Las colecciones exportadas están en la carpeta `postman/` de la raíz del repositorio. Impórtelas en Postman para probar los endpoints.
