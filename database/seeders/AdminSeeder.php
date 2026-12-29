<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminSeeder extends Seeder
{
    /**
     * Create the admin account from the ADMIN_* values in .env.
     * Running it again updates the name and password of the same account.
     */
    public function run(): void
    {
        $admin = config('hotel.admin');

        if (! $admin['email'] || ! $admin['password']) {
            throw new RuntimeException('Set ADMIN_EMAIL and ADMIN_PASSWORD in .env before seeding.');
        }

        // The password is hashed automatically by the User model.
        User::updateOrCreate(
            ['email' => $admin['email']],
            ['name' => $admin['name'], 'password' => $admin['password']],
        );
    }
}
