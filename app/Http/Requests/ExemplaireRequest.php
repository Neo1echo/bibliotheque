<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** F-CAT-04 : code à barres unique et état physique ; le statut est géré par le système. */
class ExemplaireRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code_barre' => ['required', 'string', 'max:50', 'regex:/^[A-Za-z0-9-]+$/', Rule::unique('exemplaires')->ignore($this->route('exemplaire')?->id)],
            'etat' => ['required', Rule::in(['neuf', 'bon', 'abime'])],
        ];
    }

    public function attributes(): array
    {
        return ['code_barre' => 'code à barres', 'etat' => 'état'];
    }
}
