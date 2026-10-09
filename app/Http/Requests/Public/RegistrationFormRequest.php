<?php

namespace App\Http\Requests\Public;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class RegistrationFormRequest extends FormRequest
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
            'training_session_id' => ['required', 'exists:training_sessions,id'],
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'],
            'date_of_birth' => ['required', 'date', 'date_format:Y-m-d', 'before:today'],
        ];
    }

    #[Override]
    public function prepareForValidation()
    {
        $this->merge([
            'email' => strtolower(trim($this->email)),
            'first_name' => trim($this->first_name),
            'last_name' => trim($this->last_name),
            'phone' => trim($this->phone),
            'address' => trim($this->address),
        ]);
    }

    #[Override]
    public function messages(): array
    {
        return [
            'training_session_id.required' => 'Veuillez sélectionner une session de formation.',
            'training_session_id.exists' => 'La session de formation sélectionnée est invalide.',
            'first_name.required' => 'Votre prénom est requis.',
            'last_name.required' => 'Votre nom est requis.',
            'email.required' => 'Votre adresse email est requise.',
            'email.email' => 'Veuillez entrer une adresse email valide.',
            'phone.required' => 'Votre numéro de téléphone est requis.',
            'date_of_birth.required' => 'Votre date de naissance est requise.',
            'date_of_birth.before' => 'La date de naissance doit être antérieure à aujourd\'hui.',
        ];
    }
}
