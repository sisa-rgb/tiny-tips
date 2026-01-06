<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\Category;
use Illuminate\Support\Str;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        if (!\App\Models\User::where('email', 'test@example.com')->exists()) {
    \App\Models\User::factory()->create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => bcrypt('password'),
        'role' => 'admin',
        'email_verified_at' => now(),
    ]);

}



        // User::factory(10)->create();

       // User::factory()->create([
            //'name' => 'Test User',
            //'email' => 'test@example.com',
            //'password' => bcrypt('password'),
        //]);

        // Seed categories
        $this->call(\Database\Seeders\CategoriesSeeder::class);

        $this->call(\Database\Seeders\PostSeeder::class);

    }
}

