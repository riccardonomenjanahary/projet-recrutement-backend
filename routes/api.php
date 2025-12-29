<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\JobController; // N'oubliez pas d'importer ces contrôleurs
use App\Http\Controllers\ApplicationController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// --- ROUTES PUBLIQUES (Accessibles sans connexion) ---

// Authentification
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Consultation des offres (Pour les visiteurs du site carrière)
Route::get('/jobs', [JobController::class, 'index']); // Liste des offres
Route::get('/jobs/{id}', [JobController::class, 'show']); // Détail d'une offre


// --- ROUTES PROTÉGÉES (Nécessitent un Token de connexion) ---

Route::middleware('auth:sanctum')->group(function () {
    
    // Gestion de l'utilisateur connecté
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Gestion des Offres (Côté Recruteur)
    Route::post('/jobs', [JobController::class, 'store']);       // Créer une offre
    Route::put('/jobs/{job}', [JobController::class, 'update']); // Modifier une offre
    Route::delete('/jobs/{job}', [JobController::class, 'destroy']); // Supprimer une offre

    // Gestion des Candidatures (Côté Candidat & Recruteur)
    Route::post('/apply', [ApplicationController::class, 'store']);  // Postuler (avec upload CV)
    Route::get('/applications', [ApplicationController::class, 'index']); // Lister (Mes candidatures ou Les candidats d'une offre)
    
    // Gestion du Kanban (Côté Recruteur)
    Route::patch('/applications/{id}/stage', [ApplicationController::class, 'updateStage']); // Changer l'étape (ex: "Entretien" -> "Offre")

});
