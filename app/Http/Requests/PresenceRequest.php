<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** Restitution ou retrait d'une réservation : case « Adhérent présent » (RM4). */
class PresenceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return ['adherent_present' => ['nullable', 'boolean']];
    }
}
