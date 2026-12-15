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
        $email = 'test@example.com';

        User::firstOrCreate(
            ['email' => $email],
            fn () => User::factory()->raw(['name' => 'Test User', 'email' => $email]),
        );

        $this->call([
            CategorySeeder::class,
            TagSeeder::class,
            PostSeeder::class,
            ProductSeeder::class,
        ]);
    }
}
