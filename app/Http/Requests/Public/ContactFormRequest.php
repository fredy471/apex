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
            'email' => ['required', 'email', 'max:255'],
            'number' => ['required', 'string', 'max:10'],
            'object' => ['required', 'string', 'max:255'],
            'message' => ['required', 'sring', 'max:2000'],
        ];
    }

    #[Override]
    public function messages(): array
    {
        return [
            'email.required' => 'Veuillez renseigner votre adresse email.',
            'email.email' => 'Veuillez renseigner une adresse email valide.',
            'number.required' => 'Veuillez renseigner votre numéro de téléphone.',
            'object.required' => 'Veuillez renseigner l\'objet de votre message.',
            'message.required' => 'Veuillez renseigner le contenu de votre message.',
        ];
    }

    #[Override]
    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => strtolower(trim($this->email)),
            'number' => trim($this->number),
            'object' => trim($this->object),
        ]);
    }
}
