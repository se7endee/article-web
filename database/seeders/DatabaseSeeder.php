<?php

namespace Database\Seeders;

use App\Laravel\Models\Admin;
use App\Laravel\Models\User;
use Illuminate\Database\Seeder;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        for ($i = 1; $i <= 15; $i++) {
            Admin::create([
                'username' => 'ADMIN' . $i,
                'email' => 'admin' . $i . '@gmail.com',
                'password' => bcrypt('password'),
            ]);

            User::create([
                'first_name' => 'USER',
                'last_name' => $i,
                'email' => 'user' . $i . '@gmail.com',
                'password' => bcrypt('password'),
            ]);
        }
    }
}
