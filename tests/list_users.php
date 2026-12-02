<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$users = App\Models\User::all(['id', 'username', 'email', 'role']);
foreach ($users as $u) {
    echo "ID: {$u->id}, username: {$u->username}, email: {$u->email}, role: {$u->role}\n";
}
