<?php

namespace Database\Seeders;

use App\Models\Lecon;
use App\Models\Matiere;
use App\Models\Niveau;
use App\Models\User;
use Illuminate\Database\Seeder;

class LeconSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $professeurs = User::all();
        $matieres = Matiere::all();
        $niveaux = Niveau::all();

        $titres = [
            'mathematiques' => ['Équations du second degré', 'Fractions et pourcentages', 'Préparation au bac : fonctions', 'Probabilités pas à pas', 'Géométrie dans l\'espace', 'Calcul intégral'],
            'physique-chimie' => ['Mécanique : les lois de Newton', 'Électricité : circuits simples', 'Réactions chimiques et équilibres', 'Optique et lentilles', 'Préparation au bac : ondes', 'Chimie organique'],
            'anglais' => ['Conversation pour débutants', 'Grammaire : les temps du passé', 'Préparer un entretien en anglais', 'Anglais des affaires', 'Compréhension orale', 'Rédaction d\'un e-mail professionnel'],
            'programmation' => ['Premiers pas en Python', 'Bases du HTML et du CSS', 'Algorithmique : les boucles', 'Introduction à PHP', 'Git pour les débutants', 'SQL : les requêtes de base'],
        ];

        foreach ($matieres as $matiere) {
            foreach ($titres[$matiere->slug] as $index => $titre) {
                $lecon = Lecon::factory()
                    ->when($index % 2 === 0, fn ($factory) => $factory->enLigne())
                    ->create([
                        'user_id' => $professeurs[$index % $professeurs->count()]->id,
                        'matiere_id' => $matiere->id,
                        'titre' => $titre,
                    ]);

                $lecon->niveaux()->attach($niveaux->random(fake()->numberBetween(1, 2))->pluck('id'));
            }
        }
    }
}
