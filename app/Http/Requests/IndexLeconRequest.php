<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class IndexLeconRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'matiere' => ['nullable', 'string', 'exists:matieres,slug'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'matiere.exists' => 'Aucune matière ne correspond à ce slug.',
            'per_page.integer' => 'Le nombre de leçons par page doit être un entier.',
            'per_page.min' => 'Le nombre de leçons par page doit être au moins 1.',
            'per_page.max' => 'Le nombre de leçons par page ne peut pas dépasser 50.',
        ];
    }
}
