<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSystemSettingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'commission_rate' => ['required', 'integer', 'min:0', 'max:100'],
            'currency' => ['required', 'string', 'max:10'],
            'base_price' => ['required', 'integer', 'min:0'],
            'min_price' => ['required', 'integer', 'min:0'],
            'support_email' => ['required', 'email', 'max:255'],
            'support_phone' => ['required', 'string', 'max:30'],
            'whatsapp_number' => ['required', 'string', 'max:30'],
            'notify_tutors_on_booking' => ['sometimes', 'boolean'],
            'notify_parents_on_payment' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * Messages de validation personnalisés en français.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'commission_rate.required' => 'Le taux de commission est obligatoire.',
            'commission_rate.integer' => 'Le taux de commission doit être un nombre entier.',
            'commission_rate.min' => 'Le taux de commission ne peut pas être négatif.',
            'commission_rate.max' => 'Le taux de commission ne peut pas dépasser 100%.',
            'currency.required' => 'La devise est obligatoire.',
            'base_price.required' => 'Le tarif de base est obligatoire.',
            'base_price.integer' => 'Le tarif de base doit être un nombre entier.',
            'base_price.min' => 'Le tarif de base ne peut pas être négatif.',
            'min_price.required' => 'Le tarif minimum est obligatoire.',
            'min_price.integer' => 'Le tarif minimum doit être un nombre entier.',
            'min_price.min' => 'Le tarif minimum ne peut pas être négatif.',
            'support_email.required' => 'L\'email de support est obligatoire.',
            'support_email.email' => 'L\'email de support doit être une adresse valide.',
            'support_phone.required' => 'Le numéro de téléphone est obligatoire.',
            'whatsapp_number.required' => 'Le numéro WhatsApp est obligatoire.',
        ];
    }

    /**
     * Préparer les données pour la validation.
     * Les checkboxes non cochées n'envoient pas de valeur, on les force à false.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'notify_tutors_on_booking' => $this->has('notify_tutors_on_booking'),
            'notify_parents_on_payment' => $this->has('notify_parents_on_payment'),
        ]);
    }
}
