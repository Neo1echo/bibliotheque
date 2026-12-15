<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * F-ESP-02 : l'adhérent ne modifie que son téléphone et son adresse.
 * SEC-14 : tout autre champ envoyé (statut, email, mot_de_passe...) est ignoré (on n'utilise que validated()).
 */
class ProfilRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'telephone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9 +().-]*$/'],
            'adresse' => ['nullable', 'string', 'max:255'],
        ];
    }
}
