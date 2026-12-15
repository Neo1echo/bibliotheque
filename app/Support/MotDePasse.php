<?php

namespace App\Support;

/** SEC-07 : mot de passe provisoire aléatoire de 10 caractères (lettres et chiffres). */
class MotDePasse
{
    public static function provisoire(int $longueur = 10): string
    {
        $lettres = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ';
        $chiffres = '23456789';
        $tous = $lettres.$chiffres;
        $mdp = [$lettres[random_int(0, strlen($lettres) - 1)], $chiffres[random_int(0, strlen($chiffres) - 1)]];
        while (count($mdp) < $longueur) {
            $mdp[] = $tous[random_int(0, strlen($tous) - 1)];
        }
        // Mélange avec random_int (cryptographiquement sûr)
        for ($i = count($mdp) - 1; $i > 0; $i--) {
            $j = random_int(0, $i);
            [$mdp[$i], $mdp[$j]] = [$mdp[$j], $mdp[$i]];
        }

        return implode('', $mdp);
    }
}
