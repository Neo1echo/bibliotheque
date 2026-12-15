<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** F-JRN-02 : filtres du journal (utilisateur, action, période). */
class JournalFiltreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => ['nullable', 'integer'],
            'action' => ['nullable', 'string', 'max:50'],
            'du' => ['nullable', 'date'],
            'au' => ['nullable', 'date', 'after_or_equal:du'],
        ];
    }
}
