<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'github_link' => 'nullable|url',
            'project_link' => 'nullable|url',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        $profile = \App\Models\CandidateProfile::firstOrCreate(['user_id' => \Illuminate\Support\Facades\Auth::id()]);

        $path = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('projects', 'public');
        }

        \App\Models\CandidateProject::create([
            'candidate_profile_id' => $profile->id,
            'title' => $request->title,
            'description' => $request->description,
            'github_link' => $request->github_link,
            'project_link' => $request->project_link,
            'image_path' => $path,
        ]);

        return back()->with('success', 'Dự án đã được thêm vào Portfolio thành công!');
    }

    public function destroy(\App\Models\CandidateProject $project)
    {
        if ($project->profile->user_id !== \Illuminate\Support\Facades\Auth::id()) {
            abort(403);
        }

        if ($project->image_path) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($project->image_path);
        }

        $project->delete();

        return back()->with('success', 'Đã xóa dự án khỏi Portfolio.');
    }
}
