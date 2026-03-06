<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\JobListing;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function store(Request $request, JobListing $job)
    {
        if (!auth()->user()->isCandidate()) {
            return back()->withErrors(['error' => 'Chỉ ứng viên mới có thể ứng tuyển.']);
        }

        $alreadyApplied = Application::where('job_id', $job->id)
            ->where('candidate_id', auth()->id())
            ->exists();

        if ($alreadyApplied) {
            return back()->with('error', 'Bạn đã ứng tuyển vào vị trí này rồi!');
        }

        $request->validate([
            'cover_letter' => ['nullable', 'string', 'max:2000'],
        ]);

        $application = Application::create([
            'job_id' => $job->id,
            'candidate_id' => auth()->id(),
            'cover_letter' => $request->cover_letter,
            'status' => 'pending',
        ]);

        broadcast(new \App\Events\NewApplicationReceived($application));

        return back()->with('success', 'Ứng tuyển thành công! Hãy chờ doanh nghiệp phản hồi.');
    }
}
