<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Base ISC305

MiPOS usa Laravel 13 y Sanctum 4. Instala las dependencias con `composer install` y configura la conexión local y `APP_KEY` en `.env`. Revisa `php artisan migrate:status` antes de aplicar las migraciones a una base existente. La autenticación API requiere la tabla `personal_access_tokens`.

- Web. Abre `/login` e inicia sesión con el correo y la contraseña de una cuenta existente. El panel privado está en `/dashboard`. Para un entorno nuevo, crea una cuenta mediante el mecanismo de administración autorizado y guarda su contraseña con el hash de Laravel.
- API. Importa [la colección de Postman](docs/postman/isc305-auth.postman_collection.json) y ajusta `base_url`. Envía correo y contraseña con `POST /api/login`. Copia el token devuelto a la variable local `token` para llamar a `GET /api/me` y `POST /api/logout`. El token vence a las dos horas y el logout revoca el token de esa petición.
- Modelos de negocio. Extiende `ModelBase` y agrega `created_by`, `updated_by`, `deleted_by`, timestamps y `deleted_at` en la migración correspondiente. Los eventos registran el actor autenticado y permiten el borrado suave. Ejecuta borrado y restauración por instancia, dentro de una transacción, según la referencia de la skill.

Ejecuta `php artisan test` para verificar el flujo con SQLite en memoria.

### Productos

Abra `/productos` desde el panel para crear, buscar, editar, archivar y restaurar productos. La búsqueda admite el nombre y ambos códigos. Use el selector de estado para abrir la papelera. El código interno es obligatorio y el código de barras es opcional. Los códigos de productos archivados siguen reservados. Las existencias y precios se administran por lote en Inventario.

La colección de Postman incluye las mismas operaciones bajo `/api/productos`. Envíe el token Sanctum como Bearer. Todos los usuarios autenticados tienen acceso al catálogo. El listado acepta `q`, `estado` (`activos` o `archivados`), `fecha_desde`, `fecha_hasta`, `page` y `per_page`. Use fechas `AAAA-MM-DD`; los tamaños de página son 10, 15, 25 y 50.

Para cargar los diez productos de ejemplo en `db_pos` local, defina el correo de un usuario de prueba existente como actor:

```bash
MIPOS_SEED_ACTOR_EMAIL='correo-de-prueba@example.test' php artisan db:seed --class=ProductoSeeder --no-interaction
```

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
