<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // On utilise 'job_postings' pour éviter le conflit avec la table 'jobs' système de Laravel
        Schema::create('job_postings', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique(); 
            $table->text('description'); 
            $table->string('department')->nullable(); 
            $table->string('location'); 
            $table->enum('contract_type', ['CDI', 'CDD', 'Stage', 'Freelance']);
            $table->boolean('is_remote')->default(false);
            $table->string('salary_range')->nullable();
            
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->timestamp('closing_at')->nullable();

            $table->foreignId('recruiter_id')->constrained('users')->onDelete('cascade');
            
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_postings');
    }
};
