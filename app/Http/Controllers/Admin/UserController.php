<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', '!=', 'admin');

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->with(['candidateProfile', 'companyProfile'])->latest()->paginate(20)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function toggleActive(User $user)
    {
        if ($user->role === 'admin') {
            abort(403, 'Không thể thay đổi trạng thái admin.');
        }

        $user->update(['is_active' => !$user->is_active]);

        $action = $user->is_active ? 'kích hoạt' : 'khóa';
        return back()->with('success', "Đã {$action} tài khoản {$user->name}.");
    }
}
