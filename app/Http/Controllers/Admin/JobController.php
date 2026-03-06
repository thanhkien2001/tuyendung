<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobListing;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $query = JobListing::with('company.companyProfile');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            $query->where('status', 'pending');
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%");
            });
        }

        $jobs = $query->latest()->paginate(20)->withQueryString();
        return view('admin.jobs.index', compact('jobs'));
    }

    public function show(JobListing $job)
    {
        $job->load('company.companyProfile', 'applications');
        return view('admin.jobs.show', compact('job'));
    }

    public function approve(JobListing $job)
    {
        $job->update(['status' => 'approved']);
        return back()->with('success', "Đã duyệt tin tuyển dụng: {$job->title}");
    }

    public function reject(JobListing $job)
    {
        $job->update(['status' => 'rejected']);
        return back()->with('success', "Đã từ chối tin tuyển dụng: {$job->title}");
    }
}
