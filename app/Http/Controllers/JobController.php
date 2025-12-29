<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class JobController extends Controller
{
    // PUBLIC : Lister les offres publiées
    public function index(Request $request)
    {
        $query = Job::query()->where('status', 'published');

        // Filtres simples
        if ($request->has('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }
        if ($request->has('department')) {
            $query->where('department', $request->department);
        }

        // Si Meilisearch est activé plus tard, on remplacera par Job::search(...)
        return $query->with('recruiter:id,name')->latest()->paginate(10);
    }

    // PUBLIC : Voir une offre spécifique
    public function show($id)
    {
        return Job::with('recruiter:id,name')->findOrFail($id);
    }

    // RECRUTEUR : Créer une offre
    public function store(Request $request)
    {
        // Vérification que c'est bien un recruteur ou admin
        if (!$request->user()->hasAnyRole(['recruiter', 'admin'])) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string',
            'contract_type' => 'required|in:CDI,CDD,Stage,Freelance',
            'department' => 'nullable|string',
            'is_remote' => 'boolean',
            'status' => 'in:draft,published,archived'
        ]);

        $job = Job::create([
            ...$validated,
            'slug' => Str::slug($validated['title']) . '-' . uniqid(), // Génération automatique du slug
            'recruiter_id' => $request->user()->id,
            'published_at' => ($request->status === 'published') ? now() : null,
        ]);

        return response()->json($job, 201);
    }

    // RECRUTEUR : Modifier une offre
    public function update(Request $request, Job $job)
    {
        // Seul le créateur ou un admin peut modifier
        if ($request->user()->id !== $job->recruiter_id && !$request->user()->hasRole('admin')) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $job->update($request->all());

        return response()->json($job);
    }

    // RECRUTEUR : Supprimer une offre
    public function destroy(Job $job)
    {
        $job->delete();
        return response()->json(['message' => 'Offre supprimée']);
    }
}
