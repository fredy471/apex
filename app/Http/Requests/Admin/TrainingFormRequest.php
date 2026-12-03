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
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::enum(TrainingStatus::class)],
            'objectives' => ['required', 'array', 'min:1'],
            'objectives.*.id' => ['nullable', 'integer', 'distinct', 'exists:objectives,id'],
            'objectives.*.title' => ['required', 'string', 'max:255'],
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
            'price.required' => 'Le prix de la formation est requis.',
            'price.numeric' => 'Le prix doit être un montant valide.',
            'price.min' => 'Le prix ne peut pas être négatif.',
            'status.required' => 'Le statut de la formation est requis.',
            'status.enum' => 'Le statut sélectionné est invalide.',
            'objectives.*.title.required' => 'Chaque objectif est requis.',
            'objectives.*.title.max' => 'Chaque objectif ne doit pas dépasser 255 caractères.',
            'objectives.min' => 'Au moins un objectif est requis.',
            'objectives.*.required' => 'Chaque objectif est requis.',
        ];
    }
}
