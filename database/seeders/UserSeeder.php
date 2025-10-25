<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\tbl_user;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create or update a development admin user
        tbl_user::updateOrCreate(
            ['username' => 'admin'],
            [
                'password' => Hash::make(env('DEV_ADMIN_PASSWORD', 'ChangeMe123!')),
                'nama' => 'Administrator',
                'role' => 'Admin',
                'api_token' => null,
                'updated_at' => now(),
            ]
        );
    }
}
