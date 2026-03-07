<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CandidateProject extends Model
{
    protected $fillable = [
        'candidate_profile_id',
        'title',
        'description',
        'image_path',
        'project_link',
        'github_link',
    ];

    public function profile()
    {
        return $this->belongsTo(CandidateProfile::class, 'candidate_profile_id');
    }
}
