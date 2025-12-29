<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Job;
use App\Models\PipelineStage;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    // CANDIDAT : Postuler à une offre
    public function store(Request $request)
    {
        $request->validate([
            'job_id' => 'required|exists:job_postings,id',
            'cv_file' => 'required|file|mimes:pdf|max:2048', // Max 2MB
        ]);

        $user = $request->user();

        // Vérifier si déjà postulé
        if (Application::where('job_id', $request->job_id)->where('candidate_id', $user->id)->exists()) {
            return response()->json(['message' => 'Vous avez déjà postulé à cette offre'], 409);
        }

        // Upload du CV
        $path = $request->file('cv_file')->store('resumes', 'public');

        // Mise à jour du profil candidat avec ce dernier CV
        $user->candidateProfile->update(['resume_path' => $path]);

        // Création de la candidature (étape 1 : Nouveau)
        $firstStage = PipelineStage::orderBy('position')->first();

        $application = Application::create([
            'job_id' => $request->job_id,
            'candidate_id' => $user->id,
            'stage_id' => $firstStage->id,
        ]);

        return response()->json($application, 201);
    }

    // RECRUTEUR : Voir les candidats pour une offre spécifique
    public function index(Request $request)
    {
        // Si on filtre par job_id
        if ($request->has('job_id')) {
            // Vérifier les droits du recruteur ici...
            return Application::with(['candidate', 'stage'])
                ->where('job_id', $request->job_id)
                ->get();
        }

        // Sinon, voir MES candidatures (Candidat)
        return Application::with(['job', 'stage'])
            ->where('candidate_id', $request->user()->id)
            ->get();
    }

    // RECRUTEUR : Changer l'étape (Drag & Drop Kanban)
    public function updateStage(Request $request, $id)
    {
        // Vérifier droit recruteur...
        if (!$request->user()->hasAnyRole(['recruiter', 'admin'])) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $application = Application::findOrFail($id);
        
        $request->validate([
            'stage_id' => 'required|exists:pipeline_stages,id'
        ]);

        $application->update(['stage_id' => $request->stage_id]);

        return response()->json(['message' => 'Statut mis à jour', 'application' => $application]);
    }
}
