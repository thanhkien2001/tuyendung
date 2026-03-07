<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = auth()->user();
        $profile = $user->candidateProfile;
        return view('candidate.profile', compact('user', 'profile'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'avatar' => ['nullable', 'image', 'max:2048'],
            'title' => ['nullable', 'string', 'max:255'],
            'summary' => ['nullable', 'string', 'max:2000'],
            'skills' => ['nullable', 'string', 'max:1000'],
            'education' => ['nullable', 'string', 'max:500'],
            'experience_years' => ['nullable', 'string', 'max:50'],
            'expected_salary' => ['nullable', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:255'],
            'cv_file' => ['nullable', 'mimes:pdf,doc,docx', 'max:5120'],
            'is_seeking' => ['nullable', 'boolean'],
            'github_link' => ['nullable', 'string', 'max:255', 'url'],
            'behance_link' => ['nullable', 'string', 'max:255', 'url'],
        ], [
            'avatar.image' => 'File avatar phải là hình ảnh',
            'avatar.max' => 'Avatar không được lớn hơn 2MB',
            'cv_file.mimes' => 'CV phải là file PDF, DOC hoặc DOCX',
            'cv_file.max' => 'CV không được lớn hơn 5MB',
            'github_link.url' => 'Link GitHub không hợp lệ',
            'behance_link.url' => 'Link Behance không hợp lệ',
        ]);

        $user = auth()->user();

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $user->update(['avatar' => $avatarPath]);
        }

        $user->update([
            'name' => $request->name,
            'phone' => $request->phone,
        ]);

        $profileData = [
            'title' => $request->title,
            'summary' => $request->summary,
            'skills' => $request->skills,
            'education' => $request->education,
            'experience_years' => $request->experience_years,
            'expected_salary' => $request->expected_salary,
            'location' => $request->location,
            'is_seeking' => $request->has('is_seeking'),
            'github_link' => $request->github_link,
            'behance_link' => $request->behance_link,
        ];


        // Handle CV file upload
        if ($request->hasFile('cv_file')) {
            $cvPath = $request->file('cv_file')->store('cvs', 'public');
            $profileData['cv_file'] = $cvPath;
        }

        $user->candidateProfile()->updateOrCreate(
            ['user_id' => $user->id],
            $profileData
        );

        return back()->with('success', 'Cập nhật hồ sơ thành công!');
    }
}
