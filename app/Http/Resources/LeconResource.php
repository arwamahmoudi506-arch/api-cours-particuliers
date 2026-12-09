<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LeconResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'titre' => $this->titre,
            'description' => $this->description,
            'prix_heure' => (float) $this->prix_heure,
            'duree_minutes' => $this->duree_minutes,
            'places' => $this->places,
            'date_debut' => $this->date_debut?->toIso8601String(),
            'en_ligne' => $this->en_ligne,
            'professeur' => $this->whenLoaded('user', fn () => $this->user->name),
            'matiere' => new MatiereResource($this->whenLoaded('matiere')),
            'niveaux' => NiveauResource::collection($this->whenLoaded('niveaux')),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
