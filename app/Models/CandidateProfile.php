<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CandidateProfile extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'summary',
        'skills',
        'education',
        'experience_years',
        'expected_salary',
        'location',
        'cv_file',
        'is_seeking',
        'blocked_companies',
        'github_link',
        'behance_link',
        'portfolio_links',
        'parsed_cv_data',
    ];

    protected $casts = [
        'is_seeking' => 'boolean',
        'blocked_companies' => 'array',
        'portfolio_links' => 'array',
        'parsed_cv_data' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getSkillsArrayAttribute(): array
    {
        if (empty($this->skills)) {
            return [];
        }
        return array_map('trim', explode(',', $this->skills));
    }

    public function projects()
    {
        return $this->hasMany(CandidateProject::class, 'candidate_profile_id');
    }
}
