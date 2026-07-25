# Installation Guide

Complete installation and setup instructions for the NexusCore Technologies corporate website.

## Prerequisites

### System Requirements

| Requirement | Minimum Version | Recommended |
|-------------|-----------------|-------------|
| PHP | 8.2 | 8.3+ |
| Composer | 2.0 | 2.7+ |
| Node.js | 18 | 22 LTS |
| npm | 9 | 10+ |
| SQLite3 | 3.35 | Latest |
| Git | 2.30 | Latest |

### PHP Extensions

The following PHP extensions are required:

- ctype
- curl
- dom
- fileinfo
- filter
- mbstring
- openssl
- pdo
- pdo_sqlite
- session
- tokenizer
- xml
- gd
- zip
- intl
- bcmath
- exif
- pcntl

You can verify installed extensions with:

```bash
php -m
```

## Local Development Setup

### 1. Clone the Repository

```bash
git clone https://github.com/nexuscore/company-web.git
cd company-web
```

### 2. Install PHP Dependencies

```bash
composer install
```

This will also automatically:
- Copy `.env.example` to `.env` (if not present)
- Generate an application key
- Create the SQLite database file
- Run initial migrations

If you need to run these manually:

```bash
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
```

### 3. Install Node Dependencies

```bash
npm install
```

### 4. Configure Environment

Edit the `.env` file to match your environment:

```env
APP_NAME="NexusCore Technologies"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_TIMEZONE=Europe/Dublin
APP_URL=http://localhost:8000

DB_CONNECTION=sqlite

SESSION_DRIVER=database
CACHE_STORE=file
QUEUE_CONNECTION=database

MAIL_MAILER=log
MAIL_FROM_ADDRESS="hello@nexuscore.io"
MAIL_FROM_NAME="NexusCore Technologies"
```

### 5. Seed the Database

```bash
php artisan migrate --seed
```

This creates the following default data:
- **Admin user:** admin@nexuscore.io / password
- **Editor user:** sarah@nexuscore.io / password
- Sample services, products, blog articles, case studies, careers, FAQs, testimonials, team members, customers, categories, tags, authors, and site settings.

### 6. Build Frontend Assets

For development with hot-reloading:

```bash
npm run dev
```

For production builds:

```bash
npm run build
```

### 7. Start the Development Server

```bash
php artisan serve
```

The application is now available at [http://localhost:8000](http://localhost:8000).

## Docker Setup

### Development with Docker Compose

```bash
# Build and start all containers
docker compose up -d

# Install dependencies inside the app container
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed

# Build frontend assets
docker compose exec node npm install
docker compose exec node npm run build

# View logs
docker compose logs -f
```

The application will be available at [http://localhost](http://localhost).

### Docker Services

| Service | Container | Port | Purpose |
|---------|-----------|------|---------|
| app | nexuscore-app | - | PHP-FPM application server |
| nginx | nexuscore-nginx | 80, 443 | Reverse proxy and static files |
| node | nexuscore-node | - | Asset building |

### Production Docker Build

The Dockerfile supports multi-stage builds:

```bash
# Build production image
docker build -t nexuscore/web:latest .

# Run production container
docker run -d \
  -p 80:80 \
  -e APP_KEY=your-key \
  -e APP_URL=https://nexuscore.io \
  nexuscore/web:latest
```

## Database Configuration

### SQLite (Default)

SQLite is configured as the default database and requires no additional setup. The database file is located at `database/database.sqlite`.

### MySQL

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nexuscore
DB_USERNAME=nexuscore
DB_PASSWORD=secret
```

```bash
php artisan migrate
```

### PostgreSQL

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=nexuscore
DB_USERNAME=nexuscore
DB_PASSWORD=secret
```

```bash
php artisan migrate
```

## Queue Configuration

The default queue driver is `database`. To process queued jobs:

```bash
php artisan queue:work
```

For development, you can use the `sync` driver:

```env
QUEUE_CONNECTION=sync
```

## Mail Configuration

By default, mail is logged to the `storage/logs/laravel.log` file. Configure a real mail driver for production:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=587
MAIL_USERNAME=your-username
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="hello@nexuscore.io"
MAIL_FROM_NAME="NexusCore Technologies"
```

## Caching

Enable caching for production performance:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

To clear caches:

```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

## IDE Setup

### VS Code Extensions

- PHP Intelephense
- Laravel Blade Spacer
- Tailwind CSS IntelliSense
- ESLint
- Prettier

### PHPStan / Larastan

Static analysis is configured via `phpstan.neon` (if present):

```bash
vendor/bin/phpstan analyse
```

## Verification

Run the test suite to verify your installation:

```bash
php artisan test
```

All tests should pass. If you encounter issues, verify:
1. PHP version is 8.2+
2. All required extensions are installed
3. `.env` is properly configured
4. Database migrations have run successfully
