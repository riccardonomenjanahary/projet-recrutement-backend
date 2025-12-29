<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CandidateProfile extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'skills' => 'array', // Pour que le JSON soit converti en tableau PHP
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
