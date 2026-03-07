<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SkillTest extends Model
{
    protected $fillable = ['title', 'type', 'duration_minutes', 'passing_score'];

    public function questions()
    {
        return $this->hasMany(SkillTestQuestion::class);
    }
}
