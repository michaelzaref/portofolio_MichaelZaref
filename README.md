# Michael Zaref — Portfolio

A modern developer portfolio built with **Laravel 13**, **Tailwind CSS 4**, and **Vite**.

## Features

- Dark luxury aesthetic with gradient accents
- Responsive single-page layout
- Sections: Hero, About, Skills, Experience, Projects, Contact
- Contact form with validation
- Fully configurable via `config/portfolio.php`

## Quick Start

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install && npm run build
php artisan serve
```

Open http://127.0.0.1:8000

## Customize

Edit `config/portfolio.php` to update:

- Name, title, bio, email
- Skills, experience, projects
- Social links (GitHub, LinkedIn)

## Tech Stack

- Laravel 13
- Tailwind CSS 4
- Vite 8
- Blade templates

## License

MIT
