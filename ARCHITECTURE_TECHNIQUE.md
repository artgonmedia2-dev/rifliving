# ARCHITECTURE TECHNIQUE - PROJET RIFLIVING

**Version:** 2.0  
**Date:** 2026-02-01  
**Dernière mise à jour:** 2026-02-01  
**Architecte:** Senior Distributed Systems Architect

---

## 📋 TABLE DES MATIÈRES

1. [Vue d'ensemble](#vue-densemble)
2. [Architecture Globale](#architecture-globale)
3. [Diagramme d'Architecture](#diagramme-darchitecture)
4. [Responsabilités par Couche](#responsabilités-par-couche)
5. [Flux de Données](#flux-de-données)
6. [Stack Technique](#stack-technique)
7. [Structure des Dossiers](#structure-des-dossiers)
8. [Exemples d'API](#exemples-dapi)
9. [Sécurité](#sécurité)
10. [Performance et Scalabilité](#performance-et-scalabilité)
11. [Process de Déploiement](#process-de-déploiement)
12. [Bonnes Pratiques](#bonnes-pratiques)

---

## 🎯 VUE D'ENSEMBLE

### Architecture Cible

```
┌─────────────────┐     ┌─────────────────┐
│  Frontend Web   │     │  Mobile App     │
│   (Node.js)     │     │   (Flutter)     │
│   Next.js/React │     │                 │
└────────┬────────┘     └────────┬────────┘
         │                       │
         │  HTTPS / REST API     │
         │  Sanctum + Refresh    │
         │  Tokens               │
         │                       │
         └───────────┬───────────┘
                     │
         ┌───────────▼───────────┐
         │   Backend Laravel      │
         │   API REST             │
         │   Sanctum + Refresh    │
         │   Tokens               │
         │   DTOs + Services      │
         │   Events + Jobs        │
         └───────────┬───────────┘
                     │
         ┌───────────▼───────────┐
         │   Database (MySQL)    │
         │   - Users             │
         │   - Listings          │
         │   - Bookings          │
         │   - Messages          │
         │   - RefreshTokens     │
         │                       │
         │   Redis (Cache)       │
         │   - Cache listings    │
         │   - Sessions          │
         │   - Queues            │
         └───────────────────────┘
```

### Principes Architecturaux

1. **Séparation des responsabilités** : Front, Back, Mobile complètement séparés
2. **API-First** : Toute communication via API REST
3. **Stateless** : Pas de session serveur, JWT pour l'authentification
4. **Scalable** : Architecture horizontale
5. **Sécurisé** : HTTPS, JWT, CORS, Rate Limiting
6. **Maintenable** : Code modulaire, tests, documentation

---

## 🏗️ ARCHITECTURE GLOBALE

### Composants Principaux

```
┌─────────────────────────────────────────────────────────────┐
│                    COUCHE PRÉSENTATION                     │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  ┌──────────────────┐          ┌──────────────────┐        │
│  │  Frontend Web    │          │  Mobile App      │        │
│  │  (Node.js)       │          │  (Flutter)        │        │
│  │                  │          │                  │        │
│  │  - Next.js       │          │  - Flutter       │        │
│  │  - React         │          │  - Provider      │        │
│  │  - TypeScript    │          │  - HTTP Client   │        │
│  │  - Axios         │          │  - Local Storage │        │
│  └────────┬─────────┘          └────────┬─────────┘        │
│           │                              │                  │
└───────────┼──────────────────────────────┼──────────────────┘
            │                              │
            │         HTTPS / REST          │
            │         JWT / Sanctum          │
            │                              │
┌───────────┼──────────────────────────────┼──────────────────┐
│           │                              │                  │
│  ┌────────▼──────────────────────────────▼─────────┐       │
│  │         COUCHE API (Laravel)                     │       │
│  ├──────────────────────────────────────────────────┤       │
│  │                                                  │       │
│  │  ┌──────────────┐  ┌──────────────┐            │       │
│  │  │  Controllers │  │  Middleware │            │       │
│  │  │  - Auth      │  │  - Auth     │            │       │
│  │  │  - Listings  │  │  - CORS     │            │       │
│  │  │  - Bookings  │  │  - Rate Lim │            │       │
│  │  └──────┬───────┘  └──────┬──────┘            │       │
│  │         │                  │                    │       │
│  │  ┌──────▼──────────────────▼──────┐           │       │
│  │  │         Services Layer          │           │       │
│  │  │  - Business Logic               │           │       │
│  │  │  - Validation                   │           │       │
│  │  └──────┬──────────────────┬───────┘           │       │
│  │         │                  │                    │       │
│  │  ┌──────▼──────┐  ┌───────▼──────┐            │       │
│  │  │   Models    │  │  Repositories │            │       │
│  │  │  - User     │  │  - UserRepo   │            │       │
│  │  │  - Listing  │  │  - Listing   │            │       │
│  │  │  - Booking  │  │  - Booking   │            │       │
│  │  └──────┬──────┘  └───────┬──────┘            │       │
│  │         │                  │                    │       │
│  └─────────┼──────────────────┼────────────────────┘       │
│            │                  │                              │
└────────────┼──────────────────┼──────────────────────────────┘
             │                  │
┌────────────▼──────────────────▼──────────────────────────────┐
│                    COUCHE DONNÉES                            │
├────────────────────────────────────────────────────────────────┤
│                                                                │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐       │
│  │   MySQL      │  │    Redis     │  │   Storage    │       │
│  │   Database   │  │    Cache     │  │   Files     │       │
│  │              │  │              │  │   (S3/Local) │       │
│  └──────────────┘  └──────────────┘  └──────────────┘       │
│                                                                │
└────────────────────────────────────────────────────────────────┘
```

---

## 📊 DIAGRAMME D'ARCHITECTURE

### Architecture Détaillée

```
┌─────────────────────────────────────────────────────────────────┐
│                         CLIENT LAYER                            │
├─────────────────────────────────────────────────────────────────┤
│                                                                 │
│  ┌──────────────────────────────────────────────────────────┐  │
│  │  FRONTEND WEB (Node.js/Next.js)                          │  │
│  │  ┌────────────┐  ┌────────────┐  ┌────────────┐          │  │
│  │  │   Pages    │  │ Components │  │   State   │          │  │
│  │  │  (SSR/SSG) │  │  (React)   │  │ (Zustand) │          │  │
│  │  └─────┬──────┘  └─────┬──────┘  └─────┬──────┘          │  │
│  │        │               │               │                 │  │
│  │  ┌─────▼────────────────▼───────────────▼──────┐        │  │
│  │  │         API Client Layer                     │        │  │
│  │  │  - Axios/Fetch                               │        │  │
│  │  │  - JWT Token Management                      │        │  │
│  │  │  - Request Interceptors                      │        │  │
│  │  │  - Error Handling                           │        │  │
│  │  └──────────────────────────────────────────────┘        │  │
│  └──────────────────────────────────────────────────────────┘  │
│                                                                 │
│  ┌──────────────────────────────────────────────────────────┐  │
│  │  MOBILE APP (Flutter)                                    │  │
│  │  ┌────────────┐  ┌────────────┐  ┌────────────┐         │  │
│  │  │  Screens   │  │  Widgets   │  │ Providers  │         │  │
│  │  │  (UI)      │  │  (Reusable)│  │  (State)   │         │  │
│  │  └─────┬──────┘  └─────┬──────┘  └─────┬──────┘         │  │
│  │        │               │               │                │  │
│  │  ┌─────▼────────────────▼───────────────▼──────┐        │  │
│  │  │         API Service Layer                   │        │  │
│  │  │  - HTTP Client                              │        │  │
│  │  │  - JWT Token Storage (SharedPrefs)          │        │  │
│  │  │  - Request/Response Interceptors            │        │  │
│  │  │  - Error Handling                           │        │  │
│  │  └──────────────────────────────────────────────┘        │  │
│  └──────────────────────────────────────────────────────────┘  │
│                                                                 │
└───────────────────────────────┬───────────────────────────────┘
                                 │
                    ┌────────────▼────────────┐
                    │   HTTPS / REST API       │
                    │   JWT Bearer Token       │
                    │   CORS Enabled           │
                    └────────────┬────────────┘
                                 │
┌─────────────────────────────────▼─────────────────────────────────┐
│                      API GATEWAY LAYER                             │
├─────────────────────────────────────────────────────────────────────┤
│                                                                     │
│  ┌─────────────────────────────────────────────────────────────┐ │
│  │  LARAVEL API (Backend)                                       │ │
│  │                                                              │ │
│  │  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐     │ │
│  │  │  Middleware  │  │   Routes     │  │  Controllers │     │ │
│  │  │  - Auth      │  │  - API v1    │  │  - Auth      │     │ │
│  │  │  - CORS      │  │  - Protected │  │  - Listings  │     │ │
│  │  │  - Rate Lim  │  │  - Public    │  │  - Bookings  │     │ │
│  │  │  - Logging   │  │              │  │  - Users     │     │ │
│  │  └──────┬───────┘  └──────┬───────┘  └──────┬───────┘     │ │
│  │         │                  │                  │             │ │
│  │  ┌──────▼──────────────────▼──────────────────▼───────┐   │ │
│  │  │              Service Layer                          │   │
│  │  │  - AuthService                                      │   │
│  │  │  - ListingService                                   │   │
│  │  │  - BookingService                                   │   │
│  │  │  - NotificationService                              │   │
│  │  │  - ChatService                                      │   │
│  │  └──────┬──────────────────┬──────────────────┬───────┘   │ │
│  │         │                  │                  │             │ │
│  │  ┌──────▼──────┐  ┌────────▼──────┐  ┌───────▼──────┐     │ │
│  │  │  Policies   │  │  Repositories │  │   Events     │     │ │
│  │  │  - Listing  │  │  - UserRepo   │  │  - Listeners │     │ │
│  │  │  - Booking  │  │  - ListingRepo│  │  - Jobs      │     │ │
│  │  │  - User     │  │  - BookingRepo│  │  - Queues    │     │ │
│  │  │             │  │  - MessageRepo│  │  - DTOs      │     │ │
│  │  └──────┬──────┘  └────────┬──────┘  └───────┬──────┘     │ │
│  │         │                  │                  │             │ │
│  │  ┌──────▼───────────────────▼──────────────────▼───────┐   │ │
│  │  │              Models (Eloquent)                      │   │
│  │  │  - User, Listing, Booking, Message                  │   │
│  │  │  - RefreshToken (Auth)                              │   │
│  │  │  - Relationships (BelongsTo, HasMany)               │   │
│  │  │  - Scopes, Accessors, Mutators                      │   │
│  │  │                                                      │   │
│  │  │              DTOs (Data Transfer Objects)            │   │
│  │  │  - ListingData, BookingData, UserData              │   │
│  │  │  - Type Safety, Validation                         │   │
│  │  └──────┬──────────────────┬──────────────────┬───────┘   │ │
│  │         │                  │                  │             │ │
│  └─────────┼──────────────────┼──────────────────┼─────────────┘ │
│             │                  │                  │               │
└─────────────┼──────────────────┼──────────────────┼─────────────┘
               │                  │                  │
┌──────────────▼──────────────────▼──────────────────▼──────────────┐
│                      DATA LAYER                                    │
├────────────────────────────────────────────────────────────────────┤
│                                                                     │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐            │
│  │    MySQL      │  │    Redis     │  │   Storage    │            │
│  │  (Primary DB) │  │   (Cache)    │  │  (Files)     │            │
│  │               │  │              │  │              │            │
│  │  - Users      │  │  - Sessions  │  │  - Images    │            │
│  │  - Listings   │  │  - Cache     │  │  - Documents │            │
│  │  - Bookings   │  │  - Rate Lim   │  │  - CIN Files │            │
│  │  - ...        │  │  - Queues    │  │              │            │
│  └──────────────┘  └──────────────┘  └──────────────┘            │
│                                                                     │
└────────────────────────────────────────────────────────────────────┘
```

---

## 🎯 RESPONSABILITÉS PAR COUCHE

### 1. Frontend Web (Node.js/Next.js)

**Responsabilités :**
- ✅ Rendu des pages (SSR/SSG/CSR)
- ✅ Gestion de l'état client (Zustand/Redux)
- ✅ Authentification côté client
- ✅ Gestion des tokens JWT
- ✅ Appels API via Axios
- ✅ Validation des formulaires
- ✅ Gestion des erreurs utilisateur
- ✅ Optimisation SEO (SSR)
- ✅ Code splitting et lazy loading

**Technologies :**
- Next.js 14+ (React Framework)
- TypeScript
- Zustand ou Redux Toolkit (State Management)
- Axios (HTTP Client)
- React Hook Form (Form Management)
- Zod (Validation)
- Tailwind CSS (Styling)

**Ne fait PAS :**
- ❌ Logique métier complexe
- ❌ Validation serveur (seulement côté client)
- ❌ Accès direct à la base de données
- ❌ Gestion des sessions serveur

### 2. Backend Laravel (API REST)

**Responsabilités :**
- ✅ Authentification (Sanctum/JWT)
- ✅ Validation des données
- ✅ Logique métier
- ✅ Gestion des permissions (Policies)
- ✅ Gestion des fichiers (upload)
- ✅ Cache et optimisation
- ✅ Rate limiting
- ✅ Logging et monitoring
- ✅ Gestion des queues (jobs)
- ✅ Notifications

**Technologies :**
- Laravel 11+
- Laravel Sanctum (Auth)
- Refresh Tokens (implémenté)
- Spatie Permission (RBAC)
- Laravel Queue (Jobs)
- Redis (Cache)
- MySQL (Database)
- DTOs (Data Transfer Objects)

**Ne fait PAS :**
- ❌ Rendu HTML (sauf admin)
- ❌ Gestion de l'état client
- ❌ Logique de présentation

### 3. Application Mobile (Flutter)

**Responsabilités :**
- ✅ Interface utilisateur native
- ✅ Gestion de l'état (Provider/Riverpod)
- ✅ Stockage local (SharedPreferences)
- ✅ Appels API
- ✅ Gestion des tokens
- ✅ Gestion offline (optionnelle)
- ✅ Notifications push
- ✅ Géolocalisation

**Technologies :**
- Flutter 3.2+
- Provider ou Riverpod (State Management)
- HTTP Package (API Calls)
- Shared Preferences (Local Storage)
- Cached Network Image (Images)
- Geolocator (Location)

**Ne fait PAS :**
- ❌ Logique métier complexe
- ❌ Validation serveur
- ❌ Accès direct à la base de données

---

## 🔄 FLUX DE DONNÉES

### Flux d'Authentification

```
┌──────────┐                    ┌──────────┐                    ┌──────────┐
│  Client  │                    │   API    │                    │ Database │
│ (Web/Mob)│                    │ Laravel  │                    │  MySQL   │
└────┬─────┘                    └────┬─────┘                    └────┬─────┘
     │                                │                                │
     │ 1. POST /api/auth/login        │                                │
     │    {email, password}          │                                │
     │───────────────────────────────>│                                │
     │                                │                                │
     │                                │ 2. Query User                  │
     │                                │───────────────────────────────>│
     │                                │                                │
     │                                │ 3. Verify Password             │
     │                                │<───────────────────────────────│
     │                                │                                │
     │                                │ 4. Generate JWT Token          │
     │                                │    (Sanctum)                   │
     │                                │                                │
     │ 5. Response                    │                                │
     │    {access_token, user}        │                                │
     │<───────────────────────────────│                                │
     │                                │                                │
     │ 6. Store Token (LocalStorage/  │                                │
     │    SharedPreferences)          │                                │
     │                                │                                │
     │ 7. Subsequent Requests         │                                │
     │    Header: Authorization:       │                                │
     │    Bearer {token}              │                                │
     │───────────────────────────────>│                                │
     │                                │                                │
     │                                │ 8. Validate Token              │
     │                                │    (Sanctum Middleware)         │
     │                                │                                │
     │ 9. Response                    │                                │
     │<───────────────────────────────│                                │
```

### Flux de Création d'Annonce

```
┌──────────┐                    ┌──────────┐                    ┌──────────┐
│  Client  │                    │   API    │                    │ Database │
│ (Web/Mob)│                    │ Laravel  │                    │  MySQL   │
└────┬─────┘                    └────┬─────┘                    └────┬─────┘
     │                                │                                │
     │ 1. POST /api/listings          │                                │
     │    Header: Bearer {token}      │                                │
     │    Body: {title, price, ...}   │                                │
     │───────────────────────────────>│                                │
     │                                │                                │
     │                                │ 2. Middleware: Auth Check       │
     │                                │    (Sanctum)                   │
     │                                │                                │
     │                                │ 3. Policy: Can Create?         │
     │                                │    (Role: semsar/proprietaire) │
     │                                │                                │
     │                                │ 4. Validation                  │
     │                                │    (Request Validation)         │
     │                                │                                │
     │                                │ 5. DTO: ListingData::fromArray│
     │                                │    (Validation + Type Safety)   │
     │                                │                                │
     │                                │ 6. Service: Create Listing   │
     │                                │    (Business Logic)            │
     │                                │                                │
     │                                │ 7. Upload Files (if any)       │
     │                                │    (Storage)                   │
     │                                │                                │
     │                                │ 8. Job: ProcessImageUpload     │
     │                                │    (Async - Queue)             │
     │                                │                                │
     │                                │ 9. Insert into Database         │
     │                                │───────────────────────────────>│
     │                                │                                │
     │                                │ 10. Invalidate Cache           │
     │                                │     (listings.*)               │
     │                                │                                │
     │                                │ 11. Response                   │
     │                                │<───────────────────────────────│
     │                                │                                │
     │ 12. Response                   │                                │
     │     {listing object}           │                                │
     │<───────────────────────────────│                                │
     │                                │                                │
     │ 13. Update UI State            │                                │
     │                                │                                │
```

### Flux de Réservation

```
┌──────────┐                    ┌──────────┐                    ┌──────────┐
│  Client  │                    │   API    │                    │ Database │
│ (Web/Mob)│                    │ Laravel  │                    │  MySQL   │
└────┬─────┘                    └────┬─────┘                    └────┬─────┘
     │                                │                                │
     │ 1. POST /api/bookings          │                                │
     │    {listing_id, date, message} │                                │
     │───────────────────────────────>│                                │
     │                                │                                │
     │                                │ 2. Auth Check                  │
     │                                │                                │
     │                                │ 3. Validation                  │
     │                                │    (Request Validation)         │
     │                                │                                │
     │                                │ 4. DTO: BookingData::fromArray │
     │                                │    (Validation + Type Safety)   │
     │                                │                                │
     │                                │ 5. Service: Create Booking     │
     │                                │    - Check: Not own listing     │
     │                                │    - Check: Listing available  │
     │                                │───────────────────────────────>│
     │                                │<───────────────────────────────│
     │                                │                                │
     │                                │ 6. Create Booking              │
     │                                │───────────────────────────────>│
     │                                │                                │
     │                                │ 7. Dispatch Event              │
     │                                │    BookingCreated              │
     │                                │                                │
     │                                │ 8. Listener: Send Notification │
     │                                │    (Async - Queue)             │
     │                                │                                │
     │ 9. Response                    │                                │
     │    {booking object}            │                                │
     │<───────────────────────────────│                                │
```

---

## 🛠️ STACK TECHNIQUE

### Frontend Web

```json
{
  "framework": "Next.js 14+",
  "language": "TypeScript",
  "ui": "React 18+",
  "styling": "Tailwind CSS",
  "state": "Zustand ou Redux Toolkit",
  "forms": "React Hook Form + Zod",
  "http": "Axios",
  "auth": "NextAuth.js (optionnel) ou custom JWT",
  "build": "Turbopack (Next.js)",
  "deploy": "Vercel / AWS / Docker"
}
```

### Backend Laravel

```json
{
  "framework": "Laravel 11+",
  "php": "PHP 8.2+",
  "auth": "Laravel Sanctum",
  "permissions": "Spatie Laravel Permission",
  "cache": "Redis",
  "database": "MySQL 8.0+",
  "queue": "Laravel Queue (Redis)",
  "storage": "Laravel Filesystem (S3/Local)",
  "validation": "Laravel Validation",
  "api": "REST API",
  "docs": "Laravel API Resources"
}
```

### Mobile Flutter

```yaml
flutter: "3.2+"
dart: "3.2+"
state_management: "Provider ou Riverpod"
http: "http package"
storage: "shared_preferences"
images: "cached_network_image"
location: "geolocator"
notifications: "firebase_messaging"
```

### Infrastructure

```yaml
Web Server: "Nginx"
Application Server: "PHP-FPM (Laravel)"
Database: "MySQL 8.0"
Cache: "Redis"
Queue: "Redis + Laravel Queue Worker"
Storage: "AWS S3 ou Local Storage"
CDN: "CloudFront / Cloudflare"
SSL: "Let's Encrypt"
Monitoring: "Sentry / New Relic"
Logging: "Laravel Log / CloudWatch"
```

---

## 📁 STRUCTURE DES DOSSIERS

### Frontend Web (Next.js)

```
frontend/
├── .next/                    # Build output
├── .env.local                 # Environment variables
├── .env.example
├── next.config.js
├── tsconfig.json
├── tailwind.config.js
├── package.json
│
├── public/                    # Static files
│   ├── images/
│   ├── icons/
│   └── favicon.ico
│
├── src/
│   ├── app/                   # Next.js App Router
│   │   ├── layout.tsx
│   │   ├── page.tsx
│   │   ├── (auth)/
│   │   │   ├── login/
│   │   │   └── register/
│   │   ├── (dashboard)/
│   │   │   ├── listings/
│   │   │   └── bookings/
│   │   └── api/               # API Routes (if needed)
│   │
│   ├── components/            # React Components
│   │   ├── common/
│   │   │   ├── Button.tsx
│   │   │   ├── Input.tsx
│   │   │   └── Card.tsx
│   │   ├── layout/
│   │   │   ├── Header.tsx
│   │   │   ├── Sidebar.tsx
│   │   │   └── Footer.tsx
│   │   └── features/
│   │       ├── listings/
│   │       └── bookings/
│   │
│   ├── lib/                   # Utilities
│   │   ├── api/
│   │   │   ├── client.ts      # Axios instance
│   │   │   ├── auth.ts        # Auth API calls
│   │   │   ├── listings.ts
│   │   │   └── bookings.ts
│   │   ├── hooks/
│   │   │   ├── useAuth.ts
│   │   │   └── useApi.ts
│   │   ├── utils/
│   │   │   ├── validation.ts
│   │   │   └── formatters.ts
│   │   └── store/             # Zustand stores
│   │       ├── authStore.ts
│   │       └── listingStore.ts
│   │
│   ├── types/                 # TypeScript types
│   │   ├── api.ts
│   │   ├── user.ts
│   │   └── listing.ts
│   │
│   └── styles/
│       └── globals.css
│
└── tests/                     # Tests
    ├── unit/
    └── integration/
```

### Backend Laravel

```
backend/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/
│   │   │   │   ├── AuthController.php
│   │   │   │   ├── ListingController.php
│   │   │   │   └── BookingController.php
│   │   │   └── Controller.php
│   │   │
│   │   ├── Middleware/
│   │   │   ├── Authenticate.php
│   │   │   ├── CheckRole.php
│   │   │   └── RateLimitApi.php
│   │   │
│   │   ├── Requests/
│   │   │   ├── CreateListingRequest.php
│   │   │   ├── UpdateListingRequest.php
│   │   │   └── CreateBookingRequest.php
│   │   │
│   │   └── Resources/
│   │       ├── UserResource.php
│   │       ├── ListingResource.php
│   │       └── BookingResource.php
│   │
│   ├── Models/
│   │   ├── User.php
│   │   ├── Listing.php
│   │   └── Booking.php
│   │
│   ├── Services/
│   │   ├── AuthService.php
│   │   ├── ListingService.php
│   │   ├── BookingService.php
│   │   └── FileUploadService.php
│   │
│   ├── Repositories/
│   │   ├── UserRepository.php
│   │   ├── ListingRepository.php
│   │   └── BookingRepository.php
│   │
│   ├── Policies/
│   │   ├── ListingPolicy.php
│   │   ├── BookingPolicy.php
│   │   └── UserPolicy.php
│   │
│   ├── Events/
│   │   ├── BookingCreated.php
│   │   └── ListingCreated.php
│   │
│   ├── Listeners/
│   │   ├── SendBookingNotification.php
│   │   └── SendListingNotification.php
│   │
│   └── Jobs/
│       ├── ProcessImageUpload.php
│       └── SendEmailNotification.php
│
├── config/
│   ├── sanctum.php
│   ├── cors.php
│   └── cache.php
│
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
│
├── routes/
│   ├── api.php
│   └── web.php
│
├── storage/
│   ├── app/
│   │   └── public/
│   │       └── uploads/
│   └── logs/
│
├── tests/
│   ├── Feature/
│   └── Unit/
│
└── .env
```

### Mobile Flutter

```
mobile/
├── lib/
│   ├── main.dart
│   │
│   ├── core/
│   │   ├── api/
│   │   │   ├── api_service.dart
│   │   │   ├── auth_api.dart
│   │   │   ├── listing_api.dart
│   │   │   └── booking_api.dart
│   │   │
│   │   ├── providers/
│   │   │   ├── auth_provider.dart
│   │   │   └── listing_provider.dart
│   │   │
│   │   ├── models/
│   │   │   ├── user.dart
│   │   │   ├── listing.dart
│   │   │   └── booking.dart
│   │   │
│   │   ├── utils/
│   │   │   ├── constants.dart
│   │   │   └── validators.dart
│   │   │
│   │   └── theme/
│   │       └── app_theme.dart
│   │
│   ├── features/
│   │   ├── auth/
│   │   │   ├── screens/
│   │   │   │   ├── login_screen.dart
│   │   │   │   └── register_screen.dart
│   │   │   └── widgets/
│   │   │
│   │   ├── listings/
│   │   │   ├── screens/
│   │   │   │   ├── home_screen.dart
│   │   │   │   ├── listing_detail_screen.dart
│   │   │   │   └── create_listing_screen.dart
│   │   │   └── widgets/
│   │   │       └── listing_card.dart
│   │   │
│   │   └── bookings/
│   │       ├── screens/
│   │       │   └── my_bookings_screen.dart
│   │       └── widgets/
│   │
│   └── shared/
│       ├── widgets/
│       │   ├── button.dart
│       │   └── input_field.dart
│       └── constants/
│
├── assets/
│   ├── images/
│   └── icons/
│
├── test/
│   └── ...
│
└── pubspec.yaml
```

---

## 📡 EXEMPLES D'API

### Endpoints Principaux

#### Authentification

```http
POST /api/auth/register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "role": "client",
  "phone": "+212612345678"
}

Response: 201 Created
{
  "access_token": "1|xxxxxxxxxxxx",
  "token_type": "Bearer",
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "role": "client"
  }
}
```

```http
POST /api/auth/login
Content-Type: application/json

{
  "email": "john@example.com",
  "password": "password123"
}

Response: 200 OK
{
  "access_token": "1|xxxxxxxxxxxx",
  "token_type": "Bearer",
  "user": { ... }
}
```

```http
POST /api/auth/refresh
Content-Type: application/json

{
  "refresh_token": "xxxxxxxxxxxx"
}

Response: 200 OK
{
  "access_token": "1|xxxxxxxxxxxx",
  "refresh_token": "yyyyyyyyyyyy",
  "token_type": "Bearer",
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "role": "client"
  }
}
```

```http
POST /api/auth/logout
Authorization: Bearer {token}

Response: 200 OK
{
  "message": "Logged out successfully"
}
```

#### Listings

```http
GET /api/listings?city=Nador&type=vente&max_price=500000
Authorization: Bearer {token} (optional for public)

Response: 200 OK
{
  "data": [
    {
      "id": 1,
      "title": "Appartement moderne",
      "price": "350000.00",
      "type": "vente",
      "category": "appartement",
      "city": "Nador",
      "district": "Centre",
      "status": "disponible",
      "owner": {
        "id": 2,
        "name": "Jane Smith",
        "phone": "+212612345679",
        "role": "semsar",
        "is_verified": true
      },
      "photos": ["url1", "url2"],
      "created_at": "2025-01-26T10:00:00.000000Z"
    }
  ],
  "current_page": 1,
  "per_page": 20,
  "total": 150
}
```

```http
POST /api/listings
Authorization: Bearer {token}
Content-Type: application/json

{
  "title": "Villa avec jardin",
  "description": "Belle villa...",
  "type": "vente",
  "category": "maison",
  "price": 850000,
  "surface": 200,
  "rooms": 5,
  "bathrooms": 3,
  "city": "Nador",
  "district": "Quartier résidentiel",
  "address": "123 Rue Example",
  "latitude": 35.1681,
  "longitude": -2.9333,
  "photos": ["base64_or_url"]
}

Response: 201 Created
{
  "id": 123,
  "title": "Villa avec jardin",
  ...
}
```

```http
PUT /api/listings/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "price": 800000,
  "status": "reserve"
}

Response: 200 OK
{
  "id": 123,
  "price": "800000.00",
  "status": "reserve",
  ...
}
```

#### Bookings

```http
POST /api/bookings
Authorization: Bearer {token}
Content-Type: application/json

{
  "listing_id": 123,
  "requested_date": "2025-02-15T14:00:00Z",
  "message": "Je souhaite visiter ce bien"
}

Response: 201 Created
{
  "id": 456,
  "listing_id": 123,
  "client_id": 1,
  "requested_date": "2025-02-15T14:00:00.000000Z",
  "status": "en_attente",
  "message": "Je souhaite visiter ce bien",
  "listing": { ... },
  "client": { ... }
}
```

```http
GET /api/my-bookings
Authorization: Bearer {token}

Response: 200 OK
[
  {
    "id": 456,
    "listing": { ... },
    "status": "en_attente",
    "requested_date": "2025-02-15T14:00:00.000000Z"
  }
]
```

---

## 🔒 SÉCURITÉ

### Authentification

1. **Sanctum Tokens**
   - Tokens avec expiration (7 jours)
   - Refresh tokens (implémenté - 30 jours)
   - Rotation automatique des refresh tokens
   - Blacklist pour logout
   - Table `refresh_tokens` pour gestion sécurisée

2. **Password Security**
   - Hashage bcrypt (cost: 12)
   - Validation: min 8 caractères
   - Pas de mots de passe en clair

3. **API Security**
   - HTTPS obligatoire
   - CORS configuré
   - Rate limiting
   - Validation stricte

### Autorisation

1. **RBAC (Role-Based Access Control)**
   - Roles: admin, semsar, proprietaire, client
   - Permissions via Spatie Permission
   - Policies pour chaque ressource

2. **Resource Ownership**
   - Vérification de propriété
   - Un utilisateur ne peut modifier que ses ressources

### Protection

1. **Input Validation**
   - Validation Laravel
   - Sanitization
   - Type checking

2. **SQL Injection**
   - Eloquent ORM (protection automatique)
   - Prepared statements

3. **XSS Protection**
   - Échappement automatique
   - Content Security Policy

4. **CSRF Protection**
   - Tokens CSRF (web)
   - Pas nécessaire pour API stateless

---

## ⚡ PERFORMANCE ET SCALABILITÉ

### Caching

1. **Redis Cache** (recommandé pour production)
   - Cache des listings populaires (TTL 10 min)
   - Cache des listings vedettes (TTL 10 min)
   - Cache des listings récentes (TTL 5 min)
   - Cache des utilisateurs
   - Session storage
   - Invalidation automatique lors création/mise à jour

2. **Application Cache**
   - Cache des requêtes fréquentes
   - Cache des permissions
   - Cache des statistiques (TTL 1h)

### Database

1. **Indexes**
   - Index sur email, phone
   - Index sur city, type, category
   - Index sur user_id, listing_id

2. **Query Optimization**
   - Eager loading (with())
   - Pagination
   - Select only needed fields

3. **Connection Pooling**
   - Pool de connexions MySQL
   - Redis connection pooling

### API Performance

1. **Response Compression**
   - Gzip compression
   - JSON minification

2. **Pagination**
   - Pagination Laravel (20 items/page)
   - Cursor pagination (optionnel)

3. **Rate Limiting**
   - 60 req/min (public)
   - 120 req/min (authenticated)

### Scalabilité

1. **Horizontal Scaling**
   - Load balancer (Nginx)
   - Multiple Laravel instances
   - Database replication (read replicas)

2. **Queue System**
   - Jobs asynchrones
   - Redis queue
   - Workers multiples

---

## 🚀 PROCESS DE DÉPLOIEMENT

### Environnements

```
Development → Staging → Production
```

### Déploiement Backend (Laravel)

#### 1. Préparation

```bash
# Cloner le repository
git clone https://github.com/your-org/rifliving-backend.git
cd rifliving-backend

# Installer les dépendances
composer install --no-dev --optimize-autoloader

# Copier .env
cp .env.example .env

# Configurer .env
APP_ENV=production
APP_DEBUG=false
DB_CONNECTION=mysql
DB_HOST=your-db-host
DB_DATABASE=rifliving
DB_USERNAME=your-user
DB_PASSWORD=your-password
REDIS_HOST=your-redis-host
```

#### 2. Build

```bash
# Générer la clé
php artisan key:generate

# Optimiser
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Migrations
php artisan migrate --force

# Seed (si nécessaire)
php artisan db:seed --class=ProductionSeeder
```

#### 3. Déploiement

**Option A: Docker**

```dockerfile
# Dockerfile
FROM php:8.2-fpm

WORKDIR /var/www/html

COPY . .
RUN composer install --no-dev --optimize-autoloader
RUN php artisan config:cache
RUN php artisan route:cache

EXPOSE 9000
CMD ["php-fpm"]
```

```yaml
# docker-compose.yml
version: '3.8'
services:
  app:
    build: .
    volumes:
      - .:/var/www/html
    environment:
      - DB_HOST=db
      - REDIS_HOST=redis
  
  nginx:
    image: nginx:alpine
    ports:
      - "80:80"
      - "443:443"
    volumes:
      - ./nginx.conf:/etc/nginx/nginx.conf
  
  db:
    image: mysql:8.0
    environment:
      MYSQL_DATABASE: rifliving
      MYSQL_ROOT_PASSWORD: root
  
  redis:
    image: redis:alpine
```

**Option B: Serveur Traditionnel**

```bash
# Nginx configuration
server {
    listen 80;
    server_name api.rifliving.com;
    
    root /var/www/rifliving-backend/public;
    index index.php;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

#### 4. Queue Workers

```bash
# Supervisor configuration
[program:rifliving-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/rifliving-backend/artisan queue:work redis --sleep=3 --tries=3
autostart=true
autorestart=true
numprocs=4
```

### Déploiement Frontend (Next.js)

#### 1. Build

```bash
cd frontend
npm install
npm run build
```

#### 2. Déploiement Vercel

```bash
# Installer Vercel CLI
npm i -g vercel

# Déployer
vercel --prod
```

#### 3. Variables d'environnement

```env
NEXT_PUBLIC_API_URL=https://api.rifliving.com
NEXT_PUBLIC_APP_URL=https://rifliving.com
```

### Déploiement Mobile

#### 1. Build Android

```bash
cd mobile
flutter build apk --release
# ou
flutter build appbundle --release
```

#### 2. Build iOS

```bash
flutter build ios --release
```

#### 3. Configuration API

```dart
// lib/core/api/api_service.dart
static const String baseUrl = 'https://api.rifliving.com/api';
```

### CI/CD Pipeline (GitHub Actions)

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
        run: |
          ssh user@server "cd /var/www/rifliving-backend && git pull && composer install && php artisan migrate --force"
  
  deploy-frontend:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v3
      - name: Deploy to Vercel
        run: vercel --prod
```

---

## 📦 DTOs (DATA TRANSFER OBJECTS)

### Vue d'ensemble

Les DTOs (Data Transfer Objects) sont utilisés pour améliorer la type safety, centraliser la validation et rendre le code plus maintenable.

### DTOs Disponibles

#### ListingData
**Fichier:** `backend/app/DTOs/ListingData.php`

**Propriétés:**
- `title`, `description`, `price`, `type`, `category`
- `user_id`, `surface`, `rooms`, `bathrooms`
- `city`, `district`, `address`, `latitude`, `longitude`
- `status`, `is_featured`, `photos`

**Usage:**
```php
$dto = ListingData::fromArray($data);
$listing = $repository->create($dto->toArray());
```

#### BookingData
**Fichier:** `backend/app/DTOs/BookingData.php`

**Propriétés:**
- `listing_id`, `client_id`, `requested_date`
- `message`, `status`

**Usage:**
```php
$dto = BookingData::fromArray($data);
$booking = $service->createBooking($dto->toArray());
```

#### UserData
**Fichier:** `backend/app/DTOs/UserData.php`

**Propriétés:**
- `name`, `email`, `password`, `role`
- `phone`, `cin_number`, `cin_file_path`, `is_verified`

**Note:** `toArray()` exclut le password pour sécurité.

### Bénéfices

1. **Type Safety:** Types stricts pour toutes les propriétés
2. **Validation Centralisée:** Validation dans `fromArray()`
3. **Maintenabilité:** Code plus clair et organisé
4. **Réutilisabilité:** DTOs réutilisables entre services

---

## 💬 CHAT SERVICE

### Vue d'ensemble

Le `ChatService` gère toutes les fonctionnalités de messagerie entre utilisateurs.

### Fonctionnalités

1. **Conversations**
   - Récupération des conversations d'un utilisateur
   - Optimisation avec requête unique (évite N+1)

2. **Messages**
   - Envoi de messages
   - Récupération des messages d'une conversation
   - Marquage des messages comme lus

3. **Notifications**
   - Compteur de messages non lus
   - Broadcast en temps réel (via Laravel Broadcasting)

### Repository

**MessageRepository** (`backend/app/Repositories/MessageRepository.php`)

**Méthodes:**
- `getConversations(User $user)` - Liste des conversations
- `getMessages(User $sender, int $receiverId)` - Messages d'une conversation
- `create(array $data)` - Créer un message
- `markAsRead(User $user, int $messageId)` - Marquer comme lu
- `getUnreadCount(User $user)` - Nombre de messages non lus

### Routes API

```http
GET /api/chat/conversations
Authorization: Bearer {token}

Response: 200 OK
[
  {
    "id": 2,
    "name": "Jane Smith",
    "last_message": "Bonjour, je suis intéressé...",
    "unread_count": 3,
    "updated_at": "2025-01-26T10:00:00Z"
  }
]
```

```http
GET /api/chat/messages/{receiverId}
Authorization: Bearer {token}

Response: 200 OK
[
  {
    "id": 1,
    "message": "Bonjour",
    "sender_id": 1,
    "receiver_id": 2,
    "is_read": false,
    "created_at": "2025-01-26T10:00:00Z"
  }
]
```

```http
POST /api/chat/messages/{receiverId}
Authorization: Bearer {token}
Content-Type: application/json

{
  "message": "Je souhaite visiter ce bien",
  "listing_id": 123
}

Response: 201 Created
{
  "id": 456,
  "message": "Je souhaite visiter ce bien",
  "sender_id": 1,
  "receiver_id": 2,
  "listing_id": 123,
  "created_at": "2025-01-26T10:00:00Z"
}
```

---

## 📋 BONNES PRATIQUES

### Code Quality

1. **TypeScript/Type Hints**
   - Types stricts
   - Pas de `any`

2. **Code Style**
   - PSR-12 (PHP)
   - ESLint (JavaScript/TypeScript)
   - Dart linter (Flutter)

3. **Documentation**
   - PHPDoc
   - JSDoc
   - README files

### Testing

1. **Unit Tests**
   - Tests des services
   - Tests des repositories

2. **Integration Tests**
   - Tests des API endpoints
   - Tests des flux complets

3. **E2E Tests**
   - Tests frontend (Playwright)
   - Tests mobile (Flutter Driver)

### Monitoring

1. **Error Tracking**
   - Sentry
   - Laravel Log

2. **Performance Monitoring**
   - New Relic
   - Laravel Telescope

3. **Analytics**
   - Google Analytics (Frontend)
   - Custom API analytics

### Security Checklist

- [ ] HTTPS activé
- [ ] CORS configuré
- [ ] Rate limiting activé
- [ ] Validation stricte
- [ ] Tokens sécurisés
- [ ] Passwords hashés
- [ ] SQL injection protégé
- [ ] XSS protégé
- [ ] Secrets dans .env
- [ ] Logs sécurisés

---

## 📊 MÉTRIQUES ET MONITORING

### KPIs à Surveiller

1. **Performance**
   - Temps de réponse API (< 200ms)
   - Temps de chargement page (< 2s)
   - Throughput (req/s)

2. **Disponibilité**
   - Uptime (99.9%)
   - Error rate (< 0.1%)

3. **Sécurité**
   - Tentatives d'authentification échouées
   - Rate limit hits
   - Erreurs 4xx/5xx

---

**Fin du Document d'Architecture**
