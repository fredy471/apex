<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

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

## Deploying on Render with Docker

The Docker image builds the Vite assets and runs Laravel through Apache. It does not copy local `.env` files, run database migrations, or include local uploaded files.

1. In the existing Render web service, select the `develop` branch, choose **Docker**, and set the Dockerfile path to `./Dockerfile`. Leave the Docker command empty and set the health check path to `/up`.
2. Keep the existing `APP_KEY` and database. For a Render PostgreSQL database, set `DB_CONNECTION=pgsql` and `DB_URL` to its **internal database URL**. Do not run `migrate:fresh` or replace the existing database.
3. Attach a persistent disk to the web service at `/var/www/html/storage/app/public` and set `FILESYSTEM_DISK=public`. Copy any existing uploaded training images to the disk before mounting it; mounting an empty disk hides files at that path.
4. Configure the existing service environment with `APP_ENV=production`, `APP_DEBUG=false`, and `APP_URL` set to the HTTPS Render URL. Keep the existing mail and FedaPay secrets in Render's environment settings, not in this repository.
5. To deliver queued emails, create a Render Background Worker from the same branch and Dockerfile with the command `php artisan queue:work --sleep=3 --tries=3 --max-time=3600`. Give it the same database, queue, and mail environment variables as the web service.
6. To run scheduled tasks, create a Render Cron Job from the same branch and Dockerfile with the command `php artisan schedule:run`, scheduled once per minute.

Back up the existing database before deploying. This image deliberately does not run migrations automatically; apply pending migrations separately with `php artisan migrate --force` only after confirming the backup and migration status.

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
