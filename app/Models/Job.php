<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Scout\Searchable; 

class Job extends Model
{
    use HasFactory, SoftDeletes, Searchable;

    // IMPORTANT : On force le lien vers la table 'job_postings'
    protected $table = 'job_postings';

    protected $guarded = [];

    protected $casts = [
        'is_remote' => 'boolean',
        'published_at' => 'datetime',
        'closing_at' => 'datetime',
    ];
    
    // Ce que Meilisearch pourra chercher
    public function toSearchableArray()
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'location' => $this->location,
            'status' => $this->status,
        ];
    }

    // Relation : Une offre appartient à un recruteur
    public function recruiter()
    {
        return $this->belongsTo(User::class, 'recruiter_id');
    }

    // Relation : Une offre a plusieurs candidatures
    public function applications()
    {
        return $this->hasMany(Application::class, 'job_id');
    }
}
