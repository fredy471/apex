<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Enums\TrainingStatus;
use Illuminate\Validation\Rule;

use Override;

class TrainingFormRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->hasRole('admin');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'duration' => ['required', 'integer', 'min:1'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::enum(TrainingStatus::class)],
        ];
    }

    #[Override]
    public function messages(): array
    {
        return [
            'title.required' => 'Le titre de la formation est requis.',
            'title.max' => 'Le titre ne doit pas dépasser 255 caractères.',
            'description.string' => 'La description doit être un texte valide.',
            'image.image' => 'Le fichier doit être une image.',
            'image.mimes' => 'Formats acceptés : JPG, PNG ou WebP.',
            'image.max' => 'L\'image ne doit pas dépasser 2 Mo.',
            'duration.required' => 'La durée de la formation est requise.',
            'duration.integer' => 'La durée doit être un nombre entier.',
            'duration.min' => 'La durée doit être supérieure à 0.',
            'price.required' => 'Le prix de la formation est requis.',
            'price.numeric' => 'Le prix doit être un montant valide.',
            'price.min' => 'Le prix ne peut pas être négatif.',
            'status.required' => 'Le statut de la formation est requis.',
            'status.enum' => 'Le statut sélectionné est invalide.',
        ];
    }
}
