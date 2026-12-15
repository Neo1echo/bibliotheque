<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * F-PRT-01 : prêt au guichet. La case « Adhérent présent » (RM4, D17) n'est pas stockée :
 * son absence est refusée par EmpruntService avec un message explicite.
 */
class PretRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'numero_adherent' => ['required', 'string', 'max:30', 'exists:adherents,numero_adherent'],
            'code_barre' => ['required', 'string', 'max:50', 'exists:exemplaires,code_barre'],
            'adherent_present' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'numero_adherent.exists' => 'Aucun adhérent ne porte ce numéro.',
            'code_barre.exists' => 'Aucun exemplaire ne porte ce code à barres.',
        ];
    }
}
