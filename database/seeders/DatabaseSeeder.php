<?php

namespace Database\Seeders;

use App\Laravel\Models\Admin;
use App\Laravel\Models\Article;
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

            $user = User::create([
                'first_name' => fake()->firstName(),
                'last_name'  => fake()->lastName(),
                'email' => 'user' . $i . '@gmail.com',
                'password' => bcrypt('password'),
            ]);

            for ($j = 1; $j <= 10; $j++) {
                $createdAt = fake()->dateTimeBetween('-60 days', 'now');

                Article::create([
                    'user_id'    => $user->id,
                    'title'      => rtrim(fake()->sentence(rand(6, 12)), '.'),
                    'content'    => collect(fake()->paragraphs(rand(3, 5)))
                        ->map(fn($p) => '<p>' . $p . '</p>')
                        ->implode("\n"),
                    'view'       => fake()->numberBetween(100, 1000),
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);
            }
        }
    }
}
