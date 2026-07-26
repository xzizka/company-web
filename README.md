# NexusCore Technologies - Corporate Website

[![CI](https://github.com/nexuscore/company-web/actions/workflows/ci.yml/badge.svg)](https://github.com/nexuscore/company-web/actions)
[![PHP](https://img.shields.io/badge/PHP-8.2+-8892BF?logo=php)](https://php.net)
[![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel)](https://laravel.com)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.4-06B6D4?logo=tailwindcss)](https://tailwindcss.com)
[![License](https://img.shields.io/badge/License-MIT-green)](LICENSE)

> Intelligent Infrastructure for the AI Era

![NexusCore Homepage v1.0.0](docs/screenshots/homepage-v1.0.0.png)

A premium corporate website for NexusCore Technologies, a fictional cloud infrastructure and AI platform company headquartered in Dublin, Ireland. Built with Laravel 12, Tailwind CSS, and Alpine.js.

## Features

- **14+ Public Pages** - Home, About, Services, Products, Pricing, Case Studies, Blog, Careers, FAQ, Contact, Privacy Policy, Terms, 404
- **Full Admin CMS** - Manage pages, blog articles, services, products, pricing, case studies, testimonials, team members, customers, careers, FAQs, and site settings
- **Dark Mode** - Complete dark mode support with system preference detection
- **Responsive Design** - Mobile-first responsive design across all pages
- **SEO Optimized** - Meta tags, OpenGraph, Twitter cards, Schema.org, XML sitemap, RSS feed, canonical URLs
- **Modern Animations** - Scroll-triggered animations, gradient effects, micro-interactions
- **Authentication** - Admin login with role-based access control
- **Newsletter System** - Email subscription management
- **Contact Forms** - Contact form with message management
- **Docker Ready** - Complete Docker Compose configuration for development and production

## Tech Stack

| Technology | Version | Purpose |
|------------|---------|---------|
| PHP | 8.2+ | Backend runtime |
| Laravel | 12.x | PHP framework |
| Tailwind CSS | 3.4 | Utility-first CSS |
| Alpine.js | 3.x | Lightweight JavaScript |
| Vite | 6.x | Frontend build tool |
| SQLite | - | Default database |
| Docker | - | Containerization |

## Requirements

- PHP 8.2 or higher
- Composer 2.x
- Node.js 20+ and npm
- SQLite3 (default) or MySQL/PostgreSQL

## Quick Start

```bash
# Clone the repository
git clone https://github.com/nexuscore/company-web.git
cd company-web

# Install PHP dependencies
composer install

# Install Node dependencies
npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Create database and run migrations
touch database/database.sqlite
php artisan migrate --seed

# Build frontend assets
npm run build

# Start the development server
php artisan serve
```

Visit [http://localhost:8000](http://localhost:8000)

## Docker Setup

```bash
# Start all services
docker compose up -d

# Build assets inside the container
docker compose exec node npm run build

# Run migrations
docker compose exec app php artisan migrate --seed
```

## Default Credentials

| User | Email | Password | Role |
|------|-------|----------|------|
| Admin | admin@nexuscore.io | password | Admin |
| Editor | sarah@nexuscore.io | password | Editor |

## Project Structure

```
company-web/
├── app/
│   ├── Http/
│   │   ├── Controllers/        # Public & Admin controllers
│   │   ├── Middleware/          # Auth, SEO, Admin middleware
│   │   └── Requests/           # Form request validation
│   ├── Models/                 # 18 Eloquent models
│   ├── Providers/              # Service providers
│   └── Services/               # SEO service
├── config/                     # Laravel configuration
├── database/
│   ├── factories/              # Model factories (16)
│   ├── migrations/             # Database migrations (22)
│   └── seeders/                # Database seeders (17)
├── docker/                     # Docker configuration
├── public/                     # Public assets
├── resources/
│   ├── css/                    # Tailwind CSS
│   ├── js/                     # Alpine.js
│   └── views/
│       ├── admin/              # Admin CMS views (44+)
│       ├── auth/               # Authentication views
│       ├── components/         # Reusable Blade components (13)
│       ├── errors/             # Error pages
│       └── *.blade.php         # Public page views
├── routes/                     # Route definitions
├── tests/                      # Test suite (26 files)
└── docs/                       # Documentation
```

## Running Tests

```bash
# Run all tests
php artisan test

# Run specific test suite
php artisan test --testsuite=Unit
php artisan test --testsuite=Feature

# Run with coverage
php artisan test --coverage
```

## Documentation

- [Installation Guide](INSTALL.md)
- [Architecture Overview](ARCHITECTURE.md)
- [Deployment Guide](DEPLOYMENT.md)
- [Contributing Guidelines](CONTRIBUTING.md)
- [Security Policy](SECURITY.md)
- [Changelog](CHANGELOG.md)
- [Roadmap](ROADMAP.md)

## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## Acknowledgments

- Built with [Laravel](https://laravel.com)
- Styled with [Tailwind CSS](https://tailwindcss.com)
- Interactive components powered by [Alpine.js](https://alpinejs.dev)
- Icons from [Heroicons](https://heroicons.com)
