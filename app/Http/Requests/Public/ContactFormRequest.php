<?php

namespace App\Http\Requests\Public;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class ContactFormRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'number' => ['required', 'string', 'max:10'],
            'object' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
        ];
    }

    #[Override]
    public function messages(): array
    {
        return [
            'name.required' => 'Veuillez renseigner votre nom complet.',
            'email.required' => 'Veuillez renseigner votre adresse email.',
            'email.email' => 'Veuillez renseigner une adresse email valide.',
            'number.required' => 'Veuillez renseigner votre numéro de téléphone.',
            'number.max' => 'Votre numéro de téléphone ne peut pas dépasser 10 caractères.',
            'object.required' => 'Veuillez renseigner l\'objet de votre message.',
            'message.required' => 'Veuillez renseigner le contenu de votre message.',
        ];
    }

    #[Override]
    protected function prepareForValidation(): void
    {
        $normalized = [];

        foreach (['name', 'email', 'number', 'object', 'message'] as $field) {
            $value = $this->input($field);

            if (is_string($value)) {
                $normalized[$field] = trim($value);
            }
        }

        if (isset($normalized['email'])) {
            $normalized['email'] = mb_strtolower($normalized['email']);
        }

        $this->merge($normalized);
    }
}
