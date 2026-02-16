# 🚀 Guide de Démarrage Rapide - Rifliving

Guide complet pour lancer le projet en local sur votre machine.

## 📋 Prérequis

### Logiciels Requis

- **PHP 8.2+** avec extensions : mbstring, xml, curl, zip, gd, pdo_mysql
- **Composer** (gestionnaire de dépendances PHP)
- **Node.js 18+** et **npm**
- **MySQL 8.0+** ou **MariaDB 10.3+**
- **Redis** (optionnel mais recommandé)
- **Flutter 3.2+** (pour l'application mobile)
- **Git**

### Vérification des Prérequis

```bash
# Vérifier PHP
php -v  # Doit être 8.2 ou supérieur

# Vérifier Composer
composer --version

# Vérifier Node.js
node -v  # Doit être 18 ou supérieur
npm -v

# Vérifier MySQL
mysql --version

# Vérifier Flutter (pour mobile)
flutter --version
```

---

## 🔧 Installation Backend Laravel

### 1. Naviguer vers le dossier backend

```bash
cd backend
```

### 2. Installer les dépendances PHP

```bash
composer install
```

### 3. Configurer l'environnement

```bash
# Copier le fichier .env.example
cp .env.example .env

# Si .env.example n'existe pas, créer .env manuellement
```

### 4. Configurer le fichier .env

Ouvrir `.env` et configurer :

```env
APP_NAME=Rifliving
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

LOG_CHANNEL=stack
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=rifliving
DB_USERNAME=root
DB_PASSWORD=your_mysql_password

BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

SANCTUM_STATEFUL_DOMAINS=localhost,127.0.0.1
```

### 5. Créer la base de données MySQL

```bash
# Se connecter à MySQL
mysql -u root -p

# Créer la base de données
CREATE DATABASE rifliving CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

### 6. Générer la clé d'application

```bash
php artisan key:generate
```

### 7. Exécuter les migrations

```bash
php artisan migrate
```

### 8. (Optionnel) Exécuter les seeders

```bash
php artisan db:seed
```

### 9. Créer le lien symbolique pour le stockage

```bash
php artisan storage:link
```

### 10. Démarrer le serveur Laravel

```bash
php artisan serve
```

Le serveur sera accessible sur : **http://localhost:8000**

L'API sera accessible sur : **http://localhost:8000/api**

---

## 🌐 Installation Frontend (Next.js)

### Option 1 : Si vous avez un dossier frontend séparé

```bash
# Depuis la racine du projet
cd frontend

# Installer les dépendances
npm install

# Créer le fichier .env.local
echo "NEXT_PUBLIC_API_URL=http://localhost:8000/api" > .env.local
echo "NEXT_PUBLIC_APP_URL=http://localhost:3000" >> .env.local

# Démarrer le serveur de développement
npm run dev
```

Le frontend sera accessible sur : **http://localhost:3000**

### Option 2 : Si vous n'avez pas encore de frontend

Créer un nouveau projet Next.js :

```bash
# Depuis la racine du projet
npx create-next-app@latest frontend --typescript --tailwind --app

cd frontend

# Installer les dépendances supplémentaires
npm install axios zustand react-hook-form zod

# Créer .env.local
echo "NEXT_PUBLIC_API_URL=http://localhost:8000/api" > .env.local

# Démarrer
npm run dev
```

---

## 📱 Installation Application Mobile (Flutter)

### 1. Naviguer vers le dossier mobile

```bash
cd mobile
```

### 2. Installer les dépendances Flutter

```bash
flutter pub get
```

### 3. Configurer l'URL de l'API (Dynamique)

L'URL est déjà configurée pour être dynamique dans `lib/core/config.dart`. Elle détecte automatiquement si vous êtes sur un émulateur ou un appareil.

Si vous devez la modifier manuellement, modifiez `lib/core/config.dart` :
```dart
### 4. Build de Production (Important)

L'application nécessite des configurations spécifiques pour compiler correctement :
- **compileSdk** : 36
- **minSdkVersion** : 24
- **Core Library Desugaring** : Activé (requis par `flutter_local_notifications`)

```bash
# Nettoyer et construire l'APK
flutter clean
flutter pub get
flutter build apk --release

# Construire l'App Bundle (Play Store)
flutter build appbundle --release
```

**Note :** Si vous rencontrez des erreurs R8/ProGuard liées à SLF4J (utilisé par `pusher_client`), un fichier `proguard-rules.pro` est configuré dans `android/app/`.

---

## 🔍 Vérification de l'Installation

### Tester l'API Backend

```bash
# Test de santé
curl http://localhost:8000/api

# Test d'inscription
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Test User",
    "email": "test@example.com",
    "password": "password123",
    "role": "client"
  }'

# Test de connexion
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "test@example.com",
    "password": "password123"
  }'
```

### Tester les Listings

```bash
# Récupérer les annonces
curl http://localhost:8000/api/listings
```

---

## 🐛 Résolution de Problèmes

### Problème : Erreur de connexion à la base de données

```bash
# Vérifier que MySQL est démarré
# Windows
net start MySQL80

# Linux/Mac
sudo systemctl start mysql
# ou
sudo service mysql start

# Vérifier les credentials dans .env
```

### Problème : Port 8000 déjà utilisé

```bash
# Utiliser un autre port
php artisan serve --port=8001
```

### Problème : CORS errors dans le frontend

Vérifier que `backend/config/cors.php` contient :

```php
'allowed_origins' => [
    'http://localhost:3000',
    'http://127.0.0.1:3000',
],
```

Puis redémarrer le serveur Laravel.

### Problème : Flutter ne peut pas se connecter à l'API

1. **Vérifier que le backend est démarré**
2. **Vérifier l'URL dans api_service.dart**
3. **Pour appareil physique** : Vérifier que le téléphone et l'ordinateur sont sur le même réseau WiFi
4. **Désactiver le firewall temporairement** pour tester

### Problème : Erreur "Class not found" dans Laravel

```bash
# Régénérer l'autoloader
composer dump-autoload
```

### Problème : Migrations échouent

```bash
# Réinitialiser la base de données (ATTENTION : supprime les données)
php artisan migrate:fresh

# Ou avec seeders
php artisan migrate:fresh --seed
```

---

## 📝 Commandes Utiles

### Backend Laravel

```bash
# Vider le cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Voir les routes
php artisan route:list

# Créer un nouveau contrôleur
php artisan make:controller Api/NewController

# Créer une migration
php artisan make:migration create_table_name

# Tinker (console interactive)
php artisan tinker
```

### Frontend Next.js

```bash
# Build de production
npm run build

# Démarrer en production
npm start

# Linter
npm run lint
```

### Mobile Flutter

```bash
# Nettoyer le projet
flutter clean
flutter pub get

# Analyser le code
flutter analyze

# Build APK
flutter build apk --release
```

---

## 🎯 Workflow de Développement Recommandé

### Ordre de Démarrage

1. **Démarrer MySQL**
2. **Démarrer Redis** (si utilisé)
3. **Démarrer le Backend Laravel** (`php artisan serve`)
4. **Démarrer le Frontend Next.js** (`npm run dev`)
5. **Lancer l'app Mobile** (`flutter run`)

### Structure Recommandée

```
Terminal 1: Backend Laravel
$ cd backend
$ php artisan serve

Terminal 2: Frontend Next.js
$ cd frontend
$ npm run dev

Terminal 3: Mobile Flutter
$ cd mobile
$ flutter run
```

---

## ✅ Checklist de Démarrage

- [ ] PHP 8.2+ installé
- [ ] Composer installé
- [ ] Node.js 18+ installé
- [ ] MySQL installé et démarré
- [ ] Base de données `rifliving` créée
- [ ] Backend : `composer install` exécuté
- [ ] Backend : `.env` configuré
- [ ] Backend : `php artisan key:generate` exécuté
- [ ] Backend : `php artisan migrate` exécuté
- [ ] Backend : `php artisan serve` fonctionne
- [ ] Frontend : `npm install` exécuté
- [ ] Frontend : `.env.local` configuré
- [ ] Frontend : `npm run dev` fonctionne
- [ ] Mobile : `flutter pub get` exécuté
- [ ] Mobile : URL API configurée
- [ ] Mobile : `flutter run` fonctionne

---

## 🔗 URLs par Défaut

- **Backend API** : http://localhost:8000/api
- **Frontend Web** : http://localhost:3000
- **Mobile** : Application native

---

## 📚 Documentation Supplémentaire

- [Architecture Technique](./ARCHITECTURE_TECHNIQUE.md)
- [Guide de Déploiement](./DEPLOIEMENT.md)
- [Rapport d'Audit](./RAPPORT_AUDIT.md)

---

**Bon développement ! 🚀**
