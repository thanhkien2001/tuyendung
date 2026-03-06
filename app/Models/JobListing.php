<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class JobListing extends Model
{
    protected $fillable = [
        'company_id',
        'title',
        'description',
        'requirements',
        'benefits',
        'skills_required',
        'location',
        'salary_min',
        'salary_max',
        'job_type',
        'deadline',
        'status',
    ];

    protected $casts = [
        'deadline' => 'date',
    ];

    public function company()
    {
        return $this->belongsTo(User::class, 'company_id');
    }

    public function applications()
    {
        return $this->hasMany(Application::class, 'job_id');
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', 'approved');
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }

    public function getSkillsRequiredArrayAttribute(): array
    {
        if (empty($this->skills_required)) {
            return [];
        }
        return array_map('trim', explode(',', $this->skills_required));
    }

    public function getSalaryRangeAttribute(): string
    {
        if ($this->salary_min && $this->salary_max) {
            return number_format($this->salary_min) . ' - ' . number_format($this->salary_max) . ' VNĐ';
        }
        if ($this->salary_min) {
            return 'Từ ' . number_format($this->salary_min) . ' VNĐ';
        }
        return 'Thỏa thuận';
    }

    public function getJobTypeLabelAttribute(): string
    {
        return match ($this->job_type) {
            'full-time' => 'Toàn thời gian',
            'part-time' => 'Bán thời gian',
            'internship' => 'Thực tập',
            'freelance' => 'Freelance',
            default => $this->job_type,
        };
    }
}
