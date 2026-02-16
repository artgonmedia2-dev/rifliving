# 🏠 Gestion des Biens Immobiliers

## 📋 Vue d'ensemble

Ce document décrit le système complet de gestion des biens immobiliers (annonces) implémenté dans la plateforme Rifliving.

---

## ✨ Fonctionnalités Implémentées

### 1. Création / Modification / Suppression d'annonces

#### Création
- ✅ Formulaire complet de création d'annonce
- ✅ Validation des données
- ✅ Attribution automatique au propriétaire
- ✅ Statut par défaut : "disponible"
- ✅ Redirection vers la liste après création

**Routes :**
- `GET /proprietaire/listings/create` - Formulaire de création
- `POST /proprietaire/listings` - Créer une annonce

**Contrôleur :** `App\Http\Controllers\Proprietaire\ListingManagementController`

#### Modification
- ✅ Formulaire d'édition pré-rempli
- ✅ Mise à jour de tous les champs
- ✅ Conservation des photos existantes
- ✅ Ajout de nouvelles photos
- ✅ Validation des données

**Routes :**
- `GET /proprietaire/listings/{id}/edit` - Formulaire d'édition
- `PUT /proprietaire/listings/{id}` - Mettre à jour

#### Suppression
- ✅ Suppression avec confirmation
- ✅ Suppression automatique des photos associées
- ✅ Vérification de propriété avant suppression
- ✅ Message de succès

**Routes :**
- `DELETE /proprietaire/listings/{id}` - Supprimer

---

### 2. Upload Photos

#### Fonctionnalités
- ✅ Upload multiple de photos
- ✅ Formats acceptés : JPG, JPEG, PNG, WEBP
- ✅ Taille max : 5MB par photo
- ✅ Stockage sécurisé dans `storage/app/public/listings/`
- ✅ Génération d'URLs publiques
- ✅ Preview des photos avant upload
- ✅ Suppression individuelle des photos
- ✅ Conservation des photos existantes lors de la modification

**Service :** `App\Services\ListingService`

**Méthodes :**
- `processPhotos()` - Traiter et sauvegarder les photos
- `deletePhotos()` - Supprimer un tableau de photos
- `deletePhoto()` - Supprimer une photo spécifique

**Routes :**
- `POST /proprietaire/listings/{id}/delete-photo` - Supprimer une photo

**Stockage :**
- Dossier : `storage/app/public/listings/`
- URLs : `/storage/listings/{uuid}.{extension}`
- Lien symbolique : `public/storage` → `storage/app/public`

---

### 3. Localisation (Ville, Quartier)

#### Champs
- ✅ **Ville** (obligatoire) - Par défaut : "Nador"
- ✅ **Quartier** (optionnel) - Recherche par "like"
- ✅ **Adresse complète** (optionnel)
- ✅ **Latitude** (optionnel) - Coordonnées GPS
- ✅ **Longitude** (optionnel) - Coordonnées GPS

**Utilisation :**
- Filtrage par ville dans les recherches
- Filtrage par quartier (recherche partielle)
- Affichage sur carte (si latitude/longitude fournies)
- Recherche géolocalisée

---

### 4. Type : Vente / Location

#### Types disponibles
- ✅ **Vente** - Achat du bien
- ✅ **Location** - Location du bien

**Fonctionnalités :**
- Sélection obligatoire lors de la création
- Filtrage par type dans les recherches
- Affichage avec badge coloré (bleu pour vente, vert pour location)
- Modification possible

---

### 5. Prix, Surface, Nombre de pièces

#### Champs disponibles
- ✅ **Prix** (obligatoire) - En Dirhams (DH)
  - Type : `decimal(12, 2)`
  - Validation : `numeric|min:0`
  
- ✅ **Surface** (optionnel) - En m²
  - Type : `integer`
  - Validation : `integer|min:0`
  
- ✅ **Nombre de pièces** (optionnel)
  - Type : `integer`
  - Validation : `integer|min:0`
  
- ✅ **Salles de bain** (optionnel)
  - Type : `integer`
  - Validation : `integer|min:0`

**Affichage :**
- Formatage du prix avec séparateurs de milliers
- Affichage de la surface avec unité (m²)
- Filtrage par prix maximum
- Filtrage par surface
- Filtrage par nombre de pièces

---

### 6. Statut : Disponible / Réservé / Vendu / Loué

#### Statuts disponibles
- ✅ **Disponible** - Le bien est disponible
- ✅ **Réservé** - Le bien est réservé (en attente)
- ✅ **Vendu** - Le bien a été vendu
- ✅ **Loué** - Le bien a été loué

**Fonctionnalités :**
- Statut par défaut : "disponible"
- Changement de statut depuis la liste
- Changement de statut depuis le formulaire d'édition
- Badge coloré selon le statut :
  - Disponible : Vert
  - Réservé : Jaune
  - Vendu/Loué : Gris
- Filtrage automatique (seuls les biens "disponible" apparaissent dans les recherches publiques)

**Routes :**
- `PUT /proprietaire/listings/{id}/status` - Changer le statut

---

## 📁 Structure des Fichiers

```
backend/
├── app/
│   ├── Services/
│   │   └── ListingService.php              # Service de gestion des photos
│   ├── Http/Controllers/
│   │   └── Proprietaire/
│   │       └── ListingManagementController.php  # CRUD complet des annonces
│   └── Models/
│       └── Listing.php                     # Modèle (déjà existant)
│
├── database/migrations/
│   └── *_create_listings_table.php         # Migration (déjà existante)
│
└── resources/views/
    └── proprietaire/listings/
        ├── index.blade.php                  # Liste des annonces
        ├── create.blade.php                 # Formulaire de création
        └── edit.blade.php                   # Formulaire d'édition
```

---

## 🎨 Interface Utilisateur

### Liste des Annonces (`index.blade.php`)
- ✅ Tableau avec toutes les annonces
- ✅ Photo de couverture
- ✅ Informations principales (titre, type, prix, localisation)
- ✅ Statut avec changement en ligne
- ✅ Nombre de demandes de visite
- ✅ Actions : Modifier, Supprimer
- ✅ Bouton "Créer une annonce"
- ✅ Pagination
- ✅ État vide avec message

### Formulaire de Création (`create.blade.php`)
- ✅ Section : Informations de base (titre, description)
- ✅ Section : Type et Catégorie
- ✅ Section : Prix et Caractéristiques
- ✅ Section : Localisation
- ✅ Section : Photos (upload multiple + preview)
- ✅ Option : Mettre en vedette
- ✅ Validation en temps réel
- ✅ Messages d'erreur

### Formulaire d'Édition (`edit.blade.php`)
- ✅ Tous les champs pré-remplis
- ✅ Affichage des photos existantes avec suppression
- ✅ Ajout de nouvelles photos
- ✅ Changement de statut
- ✅ Modification de tous les champs

---

## 🔒 Sécurité et Permissions

### Vérifications
- ✅ Seuls les propriétaires, semsars vérifiés et admins peuvent créer
- ✅ Un semsar doit être vérifié pour créer des annonces
- ✅ Seul le propriétaire peut modifier/supprimer ses annonces
- ✅ Les admins peuvent modifier/supprimer toutes les annonces
- ✅ Validation stricte des données
- ✅ Protection CSRF sur tous les formulaires

### Validation des Fichiers
- ✅ Types acceptés : JPG, JPEG, PNG, WEBP
- ✅ Taille max : 5MB par fichier
- ✅ Vérification de l'extension
- ✅ Stockage sécurisé

---

## 📊 Modèle de Données

### Table `listings`

```php
- id (bigint)
- user_id (foreign key) - Propriétaire/Semsar
- title (string) - Titre de l'annonce
- description (text) - Description détaillée
- type (enum) - 'vente' | 'location'
- category (enum) - 'appartement' | 'maison' | 'terrain' | 'local_commercial'
- price (decimal 12,2) - Prix en DH
- surface (integer) - Surface en m²
- rooms (integer) - Nombre de pièces
- bathrooms (integer) - Nombre de salles de bain
- city (string) - Ville
- district (string) - Quartier
- address (string) - Adresse complète
- latitude (decimal 10,8) - Coordonnée GPS
- longitude (decimal 11,8) - Coordonnée GPS
- status (enum) - 'disponible' | 'reserve' | 'vendu' | 'loue'
- is_featured (boolean) - Mis en vedette
- photos (json) - Tableau d'URLs des photos
- created_at (timestamp)
- updated_at (timestamp)
```

---

## 🚀 Utilisation

### Créer une annonce
1. Accéder à `/proprietaire/listings/create`
2. Remplir le formulaire
3. Uploader des photos
4. Cliquer sur "Créer l'annonce"
5. Redirection vers la liste

### Modifier une annonce
1. Accéder à `/proprietaire/listings`
2. Cliquer sur "Modifier" sur l'annonce souhaitée
3. Modifier les champs nécessaires
4. Ajouter/supprimer des photos si besoin
5. Cliquer sur "Enregistrer les modifications"

### Changer le statut
1. Accéder à `/proprietaire/listings`
2. Utiliser le menu déroulant dans la colonne "Statut"
3. Le statut est mis à jour automatiquement

### Supprimer une annonce
1. Accéder à `/proprietaire/listings`
2. Cliquer sur "Supprimer"
3. Confirmer la suppression
4. L'annonce et ses photos sont supprimées

---

## 📝 Notes Importantes

1. **Stockage des photos** : Les photos sont stockées dans `storage/app/public/listings/`
2. **Lien symbolique** : Exécuter `php artisan storage:link` pour créer le lien
3. **Permissions** : Les semsars doivent être vérifiés pour créer des annonces
4. **Statut** : Seuls les biens "disponible" apparaissent dans les recherches publiques
5. **Photos** : Maximum recommandé : 10 photos par annonce

---

**Date de création :** 2025-01-30  
**Version :** 1.0.0
