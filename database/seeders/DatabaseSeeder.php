<?php

namespace Database\Seeders;

use App\Laravel\Models\Admin;
use App\Laravel\Models\Article;
use App\Laravel\Models\Page;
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
        Admin::create([
            'username' => 'ADMIN',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('password'),
        ]);

        $home = ['Lorem Ipsum', 'Top Stories', 'Statistics', 'Latest', 'Newsletter'];
        foreach ($home as $position => $title) {
            Page::create([
                'title' => $title,
                'page_type' => 'home',
                'position' => $position,
            ]);
        }

        $about = ['About Us', 'Our Mission', 'Our Vission'];
        foreach ($about as $position => $title) {
            $position++;
            Page::create([
                'title' => $title,
                'content' => 'Modi animi et harum modi qui omnis aut sit. Neque delectus quod placeat doloribus ipsa temporibus delectus sunt. Assumenda ex omnis fuga dolorem.',
                'page_type' => 'about',
                'position' => $position,
            ]);
        }

        for ($i = 1; $i <= 3; $i++) {
            Page::create([
                'title' => $i . ' Lorem ipsum dolor sit, amet consectetur adipisicing elit?',
                'content' => 'Modi animi et harum modi qui omnis aut sit. Neque delectus quod placeat doloribus ipsa temporibus delectus sunt. Assumenda ex omnis fuga dolorem.',
                'page_type' => 'faq',
                'position' => $i,
            ]);
        }

        $contact = [
            ['title' => 'Contact Us',     'content' => 'Have a tip, a correction or a question? Write to us and we\'ll get back to you.'],
            ['title' => 'Email Address',  'content' => 'lorem@ipsum.com'],
            ['title' => 'Address',        'content' => '123 Lorem Street Ipsum City'],
        ];
        foreach ($contact as $index => $item) {
            Page::create([
                'title'     => $item['title'],
                'content'   => $item['content'],
                'page_type' => 'contact',
                'position'  => $index + 1,
            ]);
        }

        for ($i = 1; $i <= 15; $i++) {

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
                    // 'featured_until' => rand(0, 1) ? now()->addDays(rand(1, 60)) : null,
                    // 'is_featured' => rand(0, 1),
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);
            }
        }
    }
}
