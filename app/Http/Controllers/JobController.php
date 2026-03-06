<?php

namespace App\Http\Controllers;

use App\Models\JobListing;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $query = JobListing::approved()->with('company.companyProfile');

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%")
                    ->orWhere('skills_required', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('location')) {
            $query->where('location', 'like', "%{$request->location}%");
        }

        if ($request->filled('job_type')) {
            $query->where('job_type', $request->job_type);
        }

        $jobs = $query->latest()->paginate(12)->withQueryString();

        return view('jobs.index', compact('jobs'));
    }

    public function show(JobListing $job)
    {
        if ($job->status !== 'approved') {
            abort(404);
        }

        $job->load('company.companyProfile');
        $alreadyApplied = false;

        if (auth()->check() && auth()->user()->isCandidate()) {
            $alreadyApplied = auth()->user()->applications()
                ->where('job_id', $job->id)
                ->exists();
        }

        $relatedJobs = JobListing::approved()
            ->where('id', '!=', $job->id)
            ->latest()
            ->limit(3)
            ->get();

        return view('jobs.show', compact('job', 'alreadyApplied', 'relatedJobs'));
    }
}
