<?php

namespace App\Models;

use Database\Factories\NiveauFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Niveau extends Model
{
    /** @use HasFactory<NiveauFactory> */
    use HasFactory;

    protected $fillable = [
        'nom',
        'slug',
    ];

    public function lecons(): BelongsToMany
    {
        return $this->belongsToMany(Lecon::class)->withTimestamps();
    }
}
