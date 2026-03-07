<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        /** @var \App\Models\User $user */
        $profile = $user->companyProfile;

        return view('company.profile.edit', compact('user', 'profile'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'industry' => 'nullable|string|max:255',
            'company_size' => 'nullable|string|max:50',
            'website' => 'nullable|url|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'description' => 'required|string',
            'culture_description' => 'nullable|string',
            'video_link' => 'nullable|url|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'gallery.*' => 'nullable|image|mimes:jpeg,png,jpg|max:3072',
        ]);

        $user = \Illuminate\Support\Facades\Auth::user();
        /** @var \App\Models\User $user */
        $profile = $user->companyProfile()
            ->firstOrCreate(['user_id' => $user->id]);

        $data = $request->except(['_token', 'logo', 'banner', 'gallery']);

        if ($request->hasFile('logo')) {
            if ($profile->logo) Storage::disk('public')->delete($profile->logo);
            $data['logo'] = $request->file('logo')->store('company_logos', 'public');
        }

        if ($request->hasFile('banner')) {
            if ($profile->banner) Storage::disk('public')->delete($profile->banner);
            $data['banner'] = $request->file('banner')->store('company_banners', 'public');
        }

        if ($request->hasFile('gallery')) {
            $galleryPaths = $profile->gallery ?? [];
            foreach ($request->file('gallery') as $file) {
                if ($file->isValid()) {
                    $galleryPaths[] = $file->store('company_gallery', 'public');
                }
            }
            $data['gallery'] = $galleryPaths;
        }

        $profile->update($data);

        return back()->with('success', 'Hồ sơ thương hiệu đã được cập nhật!');
    }
}
