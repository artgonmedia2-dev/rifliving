# Correction de l'erreur npm/Vite

## Problème

L'erreur `URI malformed` et `file: C:/Users/LENOVO/index.html` se produit parce que :
- Un `package.json` existe dans `C:\Users\LENOVO` (dossier utilisateur)
- Quand vous exécutez `npm run build` à la racine, npm trouve ce fichier au lieu de celui du projet

## Solution

**Exécutez toujours les commandes npm dans le dossier `backend`**, pas à la racine :

```powershell
# ✅ CORRECT - Dans le dossier backend
cd backend
npm run build

# ❌ INCORRECT - À la racine du projet
npm run build
```

## Commandes Correctes

### Pour le Backend Laravel

```powershell
# Aller dans le dossier backend
cd backend

# Installer les dépendances
npm install

# Build pour production
npm run build

# Développement
npm run dev
```

### Pour le Backend Node.js (si nécessaire)

```powershell
cd backend-node
npm install
npm run dev
```

## Note

Le `package.json` à la racine du projet n'est **pas nécessaire** pour ce projet. Les commandes npm doivent être exécutées dans :
- `backend/` pour Laravel + Vite
- `backend-node/` pour le backend Node.js
- `frontend/` (si vous créez un frontend Next.js)
