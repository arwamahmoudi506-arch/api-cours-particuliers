<?php

namespace App\Models;

use Database\Factories\MatiereFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Matiere extends Model
{
    /** @use HasFactory<MatiereFactory> */
    use HasFactory;

    protected $fillable = [
        'nom',
        'slug',
    ];

    public function lecons(): HasMany
    {
        return $this->hasMany(Lecon::class);
    }
}
