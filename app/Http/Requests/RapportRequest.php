<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** F-STA-03 : rapports filtrés par période et par catégorie. */
class RapportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'du' => ['nullable', 'date'],
            'au' => ['nullable', 'date', 'after_or_equal:du'],
            'categorie_id' => ['nullable', 'integer', 'exists:categories,id'],
        ];
    }
}
