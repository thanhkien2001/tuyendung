<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\JobListing;
use App\Models\Application;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_candidates' => User::where('role', 'candidate')->count(),
            'total_companies' => User::where('role', 'company')->count(),
            'total_jobs' => JobListing::count(),
            'pending_jobs' => JobListing::where('status', 'pending')->count(),
            'total_applications' => Application::count(),
            'accepted_applications' => Application::where('status', 'accepted')->count(),
        ];

        $recentUsers = User::where('role', '!=', 'admin')->latest()->limit(5)->get();
        $pendingJobs = JobListing::where('status', 'pending')->with('company.companyProfile')->latest()->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'recentUsers', 'pendingJobs'));
    }
}
