<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateLeconRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('lecon'));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'matiere_id' => ['sometimes', 'required', 'integer', 'exists:matieres,id'],
            'titre' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'required', 'string'],
            'prix_heure' => ['sometimes', 'required', 'numeric', 'min:0'],
            'duree_minutes' => ['sometimes', 'required', 'integer', 'min:15', 'max:480'],
            'places' => ['sometimes', 'required', 'integer', 'min:1', 'max:30'],
            'date_debut' => ['sometimes', 'required', 'date'],
            'en_ligne' => ['sometimes', 'boolean'],
            'niveaux' => ['sometimes', 'array'],
            'niveaux.*' => ['integer', 'distinct', 'exists:niveaux,id'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'matiere_id.required' => 'La matière est obligatoire.',
            'matiere_id.exists' => 'La matière choisie n\'existe pas.',
            'titre.required' => 'Le titre est obligatoire.',
            'titre.max' => 'Le titre ne peut pas dépasser 255 caractères.',
            'description.required' => 'La description est obligatoire.',
            'prix_heure.required' => 'Le prix par heure est obligatoire.',
            'prix_heure.numeric' => 'Le prix par heure doit être un nombre.',
            'prix_heure.min' => 'Le prix par heure ne peut pas être négatif.',
            'duree_minutes.required' => 'La durée est obligatoire.',
            'duree_minutes.integer' => 'La durée doit être un nombre entier de minutes.',
            'duree_minutes.min' => 'La durée doit être d\'au moins 15 minutes.',
            'duree_minutes.max' => 'La durée ne peut pas dépasser 480 minutes.',
            'places.required' => 'Le nombre de places est obligatoire.',
            'places.integer' => 'Le nombre de places doit être un entier.',
            'places.min' => 'Une leçon doit proposer au moins 1 place.',
            'places.max' => 'Une leçon ne peut pas proposer plus de 30 places.',
            'date_debut.required' => 'La date de début est obligatoire.',
            'date_debut.date' => 'La date de début n\'est pas une date valide.',
            'en_ligne.boolean' => 'Le champ en ligne doit valoir vrai ou faux.',
            'niveaux.array' => 'Les niveaux doivent être envoyés sous forme de liste d\'identifiants.',
            'niveaux.*.exists' => 'Un des niveaux choisis n\'existe pas.',
            'niveaux.*.distinct' => 'Un niveau est envoyé deux fois.',
        ];
    }
}
