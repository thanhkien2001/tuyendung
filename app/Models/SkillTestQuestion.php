<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SkillTestQuestion extends Model
{
    protected $fillable = ['skill_test_id', 'question_text', 'options', 'correct_option', 'points'];

    protected $casts = [
        'options' => 'array',
    ];

    public function test()
    {
        return $this->belongsTo(SkillTest::class, 'skill_test_id');
    }
}
