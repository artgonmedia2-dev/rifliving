# Guide de Déploiement - Rifliving

Guide complet pour déployer l'architecture Rifliving en production.

## 📋 Prérequis

- Serveur Linux (Ubuntu 22.04 recommandé)
- PHP 8.2+
- Node.js 18+
- MySQL 8.0+
- Redis
- Nginx
- SSL Certificate (Let's Encrypt)

## 🚀 Déploiement Backend Laravel

### 1. Préparation du Serveur

```bash
# Mettre à jour le système
sudo apt update && sudo apt upgrade -y

# Installer les dépendances
sudo apt install -y php8.2-fpm php8.2-mysql php8.2-xml php8.2-mbstring \
    php8.2-curl php8.2-zip php8.2-gd php8.2-redis \
    mysql-server redis-server nginx git composer
```

### 2. Configuration MySQL

```bash
# Sécuriser MySQL
sudo mysql_secure_installation

# Créer la base de données
sudo mysql -u root -p
```

```sql
CREATE DATABASE rifliving CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'rifliving_user'@'localhost' IDENTIFIED BY 'strong_password_here';
GRANT ALL PRIVILEGES ON rifliving.* TO 'rifliving_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### 3. Déploiement de l'Application

```bash
# Créer le répertoire
sudo mkdir -p /var/www/rifliving-backend
sudo chown -R $USER:$USER /var/www/rifliving-backend

# Cloner le repository
cd /var/www/rifliving-backend
git clone https://github.com/your-org/rifliving-backend.git .

# Installer les dépendances
composer install --no-dev --optimize-autoloader

# Copier .env
cp .env.example .env
nano .env
```

Configuration `.env` :

```env
APP_NAME=Rifliving
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://api.rifliving.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=rifliving
DB_USERNAME=rifliving_user
DB_PASSWORD=strong_password_here

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

CACHE_DRIVER=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis

FILESYSTEM_DISK=local
# ou pour S3:
# FILESYSTEM_DISK=s3
# AWS_ACCESS_KEY_ID=
# AWS_SECRET_ACCESS_KEY=
# AWS_DEFAULT_REGION=
# AWS_BUCKET=
```

### 4. Configuration Laravel

```bash
# Générer la clé
php artisan key:generate

# Optimiser
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Migrations
php artisan migrate --force

# Permissions
sudo chown -R www-data:www-data /var/www/rifliving-backend
sudo chmod -R 755 /var/www/rifliving-backend
sudo chmod -R 775 /var/www/rifliving-backend/storage
sudo chmod -R 775 /var/www/rifliving-backend/bootstrap/cache
```

### 5. Configuration Nginx

```bash
sudo nano /etc/nginx/sites-available/rifliving-api
```

```nginx
server {
    listen 80;
    server_name api.rifliving.com;
    
    root /var/www/rifliving-backend/public;
    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

```bash
# Activer le site
sudo ln -s /etc/nginx/sites-available/rifliving-api /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

### 6. Configuration SSL (Let's Encrypt)

```bash
# Installer Certbot
sudo apt install certbot python3-certbot-nginx

# Obtenir le certificat
sudo certbot --nginx -d api.rifliving.com

# Renouvellement automatique
sudo certbot renew --dry-run
```

### 7. Configuration Queue Workers

```bash
sudo nano /etc/supervisor/conf.d/rifliving-worker.conf
```

```ini
[program:rifliving-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/rifliving-backend/artisan queue:work redis --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=4
redirect_stderr=true
stdout_logfile=/var/www/rifliving-backend/storage/logs/worker.log
stopwaitsecs=3600
```

```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start rifliving-worker:*
```

### 8. Cron Jobs

```bash
crontab -e
```

```
* * * * * cd /var/www/rifliving-backend && php artisan schedule:run >> /dev/null 2>&1
```

## 🌐 Déploiement Frontend Next.js

### Option 1: Vercel (Recommandé)

```bash
# Installer Vercel CLI
npm i -g vercel

# Déployer
cd frontend
vercel --prod
```

Configuration dans Vercel Dashboard :
- Environment Variables:
  - `NEXT_PUBLIC_API_URL=https://api.rifliving.com`
  - `NEXT_PUBLIC_APP_URL=https://rifliving.com`

### Option 2: Serveur Dédié

```bash
# Build
cd frontend
npm install
npm run build

# Serveur Node.js
npm install -g pm2
pm2 start npm --name "rifliving-frontend" -- start
pm2 save
pm2 startup
```

## 📱 Build Mobile

### Android

```bash
cd mobile

# Build APK
flutter build apk --release

# Build App Bundle (pour Play Store)
flutter build appbundle --release
```

### iOS

```bash
# Nécessite Mac et Xcode
flutter build ios --release
```

## 🔄 CI/CD avec GitHub Actions

```yaml
# .github/workflows/deploy.yml
name: Deploy

on:
  push:
    branches: [main]

jobs:
  deploy-backend:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v3
      
      - name: Deploy to server
        uses: appleboy/ssh-action@master
        with:
          host: ${{ secrets.SERVER_HOST }}
          username: ${{ secrets.SERVER_USER }}
          key: ${{ secrets.SSH_KEY }}
          script: |
            cd /var/www/rifliving-backend
            git pull origin main
            composer install --no-dev --optimize-autoloader
            php artisan migrate --force
            php artisan config:cache
            php artisan route:cache
            php artisan view:cache
            sudo supervisorctl restart rifliving-worker:*
```

## 📊 Monitoring

### Laravel Telescope (Development)

```bash
php artisan telescope:install
php artisan migrate
```

### Sentry (Production)

```bash
composer require sentry/sentry-laravel
php artisan sentry:publish
```

Configuration dans `.env`:
```env
SENTRY_LARAVEL_DSN=https://xxx@sentry.io/xxx
```

## 🔒 Sécurité Production

1. **Firewall**
```bash
sudo ufw allow 22/tcp
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp
sudo ufw enable
```

2. **Fail2Ban**
```bash
sudo apt install fail2ban
```

3. **Backups Automatiques**
```bash
# Script de backup
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
mysqldump -u rifliving_user -p rifliving > /backups/rifliving_$DATE.sql
tar -czf /backups/rifliving_files_$DATE.tar.gz /var/www/rifliving-backend/storage
```

## ✅ Checklist de Déploiement

- [ ] Serveur configuré
- [ ] Base de données créée
- [ ] Application déployée
- [ ] .env configuré
- [ ] Migrations exécutées
- [ ] Nginx configuré
- [ ] SSL installé
- [ ] Queue workers configurés
- [ ] Cron jobs configurés
- [ ] Monitoring configuré
- [ ] Backups configurés
- [ ] Firewall activé
- [ ] Tests de production effectués

---

**Le déploiement est maintenant complet !**
