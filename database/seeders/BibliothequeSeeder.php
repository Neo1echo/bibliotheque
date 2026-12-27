<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BibliothequeSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // 1. Auteurs
        $auteurs = [
            'Victor Hugo',
            'Albert Camus',
            'Molière',
        ];

        foreach ($auteurs as $nom) {
            DB::table('auteurs')->updateOrInsert(
                ['nom' => $nom],
                [
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

        // 2. Categories
        $categories = [
            'Roman',
            'Informatique',
            'Histoire',
        ];

        foreach ($categories as $nom) {
            DB::table('categories')->updateOrInsert(
                ['nom' => $nom],
                [
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

        // 3. Adherents
        $adherents = [
            [
                'nom' => 'Alami',
                'prenom' => 'Youssef',
                'email' => 'youssef@example.test',
            ],
            [
                'nom' => 'Bennani',
                'prenom' => 'Salma',
                'email' => 'salma@example.test',
            ],
            [
                'nom' => 'Idrissi',
                'prenom' => 'Omar',
                'email' => 'omar@example.test',
            ],
        ];

        foreach ($adherents as $adherent) {
            DB::table('adherents')->updateOrInsert(
                ['email' => $adherent['email']],
                array_merge($adherent, [
                    'created_at' => $now,
                    'updated_at' => $now,
                ])
            );
        }

        // 4. Notifications
        $adherentId = DB::table('adherents')
            ->where('email', 'youssef@example.test')
            ->value('id');

        DB::table('notifications')->updateOrInsert(
            [
                'adherent_id' => $adherentId,
                'message' => 'Bienvenue dans notre bibliothèque !',
            ],
            [
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );

        // 5. Parametres
        $parametres = [
            'max_emprunts' => '3',
            'delai_retrait_heures' => '48',
            'seuil_retard_jours' => '7',
            'duree_exclusion_jours' => '15',
            'nombre_prolongations' => '1',
            'duree_prolongation_jours' => '14',
        ];

        foreach ($parametres as $nom => $valeur) {
            DB::table('parametres')->updateOrInsert(
                ['nom' => $nom],
                [
                    'valeur' => $valeur,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }
}
