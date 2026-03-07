<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    protected $fillable = [
        'user_id',
        'company_name',
        'logo',
        'banner',
        'video_link',
        'gallery',
        'description',
        'culture_description',
        'address',
        'website',
        'phone',
        'industry',
        'company_size',
    ];

    protected $casts = [
        'gallery' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function jobListings()
    {
        return $this->hasMany(JobListing::class, 'company_id', 'user_id');
    }
}
