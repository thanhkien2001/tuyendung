<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\JobListing;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index()
    {
        $jobs = auth()->user()->jobListings()->latest()->paginate(10);
        return view('company.jobs.index', compact('jobs'));
    }

    public function create()
    {
        return view('company.jobs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'requirements' => ['nullable', 'string'],
            'benefits' => ['nullable', 'string'],
            'skills_required' => ['nullable', 'string', 'max:500'],
            'location' => ['required', 'string', 'max:255'],
            'salary_min' => ['nullable', 'numeric', 'min:0'],
            'salary_max' => ['nullable', 'numeric', 'min:0'],
            'job_type' => ['required', 'in:full-time,part-time,internship,freelance'],
            'deadline' => ['nullable', 'date', 'after:today'],
        ], [
            'title.required' => 'Tiêu đề việc làm là bắt buộc',
            'description.required' => 'Mô tả công việc là bắt buộc',
            'location.required' => 'Địa điểm là bắt buộc',
        ]);

        auth()->user()->jobListings()->create([
            'title' => $request->title,
            'description' => $request->description,
            'requirements' => $request->requirements,
            'benefits' => $request->benefits,
            'skills_required' => $request->skills_required,
            'location' => $request->location,
            'salary_min' => $request->salary_min,
            'salary_max' => $request->salary_max,
            'job_type' => $request->job_type,
            'deadline' => $request->deadline,
            'status' => 'pending', // requires admin approval
        ]);

        return redirect()->route('company.jobs.index')
            ->with('success', 'Tin tuyển dụng đã được đăng! Đang chờ admin duyệt.');
    }

    public function edit(JobListing $job)
    {
        $this->authorizeJob($job);
        return view('company.jobs.edit', compact('job'));
    }

    public function update(Request $request, JobListing $job)
    {
        $this->authorizeJob($job);

        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'requirements' => ['nullable', 'string'],
            'benefits' => ['nullable', 'string'],
            'skills_required' => ['nullable', 'string', 'max:500'],
            'location' => ['required', 'string', 'max:255'],
            'salary_min' => ['nullable', 'numeric', 'min:0'],
            'salary_max' => ['nullable', 'numeric', 'min:0'],
            'job_type' => ['required', 'in:full-time,part-time,internship,freelance'],
            'deadline' => ['nullable', 'date'],
        ]);

        $job->update($request->only([
            'title',
            'description',
            'requirements',
            'benefits',
            'skills_required',
            'location',
            'salary_min',
            'salary_max',
            'job_type',
            'deadline'
        ]));

        return redirect()->route('company.jobs.index')
            ->with('success', 'Tin tuyển dụng đã được cập nhật!');
    }

    public function close(JobListing $job)
    {
        $this->authorizeJob($job);
        $job->update(['status' => 'closed']);
        return back()->with('success', 'Đã đóng tin tuyển dụng.');
    }

    public function destroy(JobListing $job)
    {
        $this->authorizeJob($job);
        $job->delete();
        return redirect()->route('company.jobs.index')
            ->with('success', 'Đã xóa tin tuyển dụng.');
    }

    private function authorizeJob(JobListing $job): void
    {
        if ($job->company_id !== auth()->id()) {
            abort(403, 'Bạn không có quyền thực hiện thao tác này.');
        }
    }
}
