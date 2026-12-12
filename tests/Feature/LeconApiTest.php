<?php

use App\Models\Lecon;
use App\Models\Matiere;
use App\Models\Niveau;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

/**
 * @return array<string, mixed>
 */
function validLeconPayload(array $overrides = []): array
{
    return array_merge([
        'matiere_id' => Matiere::factory()->create()->id,
        'titre' => 'Révisions du brevet',
        'description' => 'Exercices corrigés sur les fractions.',
        'prix_heure' => 25,
        'duree_minutes' => 60,
        'places' => 4,
        'date_debut' => '2026-12-20 14:00:00',
        'en_ligne' => true,
    ], $overrides);
}

it('lists the lessons with their relations and pagination', function () {
    Lecon::factory()->count(3)->create();

    $this->getJson('/api/lecons')
        ->assertOk()
        ->assertJsonCount(3, 'data')
        ->assertJsonStructure([
            'data' => [
                '*' => ['id', 'titre', 'prix_heure', 'duree_minutes', 'places', 'date_debut', 'en_ligne', 'professeur', 'matiere' => ['id', 'nom', 'slug'], 'niveaux'],
            ],
            'links',
            'meta' => ['current_page', 'per_page', 'total'],
        ]);
});

it('filters the lessons by subject slug', function () {
    $mathematiques = Matiere::factory()->create(['nom' => 'Mathématiques', 'slug' => 'mathematiques']);
    $anglais = Matiere::factory()->create(['nom' => 'Anglais', 'slug' => 'anglais']);
    Lecon::factory()->count(2)->for($mathematiques)->create();
    Lecon::factory()->for($anglais)->create();

    $this->getJson('/api/lecons?matiere=anglais')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.matiere.slug', 'anglais');
});

it('rejects an unknown subject slug in the filter', function () {
    $this->getJson('/api/lecons?matiere=inconnue')
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['matiere' => 'Aucune matière ne correspond à ce slug.']);
});

it('returns a JSON 404 for an unknown lesson', function () {
    $this->getJson('/api/lecons/999')->assertNotFound();
});

it('lists the subjects with their lesson count', function () {
    $matiere = Matiere::factory()->create();
    Lecon::factory()->count(2)->for($matiere)->create();

    $this->getJson('/api/matieres')
        ->assertOk()
        ->assertJsonPath('data.0.lecons_count', 2);

    $this->getJson('/api/matieres/999')->assertNotFound();
});

it('refuses to create a lesson without a token', function () {
    $this->postJson('/api/lecons', validLeconPayload())->assertUnauthorized();

    expect(Lecon::count())->toBe(0);
});

it('rejects an invalid lesson with French messages', function () {
    Sanctum::actingAs(User::factory()->create());

    $this->postJson('/api/lecons', validLeconPayload(['prix_heure' => -5, 'places' => 0, 'titre' => '']))
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'prix_heure' => 'Le prix par heure ne peut pas être négatif.',
            'places' => 'Une leçon doit proposer au moins 1 place.',
            'titre' => 'Le titre est obligatoire.',
        ]);
});

it('creates a lesson for the teacher of the token and syncs its levels', function () {
    $professeur = User::factory()->create();
    $niveaux = Niveau::factory()->count(2)->create();
    Sanctum::actingAs($professeur);

    $response = $this->postJson('/api/lecons', validLeconPayload(['niveaux' => $niveaux->pluck('id')->all()]))
        ->assertCreated()
        ->assertJsonPath('data.professeur', $professeur->name)
        ->assertJsonCount(2, 'data.niveaux');

    $leconId = $response->json('data.id');

    $this->assertDatabaseHas('lecons', ['id' => $leconId, 'user_id' => $professeur->id, 'titre' => 'Révisions du brevet']);
    $this->assertDatabaseHas('lecon_niveau', ['lecon_id' => $leconId, 'niveau_id' => $niveaux->first()->id]);
});

it('forbids updating the lesson of another teacher before any validation', function () {
    $lecon = Lecon::factory()->create(['prix_heure' => 20]);
    Sanctum::actingAs(User::factory()->create());

    $this->putJson("/api/lecons/{$lecon->id}", ['prix_heure' => -1])->assertForbidden();

    expect($lecon->fresh()->prix_heure)->toEqual('20.00');
});

it('lets the owner update their lesson', function () {
    $lecon = Lecon::factory()->create(['prix_heure' => 20]);
    Sanctum::actingAs($lecon->user);

    $this->putJson("/api/lecons/{$lecon->id}", ['prix_heure' => 30])
        ->assertOk()
        ->assertJsonPath('data.prix_heure', 30);
});

it('forbids deleting the lesson of another teacher', function () {
    $lecon = Lecon::factory()->create();
    Sanctum::actingAs(User::factory()->create());

    $this->deleteJson("/api/lecons/{$lecon->id}")->assertForbidden();

    $this->assertModelExists($lecon);
});

it('lets the owner delete their lesson', function () {
    $lecon = Lecon::factory()->create();
    Sanctum::actingAs($lecon->user);

    $this->deleteJson("/api/lecons/{$lecon->id}")->assertNoContent();

    $this->assertModelMissing($lecon);
});
