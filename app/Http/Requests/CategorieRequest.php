<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** F-CAT-03 : catégorie et durée de prêt associée (RM3, entre 1 et 90 jours). */
class CategorieRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nom' => ['required', 'string', 'max:100', Rule::unique('categories')->ignore($this->route('categorie')?->id)],
            'duree_pret_jours' => ['required', 'integer', 'between:1,90'],
        ];
    }

    public function attributes(): array
    {
        return ['duree_pret_jours' => 'durée de prêt'];
    }
}
