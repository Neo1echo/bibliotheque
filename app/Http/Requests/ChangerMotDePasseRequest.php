<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** F-AUTH-09 / SEC-03 : 8 caractères minimum, au moins une lettre et un chiffre ; mot de passe actuel exigé. */
class ChangerMotDePasseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'mot_de_passe_actuel' => ['required', 'string'],
            'nouveau_mot_de_passe' => ['required', 'string', 'min:8', 'max:255', 'regex:/[A-Za-z]/', 'regex:/[0-9]/',
                'confirmed', 'different:mot_de_passe_actuel'],
        ];
    }

    public function messages(): array
    {
        return [
            'nouveau_mot_de_passe.regex' => 'Le mot de passe doit contenir au moins une lettre et un chiffre.',
            'nouveau_mot_de_passe.different' => 'Le nouveau mot de passe doit être différent de l’actuel.',
        ];
    }

    public function attributes(): array
    {
        return ['mot_de_passe_actuel' => 'mot de passe actuel', 'nouveau_mot_de_passe' => 'nouveau mot de passe'];
    }
}
