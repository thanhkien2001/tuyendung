<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\CandidateProfile;
use App\Models\CompanyProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function showForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'role' => ['required', 'in:candidate,company'],
            'company_name' => ['required_if:role,company', 'nullable', 'string', 'max:255'],
        ], [
            'required' => ':attribute là bắt buộc',
            'email.unique' => 'Email này đã được đăng ký',
            'password.confirmed' => 'Mật khẩu xác nhận không khớp',
            'company_name.required_if' => 'Tên công ty là bắt buộc',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        if ($request->role === 'candidate') {
            CandidateProfile::create(['user_id' => $user->id]);
        } elseif ($request->role === 'company') {
            CompanyProfile::create([
                'user_id' => $user->id,
                'company_name' => $request->company_name,
            ]);
        }

        Auth::login($user);

        return redirect()->route($request->role === 'company' ? 'company.dashboard' : 'candidate.dashboard')
            ->with('success', 'Đăng ký thành công! Chào mừng bạn đến với TuyenDung.');
    }
}
