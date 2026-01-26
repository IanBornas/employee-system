<?php

// Quick script to set admin status
require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

$user = User::where('email', 'admin@example.com')->first();

if ($user) {
    $user->is_admin = 1;
    $user->save();
    echo "✅ Successfully set is_admin = 1 for {$user->email}\n";
    echo "User: {$user->name}\n";
    echo "is_admin: {$user->is_admin}\n";
} else {
    echo "❌ User not found with email: admin@example.com\n";
}
