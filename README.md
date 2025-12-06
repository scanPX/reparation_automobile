# Reparation Automobile

A modern Laravel application for managing an automobile repair shop: clients, technicians, vehicles, services, repairs, appointments and customer reviews. Built with Laravel 9, Livewire and Bootstrap — uses MySQL (XAMPP) for persistence.

---

## Key Features
- Client management (registration, contact info)
- Technician profiles and qualifications
- Vehicle records (make, model, year, plate)
- Services catalog with pricing
- Repair orders with costs, assigned technician and vehicle
- Appointments / rendez-vous management
- Customer reviews / feedback (avis)
- Live user interactivity via Livewire components

## Tech Stack
- PHP 8.x
- Laravel 9.x
- Livewire
- MySQL (XAMPP)
- Bootstrap 5
- Vite, Node.js for frontend tooling

## Project Structure (high level)
- `app/Models` — Eloquent models for `client`, `technicien`, `vehicule`, `service`, `reparation`, `AvisModl`, etc.
- `app/Http/Livewire` — Livewire components (UI interactions)
- `database/migrations` — DB schema for tables (created for MySQL)
- `resources/views` — Blade views
- `public/` — compiled assets

## Requirements
- PHP >= 8.0 (project configured for PHP 8.2)
- Composer
- Node.js & npm
- MySQL (XAMPP recommended on Windows)

## Quick Setup (Windows / XAMPP)
1. Clone the repo

```powershell
git clone <repo-url> reparation_automobile
cd reparation_automobile
```

2. Install PHP dependencies and frontend tooling

```powershell
composer install
npm install
npm run dev
```

3. Configure environment

```powershell
copy .env.example .env
```

- Edit `.env` and set your database credentials (for XAMPP):

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=reparation_automobile
DB_USERNAME=root
DB_PASSWORD=
```

4. Generate app key and run migrations

```powershell
php artisan key:generate
php artisan migrate:fresh
```

5. Seed data (if you add seeders later)

```powershell
php artisan db:seed
```

6. Serve the app

```powershell
php artisan serve
# open http://127.0.0.1:8000
```

## Notes about Mongo -> MySQL migration
This repository originally included `jenssegers/mongodb` models. The current codebase has been converted to use Eloquent + MySQL tables. If you don't plan to use MongoDB, consider removing the package:

```powershell
composer remove jenssegers/mongodb
php artisan optimize:clear
```

## Running & Testing
- Run tests with `php artisan test` (if tests are added)
- Use `php artisan migrate:fresh` to reset the database during development

## Contributing
- Fork the repo and create a feature branch: `git checkout -b feat/some-feature`
- Run tests and ensure code style is consistent
- Open a pull request with a clear description of changes

## Suggested Badges (add to top of README)
- Build / CI (GitHub Actions)
- PHP version
- Laravel version
- License (MIT)

## Screenshots
Add screenshots of the UI here (screenshots/ folder). Example:

![Homepage](public/images/screenshot-home.png)

## License
MIT — see the `LICENSE` file.

---

If you want, I can:
- Add this `README.md` to the repo (I will now).
- Remove `jenssegers/mongodb` from `composer.json` and run `composer update`.
- Add example seeders to populate demo data for quicker local testing.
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

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains over 2000 video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the Laravel [Patreon page](https://patreon.com/taylorotwell).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Cubet Techno Labs](https://cubettech.com)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[Many](https://www.many.co.uk)**
- **[Webdock, Fast VPS Hosting](https://www.webdock.io/en)**
- **[DevSquad](https://devsquad.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[OP.GG](https://op.gg)**
- **[WebReinvent](https://webreinvent.com/?utm_source=laravel&utm_medium=github&utm_campaign=patreon-sponsors)**
- **[Lendio](https://lendio.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
