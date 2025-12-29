<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;

class InitialSetupSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Création des Rôles (Pour gérer les permissions plus tard)
        $roles = ['admin', 'recruiter', 'manager', 'candidate'];
        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

        // 2. Étapes du Pipeline de Recrutement (Kanban)
        // Ce sont les colonnes par défaut pour gérer les candidats
        $stages = [
            ['name' => 'Nouveau', 'position' => 1, 'color' => 'blue'],
            ['name' => 'En revue', 'position' => 2, 'color' => 'indigo'],
            ['name' => 'Entretien RH', 'position' => 3, 'color' => 'purple'],
            ['name' => 'Test Technique', 'position' => 4, 'color' => 'yellow'],
            ['name' => 'Offre envoyée', 'position' => 5, 'color' => 'green'],
            ['name' => 'Refusé', 'position' => 6, 'color' => 'red'],
        ];

        // On vide la table avant d'insérer pour éviter les doublons si on relance
        DB::table('pipeline_stages')->truncate();
        DB::table('pipeline_stages')->insert($stages);
    }
}
