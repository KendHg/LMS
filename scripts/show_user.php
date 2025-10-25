<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\tbl_user;

$u = tbl_user::where('username', 'admin')->first();
if ($u) {
    $pw = $u->password;
    echo json_encode([
        'user' => $u->username,
        'password' => $pw,
        'len' => strlen($pw)
    ]);
} else {
    echo "NO_USER";
}
