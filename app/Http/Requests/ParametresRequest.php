<?php

namespace App\Http\Requests;

use App\Services\ParametreService;
use Illuminate\Foundation\Http\FormRequest;

/** SEC-16 / F-PAR-01 : chaque paramètre est un entier compris entre ses bornes. */
class ParametresRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $regles = [];
        foreach (ParametreService::DEFINITIONS as $cle => [, $min, $max]) {
            $regles[$cle] = ['required', 'integer', "between:$min,$max"];
        }

        return $regles;
    }

    public function attributes(): array
    {
        return array_map(fn ($d) => $d[3], ParametreService::DEFINITIONS);
    }
}
