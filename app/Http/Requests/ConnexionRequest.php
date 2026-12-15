<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** F-AUTH-01 : formulaire de connexion unique (personnel et adhérents). */
class ConnexionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email', 'max:150'],
            'mot_de_passe' => ['required', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return ['mot_de_passe' => 'mot de passe'];
    }
}
