<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Les colonnes du Kanban (Étapes)
        Schema::create('pipeline_stages', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Ex: "À traiter", "Entretien", "Refusé"
            $table->integer('position')->default(0); // Ordre d'affichage
            $table->string('color')->nullable(); // Couleur de la colonne
            $table->timestamps();
        });

        // 2. Les candidatures
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_id')->constrained()->onDelete('cascade');
            $table->foreignId('candidate_id')->constrained('users')->onDelete('cascade');
            
            // Étape actuelle dans le Kanban
            $table->foreignId('stage_id')->constrained('pipeline_stages');
            
            $table->integer('score')->nullable(); // Note (facultatif)
            $table->text('rejection_reason')->nullable(); // Motif de refus
            
            $table->timestamps();
            
            // Un candidat ne peut postuler qu'une seule fois à la même offre
            $table->unique(['job_id', 'candidate_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
        Schema::dropIfExists('pipeline_stages');
    }
};
