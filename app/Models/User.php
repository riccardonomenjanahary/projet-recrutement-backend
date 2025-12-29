<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Relation : Un utilisateur peut avoir un profil candidat
    public function candidateProfile()
    {
        return $this->hasOne(CandidateProfile::class);
    }

    // Relation : Un candidat a plusieurs candidatures
    public function applications()
    {
        return $this->hasMany(Application::class, 'candidate_id');
    }
    
    // Relation : Un recruteur a posté plusieurs offres
    public function jobs()
    {
        return $this->hasMany(Job::class, 'recruiter_id');
    }
}
