<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** RM13 : le motif de la levée est obligatoire. */
class LeveeSanctionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return ['motif_levee' => ['required', 'string', 'min:3', 'max:255']];
    }

    public function attributes(): array
    {
        return ['motif_levee' => 'motif de la levée'];
    }
}
