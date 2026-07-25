# Deployment Guide

Production deployment instructions for the NexusCore Technologies corporate website.

## Deployment Options

- [Docker Deployment (Recommended)](#docker-deployment)
- [Traditional Server Deployment](#traditional-server-deployment)
- [Platform Deployment](#platform-deployment)

---

## Docker Deployment

### Building the Production Image

```bash
# Build the production image
docker build -t nexuscore/web:latest .

# Verify the image
docker run --rm nexuscore/web:latest php artisan --version
```

### Running in Production

```bash
docker run -d \
  --name nexuscore-web \
  --restart unless-stopped \
  -p 80:80 \
  -p 443:443 \
  -e APP_KEY=base64:your-generated-key \
  -e APP_ENV=production \
  -e APP_DEBUG=false \
  -e APP_URL=https://nexuscore.io \
  -e DB_CONNECTION=sqlite \
  -e SESSION_DRIVER=database \
  -e QUEUE_CONNECTION=database \
  -e MAIL_MAILER=smtp \
  -e MAIL_HOST=smtp.mailgun.org \
  -e MAIL_PORT=587 \
  -e MAIL_USERNAME=postmaster@nexuscore.io \
  -e MAIL_PASSWORD=your-mail-password \
  -e MAIL_ENCRYPTION=tls \
  -v nexuscore-storage:/var/www/html/storage \
  -v nexuscore-database:/var/www/html/database \
  nexuscore/web:latest
```

### Docker Compose Production

Create a `docker-compose.prod.yml`:

```yaml
services:
  app:
    build:
      context: .
      dockerfile: Dockerfile
      target: base
    container_name: nexuscore-app
    restart: unless-stopped
    env_file: .env
    volumes:
      - nexuscore-storage:/var/www/html/storage
      - nexuscore-database:/var/www/html/database
    networks:
      - nexuscore

  nginx:
    image: nginx:alpine
    container_name: nexuscore-nginx
    restart: unless-stopped
    ports:
      - "80:80"
      - "443:443"
    volumes:
      - ./docker/nginx/default.conf:/etc/nginx/conf.d/default.conf
      - ./docker/nginx/ssl:/etc/nginx/ssl
    depends_on:
      - app
    networks:
      - nexuscore

volumes:
  nexuscore-storage:
  nexuscore-database:

networks:
  nexuscore:
    driver: bridge
```

```bash
# Deploy
docker compose -f docker-compose.prod.yml up -d

# Run post-deploy tasks
docker compose -f docker-compose.prod.yml exec app php artisan migrate --force
docker compose -f docker-compose.prod.yml exec app php artisan config:cache
docker compose -f docker-compose.prod.yml exec app php artisan route:cache
docker compose -f docker-compose.prod.yml exec app php artisan view:cache
```

### Post-Deployment Tasks

```bash
# Cache configuration
docker compose exec app php artisan config:cache
docker compose exec app php artisan route:cache
docker compose exec app php artisan view:cache

# Link storage
docker compose exec app php artisan storage:link

# Set permissions
docker compose exec app chown -R www-data:www-data storage bootstrap/cache
```

---

## Traditional Server Deployment

### Server Requirements

- Ubuntu 22.04 LTS or similar
- Nginx or Apache
- PHP 8.2+ with required extensions
- Composer 2.x
- Node.js 20+ and npm
- SQLite3, MySQL 8.0+, or PostgreSQL 15+

### 1. Install Dependencies

```bash
# Install PHP and extensions
sudo apt update
sudo apt install -y php8.2-fpm php8.2-mbstring php8.2-xml php8.2-curl \
  php8.2-sqlite3 php8.2-mysql php8.2-pgsql php8.2-gd php8.2-zip \
  php8.2-intl php8.2-bcmath php8.2-exif php8.2-redis

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Install Node.js (via nvm)
curl -o- https://raw.githubusercontent.com/nvm-sh/nvm/v0.40.0/install.sh | bash
nvm install 22
nvm use 22
```

### 2. Deploy Application

```bash
# Clone the repository
cd /var/www
sudo git clone https://github.com/nexuscore/company-web.git
cd company-web

# Set ownership
sudo chown -R www-data:www-data /var/www/company-web

# Install dependencies
sudo -u www-data composer install --no-dev --optimize-autoloader
sudo -u www-data npm install
sudo -u www-data npm run build

# Configure environment
sudo -u www-data cp .env.example .env
sudo -u www-data php artisan key:generate

# Edit .env for production
sudo nano .env
```

### 3. Configure Nginx

```nginx
server {
    listen 80;
    server_name nexuscore.io www.nexuscore.io;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    server_name nexuscore.io www.nexuscore.io;
    root /var/www/company-web/public;
    index index.php;

    # SSL Configuration
    ssl_certificate /etc/letsencrypt/live/nexuscore.io/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/nexuscore.io/privkey.pem;
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers HIGH:!aNULL:!MD5;

    # Security Headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header Referrer-Policy "strict-origin-when-cross-origin" always;
    add_header Content-Security-Policy "default-src 'self' https:; script-src 'self' 'unsafe-inline' 'unsafe-eval'; style-src 'self' 'unsafe-inline';" always;

    # Gzip
    gzip on;
    gzip_types text/plain text/css application/json application/javascript text/xml application/xml;

    # Static assets caching
    location ~* \.(jpg|jpeg|png|gif|ico|css|js|svg|woff|woff2|ttf|eot)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

```bash
# Enable the site
sudo ln -s /etc/nginx/sites-available/nexuscore /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

### 4. Set Up SSL with Let's Encrypt

```bash
sudo apt install -y certbot python3-certbot-nginx
sudo certbot --nginx -d nexuscore.io -d www.nexuscore.io
sudo certbot renew --dry-run
```

### 5. Configure Queue Worker

```bash
# Create a systemd service
sudo nano /etc/systemd/system/nexuscore-queue.service
```

```ini
[Unit]
Description=NexusCore Queue Worker
After=network.target

[Service]
User=www-data
Group=www-data
WorkingDirectory=/var/www/company-web
ExecStart=/usr/bin/php artisan queue:work --sleep=3 --tries=3 --max-time=3600
Restart=always
RestartSec=10

[Install]
WantedBy=multi-user.target
```

```bash
sudo systemctl enable nexuscore-queue
sudo systemctl start nexuscore-queue
```

### 6. Set Up Scheduler

```bash
# Add to crontab
sudo crontab -u www-data -e
```

```
* * * * * cd /var/www/company-web && php artisan schedule:run >> /dev/null 2>&1
```

### 7. Final Steps

```bash
# Run migrations
sudo -u www-data php artisan migrate --force

# Cache everything
sudo -u www-data php artisan config:cache
sudo -u www-data php artisan route:cache
sudo -u www-data php artisan view:cache

# Create storage link
sudo -u www-data php artisan storage:link
```

---

## Platform Deployment

### Laravel Cloud

This project is compatible with Laravel Cloud:

1. Connect your GitHub repository
2. Configure environment variables in the dashboard
3. Deploy automatically on push to `main`

### Forge / Ploi

1. Create a new site pointing to your repository
2. Set the web root to `/public`
3. Configure the `.env` file via the dashboard
4. Run migrations from the site terminal

### Railway / Render

Ensure these settings:
- **Build Command:** `composer install --no-dev --optimize-autoloader && npm install && npm run build`
- **Start Command:** `php artisan serve --host=0.0.0.0 --port=$PORT`
- **Environment Variables:** Copy from `.env.example` and configure

---

## Post-Deployment Checklist

- [ ] `APP_DEBUG=false` in `.env`
- [ ] `APP_KEY` is set and secure
- [ ] `APP_URL` matches production domain
- [ ] Database migrations are current
- [ ] Configuration is cached (`php artisan config:cache`)
- [ ] Routes are cached (`php artisan route:cache`)
- [ ] Views are cached (`php artisan view:cache`)
- [ ] Storage link is created (`php artisan storage:link`)
- [ ] Queue worker is running
- [ ] Scheduler is configured
- [ ] SSL certificate is active
- [ ] Error monitoring is configured
- [ ] Log channel is set to `daily` or external service
- [ ] Backup strategy is in place

## Environment Variables

Critical environment variables for production:

| Variable | Required | Description |
|----------|----------|-------------|
| `APP_KEY` | Yes | Encryption key (32 characters) |
| `APP_DEBUG` | Yes | Must be `false` in production |
| `APP_URL` | Yes | Production URL with protocol |
| `DB_CONNECTION` | Yes | Database driver |
| `MAIL_MAILER` | Yes | Mail transport (smtp, ses, etc.) |
| `SESSION_DRIVER` | Yes | Session storage (database, redis) |
| `CACHE_STORE` | Recommended | Cache driver (redis, memcached) |
| `QUEUE_CONNECTION` | Recommended | Queue driver (redis, sqs) |

## Rollback Procedure

If a deployment fails:

```bash
# Rollback database migrations
php artisan migrate:rollback

# Or rollback to a specific migration
php artisan migrate:rollback --step=1

# Clear all caches
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear
```
