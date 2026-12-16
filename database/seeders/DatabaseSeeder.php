<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = config('services.seed_admin');

        if (!empty($admin['email']) && !empty($admin['password'])) {
            User::firstOrCreate(
                ['email' => $admin['email']],
                [
                    'name' => $admin['name'] ?: 'Admin Toko',
                    'password' => $admin['password'],
                    'email_verified_at' => now(),
                ]
            );
        }

        $this->call(ProductSeeder::class);
    }
}
