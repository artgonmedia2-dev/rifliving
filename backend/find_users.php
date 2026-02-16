<?php

use App\Models\User;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';

$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$users = User::whereIn('role', ['semsar', 'proprietaire'])->get(['name', 'email', 'role']);

$output = "";
foreach ($users as $user) {
    $output .= "Name: {$user->name} | Email: {$user->email} | Role: {$user->role}\n";
}

file_put_contents('users_found.txt', $output);
echo "Done. Found " . count($users) . " users.\n";
