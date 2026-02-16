<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create roles (use firstOrCreate to avoid duplicates)
        \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'admin']);
        \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'semsar']);
        \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'proprietaire']);
        \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'client']);

        // Create a default admin (only if doesn't exist)
        $adminPassword = env('ADMIN_PASSWORD', app()->environment('local') ? 'password' : null);
        if (!$adminPassword && !app()->environment('local')) {
            throw new \Exception('ADMIN_PASSWORD must be set in .env for non-local environments');
        }
        
        $admin = \App\Models\User::firstOrCreate(
            ['email' => 'admin@rifliving.com'],
            [
                'name' => 'Admin User',
                'password' => \Illuminate\Support\Facades\Hash::make($adminPassword),
                'role' => 'admin',
                'is_verified' => true,
            ]
        );
        
        // Ensure the admin has the admin role assigned
        if (!$admin->hasRole('admin')) {
            $admin->assignRole('admin');
        }
    }
}
