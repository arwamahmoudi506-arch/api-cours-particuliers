<?php

namespace Database\Seeders;

use App\Models\Matiere;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MatiereSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['Mathématiques', 'Physique-chimie', 'Anglais', 'Programmation'] as $nom) {
            Matiere::create(['nom' => $nom, 'slug' => Str::slug($nom)]);
        }
    }
}
