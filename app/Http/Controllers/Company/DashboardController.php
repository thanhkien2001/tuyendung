<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $profile = $user->companyProfile;

        $totalJobs = $user->jobListings()->count();
        $activeJobs = $user->jobListings()->where('status', 'approved')->count();
        $pendingJobs = $user->jobListings()->where('status', 'pending')->count();
        $totalApplications = \App\Models\Application::whereIn(
            'job_id',
            $user->jobListings()->pluck('id')
        )->count();

        $recentJobs = $user->jobListings()->with('applications')->latest()->limit(5)->get();

        return view('company.dashboard', compact(
            'user',
            'profile',
            'totalJobs',
            'activeJobs',
            'pendingJobs',
            'totalApplications',
            'recentJobs'
        ));
    }
}
