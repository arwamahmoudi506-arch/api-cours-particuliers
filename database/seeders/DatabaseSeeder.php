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
        User::factory()->create([
            'name' => 'Leila Ben Salah',
            'email' => 'leila@example.com',
        ]);

        User::factory()->create([
            'name' => 'Karim Trabelsi',
            'email' => 'karim@example.com',
        ]);

        $this->call([
            MatiereSeeder::class,
            NiveauSeeder::class,
            LeconSeeder::class,
        ]);
    }
}
