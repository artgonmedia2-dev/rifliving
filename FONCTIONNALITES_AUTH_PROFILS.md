# 🔐 Fonctionnalités d'Authentification & Gestion des Profils

## 📋 Vue d'ensemble

Ce document décrit toutes les fonctionnalités d'authentification, de sécurité et de gestion des profils implémentées dans la plateforme Rifliving.

---

## 🔑 4.1 Authentification & Sécurité

### 4.1.1 Inscription / Connexion

#### Inscription
- ✅ Formulaire d'inscription avec choix du rôle
- ✅ Validation des données (email unique, mot de passe fort)
- ✅ Attribution automatique du rôle Spatie
- ✅ Redirection selon le rôle après inscription
- ✅ Upload CIN obligatoire pour les semsars

**Routes :**
- `GET /auth/register` - Formulaire d'inscription
- `POST /auth/register` - Traitement de l'inscription

**Contrôleur :** `App\Http\Controllers\Auth\RegisterController`

#### Connexion
- ✅ Formulaire de connexion moderne
- ✅ Remember me (30 jours)
- ✅ Redirection selon le rôle
- ✅ Gestion des erreurs

**Routes :**
- `GET /admin/login` - Formulaire de connexion
- `POST /admin/login` - Traitement de la connexion
- `POST /admin/logout` - Déconnexion

**Contrôleur :** `App\Http\Controllers\WebAuthController`

---

### 4.1.2 Gestion des rôles

- ✅ Système de rôles avec Spatie Laravel Permission
- ✅ Rôles disponibles : `admin`, `semsar`, `proprietaire`, `client`
- ✅ Attribution automatique lors de l'inscription
- ✅ Middleware de vérification dans chaque contrôleur
- ✅ Restrictions d'accès selon le rôle

**Fonctionnalités :**
- Vérification du rôle avant accès aux fonctionnalités
- Redirection automatique selon le rôle
- Interface adaptée selon le rôle

---

### 4.1.3 Vérification email / téléphone

#### Vérification Email
- ✅ Envoi d'email de vérification après inscription
- ✅ Lien de vérification signé et sécurisé
- ✅ Renvoi d'email de vérification
- ✅ Protection des routes nécessitant email vérifié

**Routes :**
- `GET /auth/email/verify` - Page de vérification
- `GET /auth/email/verify/{id}/{hash}` - Vérifier l'email
- `POST /auth/email/resend` - Renvoyer l'email

**Contrôleur :** `App\Http\Controllers\Auth\VerificationController`

#### Vérification Téléphone
- ✅ Champ `phone_verified_at` dans la table users
- ✅ Code de vérification par SMS (à implémenter)
- ✅ Expiration du code de vérification
- ✅ Méthode helper `hasVerifiedPhone()`

**Migration :** `add_phone_verification_to_users_table`

**Champs ajoutés :**
- `phone_verified_at` - Date de vérification
- `phone_verification_code` - Code de vérification
- `phone_verification_code_expires_at` - Expiration du code

---

### 4.1.4 Réinitialisation du mot de passe

- ✅ Demande de réinitialisation par email
- ✅ Génération de token sécurisé
- ✅ Lien de réinitialisation avec token
- ✅ Formulaire de nouveau mot de passe
- ✅ Validation du mot de passe (min 8 caractères)
- ✅ Expiration du token (60 minutes)

**Routes :**
- `GET /auth/password/reset` - Demander la réinitialisation
- `POST /auth/password/email` - Envoyer le lien
- `GET /auth/password/reset/{token}` - Formulaire de réinitialisation
- `POST /auth/password/reset` - Réinitialiser le mot de passe

**Contrôleur :** `App\Http\Controllers\Auth\PasswordResetController`

---

## 👤 4.2 Gestion des profils

### 4.2.1 Propriétaire

#### Informations personnelles
- ✅ Voir son profil
- ✅ Modifier nom, email, téléphone
- ✅ Changer le mot de passe
- ✅ Voir le statut de vérification

**Routes :**
- `GET /profile` - Voir le profil
- `PUT /profile` - Mettre à jour le profil

#### Liste de biens
- ✅ Voir toutes ses annonces
- ✅ Statistiques (nombre de vues, demandes)
- ✅ Gérer les statuts
- ✅ Modifier ou supprimer

**Routes :**
- `GET /proprietaire/listings` - Liste de mes annonces

#### Historique des demandes
- ✅ Voir toutes les demandes de visite sur ses annonces
- ✅ Filtrer par statut
- ✅ Voir les informations des clients
- ✅ Gérer les demandes

**Routes :**
- `GET /profile/request-history` - Historique des demandes
- `GET /proprietaire/bookings` - Mes demandes de visite

---

### 4.2.2 Semsar

#### Profil public
- ✅ Page de profil visible publiquement
- ✅ Informations de contact
- ✅ Badge "Vérifié" si `is_verified = true`
- ✅ Statistiques (nombre d'annonces, avis)
- ✅ Note moyenne et nombre d'avis

**Routes :**
- `GET /semsar/{id}` - Profil public du semsar

**Contrôleur :** `App\Http\Controllers\ProfileController@publicProfile`

#### Upload CIN
- ✅ Upload du document CIN (PDF, JPG, PNG)
- ✅ Validation du numéro CIN
- ✅ Stockage sécurisé des fichiers
- ✅ Réinitialisation de `is_verified` après upload
- ✅ Notification à l'admin pour validation

**Routes :**
- `POST /profile/upload-cin` - Upload du document CIN

**Validation :**
- Fichier : PDF, JPG, JPEG, PNG
- Taille max : 2MB
- Numéro CIN requis

#### Badge « Vérifié »
- ✅ Badge affiché si `is_verified = true`
- ✅ Visible sur le profil public
- ✅ Visible dans les listes
- ✅ Icône de vérification

**Affichage :**
- Badge vert "Vérifié" sur le profil
- Icône de vérification dans les listes
- Restriction d'accès si non vérifié

#### Notation et avis
- ✅ Système de notation (1-5 étoiles)
- ✅ Commentaires textuels
- ✅ Modération admin avant publication
- ✅ Un client = un avis par listing
- ✅ Calcul automatique de la note moyenne

**Routes :**
- `POST /semsar/{id}/review` - Créer un avis

**Modèle :** `App\Models\SemsarReview`

**Champs :**
- `semsar_id` - ID du semsar noté
- `client_id` - ID du client qui note
- `listing_id` - ID de l'annonce (optionnel)
- `rating` - Note (1-5)
- `comment` - Commentaire
- `is_approved` - Approuvé par admin

**Migration :** `create_semsar_reviews_table`

---

### 4.2.3 Client

#### Préférences de recherche
- ✅ Sauvegarder les préférences de recherche
- ✅ Filtres : ville, type, catégorie, prix, surface, nombre de pièces
- ✅ Notifications email/SMS
- ✅ Recherche automatique selon les préférences

**Routes :**
- `PUT /profile/preferences` - Mettre à jour les préférences

**Modèle :** `App\Models\UserPreference`

**Champs :**
- `preferred_city` - Ville préférée
- `preferred_type` - Type (vente/location)
- `preferred_category` - Catégorie
- `min_price` / `max_price` - Fourchette de prix
- `min_surface` / `max_surface` - Surface
- `min_rooms` / `max_rooms` - Nombre de pièces
- `email_notifications` - Notifications email
- `sms_notifications` - Notifications SMS

**Migration :** `create_user_preferences_table`

#### Historique des visites
- ✅ Voir toutes ses demandes de visite
- ✅ Statut de chaque demande
- ✅ Détails de l'annonce
- ✅ Informations du propriétaire/semsar
- ✅ Possibilité d'annuler

**Routes :**
- `GET /profile/visit-history` - Historique des visites
- `GET /client/bookings` - Mes réservations

---

## 📁 Structure des Fichiers

```
backend/
├── app/Http/Controllers/
│   ├── Auth/
│   │   ├── RegisterController.php          # Inscription
│   │   ├── PasswordResetController.php     # Réinitialisation mot de passe
│   │   └── VerificationController.php      # Vérification email
│   ├── ProfileController.php               # Gestion des profils
│   └── Semsar/
│       └── ReviewController.php            # Avis sur semsars
│
├── app/Models/
│   ├── User.php                            # Modèle utilisateur (mis à jour)
│   ├── UserPreference.php                  # Préférences utilisateur
│   └── SemsarReview.php                    # Avis sur semsars
│
├── database/migrations/
│   ├── *_add_phone_verification_to_users_table.php
│   ├── *_create_user_preferences_table.php
│   └── *_create_semsar_reviews_table.php
│
└── resources/views/
    ├── auth/
    │   ├── register.blade.php              # Formulaire d'inscription
    │   ├── verify.blade.php                 # Vérification email
    │   └── passwords/
    │       ├── email.blade.php             # Demande réinitialisation
    │       └── reset.blade.php              # Formulaire réinitialisation
    └── profile/
        ├── show.blade.php                   # Profil utilisateur
        ├── request-history.blade.php        # Historique demandes (propriétaire)
        ├── visit-history.blade.php          # Historique visites (client)
        └── semsar-public.blade.php          # Profil public semsar
```

---

## 🔒 Sécurité

### Validations
- ✅ Email unique
- ✅ Téléphone unique (optionnel)
- ✅ Mot de passe minimum 8 caractères
- ✅ Confirmation de mot de passe
- ✅ Validation des fichiers uploadés
- ✅ Vérification du rôle avant accès

### Protection
- ✅ Middleware `auth` sur toutes les routes protégées
- ✅ Middleware `signed` pour les liens de vérification
- ✅ Rate limiting sur les routes sensibles
- ✅ Tokens sécurisés pour la réinitialisation
- ✅ Hash des mots de passe avec bcrypt

---

## 🚀 Utilisation

### Inscription
1. Accéder à `/auth/register`
2. Remplir le formulaire
3. Choisir le rôle
4. Upload CIN si semsar
5. Confirmer l'email

### Connexion
1. Accéder à `/admin/login`
2. Entrer email et mot de passe
3. Cocher "Se souvenir" si souhaité
4. Redirection selon le rôle

### Réinitialisation mot de passe
1. Accéder à `/auth/password/reset`
2. Entrer l'email
3. Recevoir le lien par email
4. Cliquer sur le lien
5. Entrer le nouveau mot de passe

### Gestion du profil
1. Accéder à `/profile`
2. Modifier les informations
3. Changer le mot de passe si nécessaire
4. Mettre à jour les préférences (client)
5. Upload CIN (semsar)

---

## 📝 Notes Importantes

1. **Vérification Semsar** : Les semsars doivent uploader leur CIN et être validés par un admin
2. **Email vérifié** : Certaines fonctionnalités peuvent nécessiter un email vérifié
3. **Modération avis** : Les avis sur les semsars sont modérés par l'admin
4. **Préférences** : Les préférences de recherche sont optionnelles mais améliorent l'expérience

---

**Date de création :** 2025-01-30  
**Version :** 1.0.0
