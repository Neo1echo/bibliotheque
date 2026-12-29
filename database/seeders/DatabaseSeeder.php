<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Le personnel (à changer avant une vraie utilisation)
        $this->user('Administrateur', 'admin@biblio.ma', 'Admin2026', 'administrateur');
        $this->user('Bibliothécaire', 'biblio@biblio.ma', 'Biblio2026', 'bibliothecaire');

        // Les données de la bibliothèque
        $this->call(BibliothequeSeeder::class);
    }

    private function user($nom, $email, $password, $role)
    {
        $user = new User();
        $user->nom = $nom;
        $user->email = $email;
        $user->password = $password;
        $user->role = $role;
        $user->doit_changer_mdp = false;
        $user->save();
    }
}
