<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** F-ADH-01 / F-ADH-02 : fiche adhérent. SEC-01 : l'e-mail ne doit pas exister chez le personnel. */
class AdherentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('adherent')?->id;

        return [
            'numero_adherent' => ['required', 'string', 'max:30', Rule::unique('adherents')->ignore($id)],
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:150', Rule::unique('adherents')->ignore($id), Rule::unique('users', 'email')],
            'telephone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9 +().-]*$/'],
            'adresse' => ['nullable', 'string', 'max:255'],
            'date_adhesion' => ['required', 'date', 'before_or_equal:today'],
        ];
    }

    public function attributes(): array
    {
        return ['numero_adherent' => 'numéro d’adhérent', 'prenom' => 'prénom', 'telephone' => 'téléphone', 'date_adhesion' => 'date d’adhésion'];
    }
}
