# Créer le Frontend Next.js

Le frontend est **optionnel**. Vous pouvez utiliser uniquement le backend et l'application mobile.

## Option 1 : Créer le Frontend (Recommandé)

### Étape 1 : Créer le projet Next.js

Ouvrez un terminal PowerShell dans le dossier du projet et exécutez :

```powershell
# Créer le projet Next.js
npx create-next-app@latest frontend

# Répondre aux questions :
# - TypeScript? Yes
# - ESLint? Yes  
# - Tailwind CSS? Yes
# - App Router? Yes
# - Import alias? @/*
```

### Étape 2 : Installer les dépendances supplémentaires

```powershell
cd frontend
npm install axios zustand react-hook-form zod
```

### Étape 3 : Configurer l'environnement

Créez le fichier `frontend/.env.local` :

```env
NEXT_PUBLIC_API_URL=http://localhost:8000/api
NEXT_PUBLIC_APP_URL=http://localhost:3000
```

### Étape 4 : Démarrer le frontend

```powershell
npm run dev
```

Le frontend sera accessible sur **http://localhost:3000**

---

## Option 2 : Utiliser uniquement Backend + Mobile

Si vous ne voulez pas de frontend web, vous pouvez utiliser uniquement :

1. **Backend Laravel** (API) - http://localhost:8000
2. **Application Mobile Flutter**

C'est suffisant pour tester et développer l'application mobile.

---

## Option 3 : Utiliser les exemples de code

Des exemples de code frontend sont disponibles dans `EXEMPLES_CODE/frontend/` :

- `api-client.ts` - Client API avec Axios
- `auth-store.ts` - Store d'authentification Zustand

Vous pouvez les utiliser comme référence pour créer votre propre frontend.
