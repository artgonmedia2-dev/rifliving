# Projet SaaS Immobilier (Rifliving)

Ce projet contient l'architecture complète pour la plateforme Rifliving.
- **Backend** : Laravel 11 (API REST, Sanctum Auth)
- **Mobile** : Flutter (Android/iOS)

## 🚀 Démarrage Rapide

**Pour lancer le projet rapidement, consultez le [Guide de Démarrage](./GUIDE_DEMARRAGE.md)**

### Démarrage en 3 étapes

1. **Backend Laravel**
   ```bash
   cd backend
   composer install
   cp .env.example .env  # Configurez votre base de données
   php artisan key:generate
   php artisan migrate
   php artisan serve
   ```

2. **Application Mobile**
   ```bash
   cd mobile
   flutter pub get
   flutter run
   ```

3. **Frontend (optionnel - si vous créez un frontend)**
   ```bash
   cd frontend
   npm install
   npm run dev
   ```

📖 **Pour plus de détails, voir [GUIDE_DEMARRAGE.md](./GUIDE_DEMARRAGE.md)**

---

## 📚 Documentation

- [Guide de Démarrage](./GUIDE_DEMARRAGE.md) - Instructions complètes pour lancer le projet
- [Architecture Technique](./ARCHITECTURE_TECHNIQUE.md) - Architecture détaillée du système
- [Rapport d'Audit](./RAPPORT_AUDIT.md) - Audit technique et corrections
- [Guide de Déploiement](./DEPLOIEMENT.md) - Déploiement en production

---

## 🚀 Installation (Détails)

### Pré-requis
*   PHP 8.2+
*   Composer
*   Flutter SDK
*   MySQL

---

### 1. Installation du Backend (Laravel)

Le dossier `backend` contient déjà la configuration et le code source. Il faut installer les dépendances du framework.

```bash
cd backend

# 1. Installer les dépendances Laravel
composer install

# 2. Configurer l'environnement
cp .env.example .env
# -> Editez le fichier .env pour mettre vos accès MySQL (DB_DATABASE, DB_USERNAME, etc.)

# 3. Générer la clé d'application
php artisan key:generate

# 4. Lancer les migrations (La table Users et Listings)
php artisan migrate

# 5. Démarrer le serveur
php artisan serve
```
*L'API sera accessible sur `http://127.0.0.1:8000`*

---

### 2. Installation du Mobile (Flutter)

```bash
cd mobile

# 1. Installer les dépendances
flutter pub get

# 2. Lancer l'application
# Assurez-vous d'avoir un émulateur Android ouvert ou un téléphone connecté
flutter run
```

📝 **Note pour l'émulateur Android** :
L'application est configurée pour contacter l'API sur `http://10.0.2.2:8000` (adresse spéciale pour localhost depuis l'émulateur).
Si vous testez sur un téléphone réel, changez `baseUrl` dans `lib/core/api_service.dart` par votre adresse IP locale (ex: `http://192.168.1.XX:8000/api`).

---

## 📂 Structure du Code

### Backend (`/backend`)
*   `app/Models` : Modèles User, Listing (Annonce), Booking (Visite).
*   `app/Http/Controllers` : Logique Auth, CRUD Annonces.
*   `database/migrations` : Structure de la BDD.
*   `routes/api.php` : Définition des endpoints.

### Mobile (`/mobile`)
*   `lib/core` : Configuration AuthProvider, ApiService.
*   `lib/features/auth` : Écran de Connexion.
*   `lib/features/listings` : Écran d'accueil avec liste des biens.
