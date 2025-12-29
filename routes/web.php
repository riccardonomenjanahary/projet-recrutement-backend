<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/force-reset', function () {
    try {
        // 1. On cherche l'admin
        $user = User::where('email', 'admin@unit.mg')->first();

        // 2. S'il n'existe pas, on le prépare
        if (!$user) {
            $user = new User();
            $user->name = 'Admin Super';
            $user->email = 'admin@unit.mg';
            $user->password = Hash::make('secret123');
            $user->save(); // IMPORTANT : Sauvegarder avant d'assigner un rôle !
            
            try {
                $user->assignRole('admin'); 
            } catch (\Exception $e) {
                return "Utilisateur créé, mais échec du rôle (Vérifiez vos seeds) : " . $e->getMessage();
            }
        } else {
            // 3. S'il existe, on force le mot de passe
            $user->password = Hash::make('secret123');
            $user->save();
        }

        return "SUCCÈS ! Mot de passe réinitialisé pour admin@unit.mg ! Nouveau mot de passe : secret123";

    } catch (\Exception $e) {
        return "ERREUR TECHNIQUE : " . $e->getMessage();
    }
});
