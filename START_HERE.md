# 🚀 DÉMARRAGE RAPIDE - Rifliving

## ⚡ Démarrage en 3 Minutes

### Étape 1 : Backend Laravel

Ouvrez un terminal PowerShell ou CMD dans le dossier `backend` :

```powershell
cd backend

# Installer les dépendances
composer install

# Créer le fichier .env (si pas déjà créé)
copy .env.example .env

# ⚠️ IMPORTANT : Éditez .env et configurez votre base de données MySQL
# DB_DATABASE=rifliving
# DB_USERNAME=root
# DB_PASSWORD=votre_mot_de_passe

# Générer la clé d'application
php artisan key:generate

# Créer la base de données MySQL d'abord :
# mysql -u root -p
# CREATE DATABASE rifliving;

# Exécuter les migrations
php artisan migrate

# Démarrer le serveur
php artisan serve
```

✅ **Backend accessible sur : http://localhost:8000**

---

### Étape 2 : Application Mobile

Ouvrez un **nouveau terminal** dans le dossier `mobile` :

```powershell
cd mobile

# Installer les dépendances
flutter pub get

# Vérifier les appareils disponibles
flutter devices

# Lancer l'application
flutter run
```

📱 **L'application mobile va se lancer sur votre émulateur/appareil**

---

### Étape 3 : Tester l'API

Dans un **nouveau terminal**, testez l'API :

```powershell
# Test de santé
curl http://localhost:8000/api

# Test d'inscription
curl -X POST http://localhost:8000/api/auth/register -H "Content-Type: application/json" -d "{\"name\":\"Test User\",\"email\":\"test@example.com\",\"password\":\"password123\",\"role\":\"client\"}"

# Test de connexion
curl -X POST http://localhost:8000/api/auth/login -H "Content-Type: application/json" -d "{\"email\":\"test@example.com\",\"password\":\"password123\"}"
```

---

## 🎯 Scripts de Démarrage Automatique

### Windows

Double-cliquez sur `QUICK_START.bat` ou exécutez :

```powershell
.\QUICK_START.bat
```

### Linux/Mac

```bash
./QUICK_START.sh
```

---

## ⚙️ Configuration Requise

### Avant de commencer, assurez-vous d'avoir :

- ✅ **PHP 8.2+** installé
- ✅ **Composer** installé
- ✅ **MySQL** installé et démarré
- ✅ **Flutter 3.2+** installé (pour mobile)
- ✅ **Node.js 18+** installé (optionnel, pour frontend)

### Vérification rapide :

```powershell
php -v
composer --version
mysql --version
flutter --version
node -v
```

---

## 🔧 Configuration de la Base de Données

### Créer la base de données MySQL :

```sql
-- Se connecter à MySQL
mysql -u root -p

-- Créer la base de données
CREATE DATABASE rifliving CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Quitter
EXIT;
```

### Configurer le fichier `.env` dans `backend/` :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=rifliving
DB_USERNAME=root
DB_PASSWORD=votre_mot_de_passe_mysql
```

---

## 📱 Configuration Mobile

### Pour Émulateur Android (par défaut)

L'URL est déjà configurée dans `mobile/lib/core/api_service.dart` :
```dart
static const String baseUrl = 'http://10.0.2.2:8000/api';
```

### Pour Appareil Physique

1. Trouvez votre IP locale :
   ```powershell
   ipconfig
   # Cherchez "IPv4 Address" (ex: 192.168.1.100)
   ```

2. Modifiez `mobile/lib/core/api_service.dart` :
   ```dart
   static const String baseUrl = 'http://192.168.1.100:8000/api';
   ```

3. Assurez-vous que votre téléphone et ordinateur sont sur le **même réseau WiFi**

---

## 🐛 Problèmes Courants

### Erreur : "Class not found"
```powershell
cd backend
composer dump-autoload
```

### Erreur : Port 8000 déjà utilisé
```powershell
php artisan serve --port=8001
```

### Erreur : Connexion à la base de données
- Vérifiez que MySQL est démarré
- Vérifiez les credentials dans `.env`
- Vérifiez que la base de données `rifliving` existe

### Mobile ne se connecte pas à l'API
- Vérifiez que le backend est démarré
- Vérifiez l'URL dans `api_service.dart`
- Pour appareil physique : même réseau WiFi

---

## 📚 Documentation Complète

- **[GUIDE_DEMARRAGE.md](./GUIDE_DEMARRAGE.md)** - Guide détaillé complet
- **[ARCHITECTURE_TECHNIQUE.md](./ARCHITECTURE_TECHNIQUE.md)** - Architecture du système
- **[RAPPORT_AUDIT.md](./RAPPORT_AUDIT.md)** - Audit et corrections

---

## ✅ Checklist

- [ ] PHP 8.2+ installé
- [ ] Composer installé
- [ ] MySQL installé et démarré
- [ ] Base de données `rifliving` créée
- [ ] Backend : `composer install` exécuté
- [ ] Backend : `.env` configuré
- [ ] Backend : `php artisan key:generate` exécuté
- [ ] Backend : `php artisan migrate` exécuté
- [ ] Backend : `php artisan serve` fonctionne
- [ ] Mobile : `flutter pub get` exécuté
- [ ] Mobile : URL API configurée
- [ ] Mobile : `flutter run` fonctionne

---

**🎉 Vous êtes prêt ! Bon développement !**
