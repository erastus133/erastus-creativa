<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@creativa.com'],
            [
                'name' => 'Admin Creativa',
                'password' => bcrypt('admin123'),
                'role' => User::ROLE_ADMIN,
            ]
        );

        if (! $admin->isAdmin()) {
            $admin->update(['role' => User::ROLE_ADMIN]);
        }
    }
}
