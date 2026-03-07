<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CandidateTestResult extends Model
{
    protected $fillable = ['user_id', 'skill_test_id', 'score', 'is_passed', 'completed_at'];

    protected $casts = [
        'is_passed' => 'boolean',
        'completed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function test()
    {
        return $this->belongsTo(SkillTest::class, 'skill_test_id');
    }
}
