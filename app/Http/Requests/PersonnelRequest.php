<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** F-PAR-02 : création d'un compte du personnel (SEC-01 : e-mail absent de la table adherents). */
class PersonnelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nom' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email', 'unique:adherents,email'],
            'role' => ['required', Rule::in(['administrateur', 'bibliothecaire'])],
        ];
    }

    public function attributes(): array
    {
        return ['role' => 'rôle'];
    }
}
