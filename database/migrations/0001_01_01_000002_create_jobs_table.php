<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique(); // Pour une URL propre (ex: /jobs/developpeur-php)
            $table->text('description'); // Contenu complet
            $table->string('department')->nullable(); // Ex: Tech, Marketing
            $table->string('location'); // Ex: Antananarivo
            $table->enum('contract_type', ['CDI', 'CDD', 'Stage', 'Freelance']);
            $table->boolean('is_remote')->default(false);
            $table->string('salary_range')->nullable();
            
            // Statut de l'offre
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->timestamp('closing_at')->nullable();

            // Lien avec le recruteur (table users)
            $table->foreignId('recruiter_id')->constrained('users')->onDelete('cascade');
            
            $table->softDeletes(); // Corbeille (ne supprime pas définitivement)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jobs');
    }
};
