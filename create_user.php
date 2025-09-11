<?php

require_once 'vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Créer un utilisateur admin
\App\Models\User::create([
    'name' => 'Admin Pharmacie',
    'email' => 'admin@pharmacy.com',
    'password' => bcrypt('password'),
]);

echo "Utilisateur admin créé avec succès !\n";
echo "Email: admin@pharmacy.com\n";
echo "Mot de passe: password\n";
