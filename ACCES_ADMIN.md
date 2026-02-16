# 🔐 Accès Administrateur - Rifliving

## 📋 Identifiants Admin par Défaut

### Backend Laravel (Filament Admin Panel)

**URL d'accès :** `http://127.0.0.1:8000/admin/login`

**Identifiants :**
- **Email :** `admin@rifliving.com`
- **Mot de passe :** `password`

---

## 🔧 Création du Compte Admin

Le compte admin est créé automatiquement lors de l'exécution du seeder :

```bash
cd backend
php artisan db:seed
```

Ou spécifiquement :

```bash
php artisan db:seed --class=RolesAndPermissionsSeeder
```

### Code du Seeder

Le seeder `RolesAndPermissionsSeeder` crée :
- Les rôles : `admin`, `semsar`, `proprietaire`, `client`
- Un utilisateur admin par défaut avec :
  - Nom : `Admin User`
  - Email : `admin@rifliving.com`
  - Mot de passe : `password` (hashé)
  - Rôle : `admin`
  - Statut : `is_verified = true`

---

## 🔒 Sécurité

⚠️ **IMPORTANT :** Ces identifiants sont pour le développement uniquement !

**Pour la production :**
1. Changez le mot de passe immédiatement après la première connexion
2. Utilisez un mot de passe fort et unique
3. Activez l'authentification à deux facteurs si disponible
4. Ne partagez jamais ces identifiants

---

## 📝 Créer un Nouveau Compte Admin

### Via Tinker (Laravel)

```bash
cd backend
php artisan tinker
```

Puis dans Tinker :

```php
$admin = \App\Models\User::create([
    'name' => 'Nouveau Admin',
    'email' => 'nouveau@rifliving.com',
    'password' => \Illuminate\Support\Facades\Hash::make('votre_mot_de_passe'),
    'role' => 'admin',
    'is_verified' => true,
]);
$admin->assignRole('admin');
```

### Via Seeder Personnalisé

Créer un nouveau seeder :

```bash
php artisan make:seeder CreateAdminSeeder
```

Puis modifier le fichier créé et exécuter :

```bash
php artisan db:seed --class=CreateAdminSeeder
```

---

## 🌐 Backend Node.js (AdminJS)

**URL d'accès :** `http://127.0.0.1:8000/admin` (si configuré)

**Identifiants :**
- **Email :** `admin@rifliving.com`
- **Mot de passe :** `password`

Le seeder Node.js crée également un utilisateur admin avec les mêmes identifiants.

---

## 🔍 Vérifier l'Existence du Compte Admin

### Via Tinker

```bash
cd backend
php artisan tinker
```

```php
$admin = \App\Models\User::where('email', 'admin@rifliving.com')->first();
if ($admin) {
    echo "Admin trouvé : " . $admin->name . "\n";
    echo "Rôle : " . $admin->role . "\n";
    echo "Vérifié : " . ($admin->is_verified ? 'Oui' : 'Non') . "\n";
} else {
    echo "Aucun admin trouvé. Exécutez : php artisan db:seed\n";
}
```

### Via Base de Données

```sql
SELECT id, name, email, role, is_verified, created_at 
FROM users 
WHERE role = 'admin' OR email = 'admin@rifliving.com';
```

---

## 🚨 Réinitialiser le Mot de Passe Admin

### Méthode 1 : Via Tinker

```bash
cd backend
php artisan tinker
```

```php
$admin = \App\Models\User::where('email', 'admin@rifliving.com')->first();
$admin->password = \Illuminate\Support\Facades\Hash::make('nouveau_mot_de_passe');
$admin->save();
echo "Mot de passe mis à jour !\n";
```

### Méthode 2 : Via Seeder

Modifier `RolesAndPermissionsSeeder.php` et réexécuter :

```bash
php artisan db:seed --class=RolesAndPermissionsSeeder
```

---

## 📱 Accès Mobile

Pour l'application mobile Flutter, utilisez les mêmes identifiants via l'API :

- **Endpoint :** `POST /api/auth/login`
- **Email :** `admin@rifliving.com`
- **Password :** `password`

---

## ✅ Checklist de Sécurité

- [ ] Changer le mot de passe par défaut après la première connexion
- [ ] Vérifier que le compte admin est bien créé
- [ ] S'assurer que `is_verified = true` pour l'admin
- [ ] Vérifier que le rôle `admin` est bien assigné
- [ ] En production, désactiver ou modifier le seeder par défaut

---

**Date de création :** {{ date('Y-m-d') }}
**Version :** 1.0.0
