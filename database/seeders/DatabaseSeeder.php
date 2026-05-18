<?php

namespace Database\Seeders;

use App\Models\Category;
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
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        Category::factory()->createMany([
            ['name' => 'Work', 'description' => 'Work-related items', 'user_id' => 1],
            ['name' => 'Personal', 'description' => 'Personal items', 'user_id' => 1],
            ['name' => 'Shopping', 'description' => 'Shopping list items', 'user_id' => 1],
            ['name' => 'Projects', 'description' => 'Project-related items', 'user_id' => 1],
        ]);
    }
}
