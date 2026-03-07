<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\JobListing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    public function index(JobListing $job)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($job->company_id !== $user->id) {
            abort(403);
        }

        $applications = $job->applications()
            ->with('candidate.candidateProfile')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('company.applications.index', compact('job', 'applications'));
    }

    public function show(Application $application)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($application->job->company_id !== $user->id) {
            abort(403);
        }

        $application->load('candidate.candidateProfile', 'job');
        return view('company.applications.show', compact('application'));
    }

    public function updateStatus(Request $request, Application $application)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($application->job->company_id !== $user->id) {
            abort(403);
        }

        $request->validate([
            'status' => ['required', 'in:reviewing,accepted,rejected'],
            'company_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $application->update([
            'status' => $request->status,
            'company_note' => $request->company_note,
        ]);

        broadcast(new \App\Events\ApplicationStatusChanged($application));

        $statusLabel = match ($request->status) {
            'reviewing' => 'Đang xem xét',
            'accepted' => 'Chấp nhận phỏng vấn',
            'rejected' => 'Từ chối',
        };

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Đã cập nhật trạng thái: {$statusLabel}",
            ]);
        }

        return back()->with('success', "Đã cập nhật trạng thái: {$statusLabel}");
    }
}
