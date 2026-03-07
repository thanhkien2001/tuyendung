<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CompanyProfileController extends Controller
{
    public function show($id)
    {
        $company = User::with(['companyProfile', 'jobListings' => function ($q) {
            $q->where('status', 'approved')->latest();
        }])->findOrFail($id);

        if (!$company->isCompany()) {
            abort(404);
        }

        $profile = $company->companyProfile;

        $isFollowing = false;
        if (Auth::check()) {
            /** @var \App\Models\User $user */
            $user = Auth::user();
            $isFollowing = $user->followedCompanies()->where('company_id', $company->id)->exists();
        }

        return view('company.profile.show', compact('company', 'profile', 'isFollowing'));
    }

    public function toggleFollow(Request $request, $id)
    {
        $company = User::findOrFail($id);

        if (!$company->isCompany()) {
            abort(404);
        }

        $user = Auth::user();
        /** @var \App\Models\User $user */

        if ($user->followedCompanies()->where('company_id', $company->id)->exists()) {
            $user->followedCompanies()->detach($company->id);
            return back()->with('success', 'Đã bỏ theo dõi công ty ' . ($company->companyProfile?->company_name ?? $company->name));
        } else {
            $user->followedCompanies()->attach($company->id);
            return back()->with('success', 'Đã theo dõi công ty ' . ($company->companyProfile?->company_name ?? $company->name));
        }
    }
}
