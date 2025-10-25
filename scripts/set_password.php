<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\tbl_user;

$username = 'admin';
$newPassword = 'Procat@2025';

$u = tbl_user::where('username', $username)->first();
if ($u) {
    $u->password = $newPassword; // plain-text (existing schema)
    $u->save();
    echo json_encode(['status' => 'ok', 'user' => $username, 'password' => $newPassword]);
} else {
    echo json_encode(['status' => 'no_user', 'user' => $username]);
}
