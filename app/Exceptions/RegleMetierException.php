<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Refus d'une opération à cause d'une règle métier (RM1 à RM17).
 * Le message est affiché tel quel à l'utilisateur ; le code de la règle sert aux tests.
 */
class RegleMetierException extends RuntimeException
{
    public function __construct(public readonly string $regle, string $message)
    {
        parent::__construct($message);
    }
}
