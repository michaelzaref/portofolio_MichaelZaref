# Michael Zaref — Portfolio

A modern developer portfolio built with **Laravel 13**, **Tailwind CSS 4**, and **Vite**.

## Features

- Responsive single-page portfolio
- Contact form with email + DB persistence
- **Filament admin** at `/admin` (inbox for contact messages)
- Fully configurable via `config/portfolio.php`

## Quick Start

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite   # if using sqlite
php artisan migrate --seed
npm install && npm run build
php artisan serve
```

- Site: http://127.0.0.1:8000  
- Admin: http://127.0.0.1:8000/admin  

Set `ADMIN_EMAIL` / `ADMIN_PASSWORD` in `.env` before seeding (defaults are in `.env.example`).

## Customize

Edit `config/portfolio.php` to update name, title, bio, skills, experience, projects, and social links.

## Tech Stack

- Laravel 13 · Filament 5 · Tailwind CSS 4 · Vite 8 · Blade

## License

MIT
