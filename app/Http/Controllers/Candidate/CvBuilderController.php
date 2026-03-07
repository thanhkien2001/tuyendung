<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CvBuilderController extends Controller
{
    public function index()
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        /** @var \App\Models\User $user */
        $profile = $user->candidateProfile()->with('projects')->first();

        // Ensure profile exists to use builder
        if (!$profile) {
            return redirect()->route('candidate.profile.edit')->withErrors('Bạn cần cập nhật hồ sơ cá nhân cơ bản trước khi tạo CV!');
        }

        return view('candidate.cv-builder.index', compact('user', 'profile'));
    }

    public function exportPdf()
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        /** @var \App\Models\User $user */
        $profile = $user->candidateProfile()->with('projects')->first();

        return view('candidate.cv-builder.export', compact('user', 'profile'));
    }
}
