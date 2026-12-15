<?php

namespace App\Http\Requests;

use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** F-CAT-01 : saisie manuelle d'un ouvrage ; format et unicité de l'ISBN et de la cote. */
class LivreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('isbn')) {
            $this->merge(['isbn' => strtoupper(str_replace(['-', ' '], '', $this->input('isbn')))]);
        }
    }

    public function rules(): array
    {
        $id = $this->route('livre')?->id;

        return [
            'cote' => ['required', 'string', 'max:30', Rule::unique('livres')->ignore($id)],
            'isbn' => ['nullable', 'string', 'max:20', Rule::unique('livres')->ignore($id), function (string $attr, $valeur, Closure $fail) {
                if (! self::isbnValide($valeur)) {
                    $fail('L’ISBN n’est pas valide (10 ou 13 chiffres avec une clé de contrôle correcte).');
                }
            }],
            'titre' => ['required', 'string', 'max:255'],
            'editeur' => ['nullable', 'string', 'max:150'],
            'annee' => ['nullable', 'integer', 'between:1450,'.(date('Y') + 1)],
            'categorie_id' => ['required', 'integer', 'exists:categories,id'],
            'auteurs' => ['required', 'array', 'min:1'],
            'auteurs.*' => ['integer', 'exists:auteurs,id'],
        ];
    }

    public static function isbnValide(string $isbn): bool
    {
        if (preg_match('/^\d{9}[\dX]$/', $isbn)) {
            $somme = 0;
            for ($i = 0; $i < 10; $i++) {
                $c = $isbn[$i] === 'X' ? 10 : (int) $isbn[$i];
                $somme += $c * (10 - $i);
            }

            return $somme % 11 === 0;
        }
        if (preg_match('/^\d{13}$/', $isbn)) {
            $somme = 0;
            for ($i = 0; $i < 12; $i++) {
                $somme += (int) $isbn[$i] * ($i % 2 ? 3 : 1);
            }

            return (10 - $somme % 10) % 10 === (int) $isbn[12];
        }

        return false;
    }

    public function attributes(): array
    {
        return ['categorie_id' => 'catégorie', 'annee' => 'année', 'editeur' => 'éditeur'];
    }
}
