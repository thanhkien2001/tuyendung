<?php

namespace App\Http\Controllers;

use App\Models\JobListing;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredJobs = JobListing::approved()
            ->with('company.companyProfile')
            ->latest()
            ->limit(6)
            ->get();

        $stats = [
            'total_jobs' => JobListing::approved()->count(),
            'total_companies' => \App\Models\User::where('role', 'company')->count(),
            'total_candidates' => \App\Models\User::where('role', 'candidate')->count(),
        ];

        $featuredCompanies = \App\Models\User::where('role', 'company')
            ->with('companyProfile')
            ->has('companyProfile')
            ->latest()
            ->limit(6)
            ->get();

        return view('home', compact('featuredJobs', 'stats', 'featuredCompanies'));
    }
}
