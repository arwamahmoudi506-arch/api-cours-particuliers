<?php

namespace Database\Seeders;

use App\Models\Niveau;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class NiveauSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['Primaire', 'Collège', 'Lycée', 'Université', 'Adulte'] as $nom) {
            Niveau::create(['nom' => $nom, 'slug' => Str::slug($nom)]);
        }
    }
}
