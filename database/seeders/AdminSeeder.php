<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Create the default admin account.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@bookexchange.com'],
            [
                'name' => 'Admin',
                'password' => 'Admin@123',
                'role' => 'admin',
            ]
        );
    }
}