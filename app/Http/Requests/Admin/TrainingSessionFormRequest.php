<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Enums\TrainingSessionsStatus;
use Illuminate\Validation\Rule;

class TrainingSessionFormRequest extends FormRequest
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
            'training_id' => ['required', 'exists:trainings,id'],
            'trainer_id' => ['nullable', 'exists:trainers,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'max_participants' => ['nullable', 'integer', 'min:1'],
            'status' => ['required', Rule::enum(TrainingSessionsStatus::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'training_id.required' => 'La formation est requise.',
            'training_id.exists' => 'La formation sélectionnée n’existe pas.',

            'trainer_id.exists' => 'Le formateur sélectionné n’existe pas.',

            'start_date.required' => 'La date de début est requise.',
            'start_date.date' => 'La date de début doit être une date valide.',

            'end_date.required' => 'La date de fin est requise.',
            'end_date.date' => 'La date de fin doit être une date valide.',
            'end_date.after' => 'La date de fin doit être postérieure à la date de début.',

            'max_participants.integer' => 'Le nombre de participants doit être un nombre entier.',
            'max_participants.min' => 'Le nombre de participants doit être supérieur à 0.',

            'status.required' => 'Le statut de la session est requis.',
            'status.enum' => 'Le statut sélectionné est invalide.',
        ];
    }
}
