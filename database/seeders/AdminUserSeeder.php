<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Creates (or updates) a default hotel admin account so the admin
     * login / booking-approval screens can be tested immediately after
     * seeding, without a separate admin-registration flow.
     *
     * Login with:
     *   email:    admin@subohotel.com
     *   password: Admin@12345
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@subohotel.com'],
            [
                'name' => 'Subo Hotel Admin',
                'phone' => '09171234567',
                'role' => 'admin',
                'password' => Hash::make('Admin@12345'),
            ]
        );
    }
}
