<?php

namespace App\Models;

use Database\Factories\LeconFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Lecon extends Model
{
    /** @use HasFactory<LeconFactory> */
    use HasFactory;

    protected $fillable = [
        'matiere_id',
        'titre',
        'description',
        'prix_heure',
        'duree_minutes',
        'places',
        'date_debut',
        'en_ligne',
    ];

    protected function casts(): array
    {
        return [
            'prix_heure' => 'decimal:2',
            'duree_minutes' => 'integer',
            'places' => 'integer',
            'date_debut' => 'datetime',
            'en_ligne' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function matiere(): BelongsTo
    {
        return $this->belongsTo(Matiere::class);
    }

    public function niveaux(): BelongsToMany
    {
        return $this->belongsToMany(Niveau::class)->withTimestamps();
    }
}
