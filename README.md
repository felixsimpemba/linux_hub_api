# Linux Hub – LFCA Practice App API

Laravel 11 backend for the Linux Hub LFCA practice application.

## Quick Start

```bash
# 1. Copy env and set your DB credentials
cp .env.example .env
# Edit DB_DATABASE, DB_USERNAME, DB_PASSWORD

# 2. Create the database
mysql -u root -p -e "CREATE DATABASE linux_hub;"

# 3. Run migrations and seed data
php artisan migrate
php artisan db:seed

# 4. Start the server
php artisan serve
```

Base URL: `http://localhost:8000/api`

## Authentication

Send the JWT token as a Bearer header:
```
Authorization: Bearer <token>
```

## API Endpoints

| Method | Endpoint | Auth | Description |
|--------|----------|------|-------------|
| POST | /api/auth/register | No | Register user |
| POST | /api/auth/login | No | Login |
| POST | /api/auth/logout | Yes | Logout |
| GET | /api/auth/me | Yes | Current user |
| GET | /api/certifications | Yes | List certifications |
| POST | /api/user/certification/select | Yes | Select LFCA |
| GET | /api/user/progress | Yes | Domain progress |
| POST | /api/practice/start | Yes | Start session |
| GET | /api/practice/{id}/questions | Yes | Get questions |
| POST | /api/practice/{id}/answer | Yes | Submit answer |
| POST | /api/practice/{id}/finish | Yes | Finish session |
| GET | /api/practice/history | Yes | Past sessions |

## LFCA Domains

- Linux Fundamentals
- System Administration
- Cloud Computing
- Security
- DevOps Fundamentals
- Networking
- Storage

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
# linux_hub_api
