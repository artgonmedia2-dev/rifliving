# 🎯 Système de Gestion des Types d'Utilisateurs

## 📋 Vue d'ensemble

Ce document décrit le système complet de gestion des différents types d'utilisateurs de la plateforme Rifliving, avec leurs fonctionnalités spécifiques.

---

## 👥 Types d'Utilisateurs

### 1. 👨‍💼 Administrateur

**Rôle :** `admin`

**Fonctionnalités :**

#### 1.1 Gestion globale de la plateforme
- ✅ Accès au dashboard administratif complet
- ✅ Vue d'ensemble de toutes les statistiques
- ✅ Gestion de tous les utilisateurs
- ✅ Gestion de toutes les annonces
- ✅ Gestion de toutes les réservations

**Routes :**
- `GET /admin/dashboard` - Tableau de bord principal
- `GET /admin/users` - Liste des utilisateurs
- `GET /admin/listings` - Liste des annonces
- `GET /admin/bookings` - Liste des réservations

#### 1.2 Validation des semsars
- ✅ Voir la liste des semsars en attente de vérification
- ✅ Vérifier un semsar (activer `is_verified`)
- ✅ Consulter les documents CIN des semsars
- ✅ Approuver ou rejeter les demandes de semsars

**Routes :**
- `GET /admin/roles/validate-semsars` - Liste des semsars à valider
- `POST /admin/users/{id}/verify` - Vérifier un semsar

#### 1.3 Gestion des abonnements
- ✅ Gérer les abonnements des utilisateurs
- ✅ Voir les statistiques d'abonnements
- ✅ Activer/désactiver des abonnements

**Routes :**
- `GET /admin/roles/subscriptions` - Gestion des abonnements

#### 1.4 Supervision des contenus
- ✅ Modérer les annonces publiées
- ✅ Vérifier la conformité des contenus
- ✅ Gérer les signalements
- ✅ Approuver ou supprimer des annonces

**Routes :**
- `GET /admin/roles/content-supervision` - Supervision des contenus

---

### 2. 🏠 Propriétaire

**Rôle :** `proprietaire`

**Fonctionnalités :**

#### 2.1 Publier des biens immobiliers
- ✅ Créer de nouvelles annonces
- ✅ Ajouter des photos
- ✅ Définir le prix et les caractéristiques
- ✅ Choisir le type (vente/location)
- ✅ Sélectionner la catégorie (appartement, maison, terrain, local commercial)

**Routes :**
- `GET /proprietaire/listings/create` - Formulaire de création
- `POST /proprietaire/listings` - Créer une annonce

#### 2.2 Gérer ses annonces
- ✅ Voir toutes ses annonces
- ✅ Modifier ses annonces
- ✅ Supprimer ses annonces
- ✅ Changer le statut (disponible, réservé, vendu, loué)
- ✅ Mettre en vedette ses annonces

**Routes :**
- `GET /proprietaire/listings` - Liste de mes annonces

#### 2.3 Choisir un semsar
- ✅ Voir la liste des semsars vérifiés
- ✅ Assigner un semsar à une annonce
- ✅ Gérer les semsars assignés

**Routes :**
- `GET /proprietaire/listings/{id}/choose-semsar` - Choisir un semsar
- `POST /proprietaire/listings/{id}/assign-semsar` - Assigner un semsar

#### 2.4 Recevoir des demandes de visite
- ✅ Voir toutes les demandes de visite sur ses annonces
- ✅ Accepter ou refuser les demandes
- ✅ Gérer le calendrier des visites
- ✅ Contacter les clients

**Routes :**
- `GET /proprietaire/bookings` - Mes demandes de visite
- `PUT /proprietaire/bookings/{id}/status` - Mettre à jour le statut

---

### 3. 🤝 Semsar (Courtier)

**Rôle :** `semsar`

**Prérequis :** Le compte doit être vérifié (`is_verified = true`)

**Fonctionnalités :**

#### 3.1 Profil vérifié
- ✅ Le compte doit être vérifié par un administrateur
- ✅ Upload de la carte d'identité (CIN)
- ✅ Validation par l'administrateur

**Vérification :**
- Le semsar ne peut pas utiliser les fonctionnalités tant que `is_verified = false`
- Un middleware vérifie automatiquement le statut

#### 3.2 Réception de leads
- ✅ Voir les nouvelles demandes de visite
- ✅ Voir les leads sur les annonces qui lui sont assignées
- ✅ Filtrer les leads par statut
- ✅ Voir les informations des clients

**Routes :**
- `GET /semsar/leads` - Liste des leads

#### 3.3 Gestion des visites
- ✅ Voir le calendrier des visites confirmées
- ✅ Gérer les rendez-vous
- ✅ Confirmer ou annuler des visites
- ✅ Suivre les visites effectuées

**Routes :**
- `GET /semsar/visits` - Liste des visites

#### 3.4 Communication avec les clients
- ✅ Envoyer des messages aux clients
- ✅ Recevoir des messages
- ✅ Gérer les conversations
- ✅ Notifications de nouveaux messages

**Routes :**
- `GET /semsar/messages` - Messagerie

**Dashboard Semsar :**
- `GET /semsar/dashboard` - Vue d'ensemble du semsar

---

### 4. 👤 Client (Acheteur / Locataire)

**Rôle :** `client`

**Fonctionnalités :**

#### 4.1 Recherche de biens
- ✅ Rechercher des biens par ville
- ✅ Filtrer par type (vente/location)
- ✅ Filtrer par catégorie
- ✅ Filtrer par prix maximum
- ✅ Voir les détails des annonces
- ✅ Voir les photos

**Routes :**
- `GET /client/search` - Recherche de biens

#### 4.2 Demande de visite
- ✅ Demander une visite pour un bien
- ✅ Choisir une date et heure
- ✅ Ajouter un message optionnel
- ✅ Suivre le statut de sa demande

**Routes :**
- `POST /client/listings/{id}/request-visit` - Demander une visite
- `GET /client/bookings` - Mes demandes de visite

#### 4.3 Contact avec semsar / propriétaire
- ✅ Contacter le propriétaire d'un bien
- ✅ Contacter le semsar assigné
- ✅ Envoyer des messages
- ✅ Recevoir des réponses

**Routes :**
- `GET /client/listings/{id}/contact` - Page de contact
- `POST /client/listings/{id}/send-message` - Envoyer un message

---

## 🔐 Système de Permissions

### Middleware de Vérification

Chaque contrôleur vérifie automatiquement le rôle de l'utilisateur :

```php
// Exemple pour Semsar
public function __construct()
{
    $this->middleware(function ($request, $next) {
        $user = auth()->user();
        if ($user->role !== 'semsar' || !$user->is_verified) {
            abort(403, 'Accès non autorisé');
        }
        return $next($request);
    });
}
```

### Restrictions par Rôle

- **Admin** : Accès à tout
- **Propriétaire** : Peut gérer ses propres annonces et réservations
- **Semsar** : Doit être vérifié pour accéder aux fonctionnalités
- **Client** : Peut rechercher et demander des visites

---

## 📁 Structure des Fichiers

```
backend/
├── app/Http/Controllers/
│   ├── Admin/
│   │   ├── AdminController.php          # Fonctionnalités admin spécifiques
│   │   ├── UserController.php           # Gestion des utilisateurs
│   │   ├── ListingController.php        # Gestion des annonces
│   │   └── BookingController.php        # Gestion des réservations
│   ├── Proprietaire/
│   │   └── ProprietaireController.php   # Fonctionnalités propriétaire
│   ├── Semsar/
│   │   └── SemsarController.php          # Fonctionnalités semsar
│   └── Client/
│       └── ClientController.php         # Fonctionnalités client
│
└── resources/views/
    ├── admin/
    │   ├── roles/
    │   │   ├── validate-semsars.blade.php
    │   │   ├── subscriptions.blade.php
    │   │   └── content-supervision.blade.php
    ├── proprietaire/
    │   ├── listings/
    │   │   ├── index.blade.php
    │   │   ├── create.blade.php
    │   │   └── choose-semsar.blade.php
    │   └── bookings/
    │       └── index.blade.php
    ├── semsar/
    │   ├── dashboard.blade.php
    │   ├── leads/
    │   │   └── index.blade.php
    │   ├── visits/
    │   │   └── index.blade.php
    │   └── messages/
    │       └── index.blade.php
    └── client/
        ├── search.blade.php
        ├── bookings/
        │   └── index.blade.php
        └── contact.blade.php
```

---

## 🚀 Utilisation

### Pour un Administrateur

1. Se connecter à `/admin/login`
2. Accéder au dashboard : `/admin/dashboard`
3. Valider les semsars : `/admin/roles/validate-semsars`
4. Superviser les contenus : `/admin/roles/content-supervision`

### Pour un Propriétaire

1. Se connecter
2. Publier une annonce : `/proprietaire/listings/create`
3. Gérer ses annonces : `/proprietaire/listings`
4. Voir les demandes : `/proprietaire/bookings`

### Pour un Semsar

1. Se connecter (doit être vérifié)
2. Voir les leads : `/semsar/leads`
3. Gérer les visites : `/semsar/visits`
4. Dashboard : `/semsar/dashboard`

### Pour un Client

1. Se connecter
2. Rechercher des biens : `/client/search`
3. Demander une visite : `/client/listings/{id}/request-visit`
4. Voir mes réservations : `/client/bookings`

---

## 📝 Notes Importantes

1. **Vérification Semsar** : Les semsars doivent être vérifiés par un admin avant d'utiliser les fonctionnalités
2. **Permissions** : Chaque contrôleur vérifie automatiquement les permissions
3. **Relations** : Les utilisateurs peuvent avoir plusieurs annonces et réservations
4. **Sécurité** : Toutes les routes sont protégées par le middleware `auth`

---

**Date de création :** 2025-01-26  
**Version :** 1.0.0
