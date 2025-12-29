<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PipelineStage extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Relation : Une étape contient plusieurs candidatures
    public function applications()
    {
        return $this->hasMany(Application::class, 'stage_id');
    }
}
