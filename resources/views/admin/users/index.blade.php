@extends('layouts.app')

@section('title', 'Quản lý người dùng')

@section('content')
<div class="page-header">
    <div class="page-header-inner">
        <div class="page-title">Quản lý người dùng</div>
        <div class="page-subtitle">Kiểm soát tài khoản ứng viên và doanh nghiệp</div>
    </div>
</div>

<div class="page-body">
    <div class="container">
        {{-- Filter --}}
        <div class="card" style="margin-bottom:20px;padding:16px 20px">
            <form method="GET" action="{{ route('admin.users.index') }}" style="display:flex;gap:10px;align-items:center">
                <input type="text" name="search" class="form-control" style="max-width:280px" placeholder="Tìm tên, email..." value="{{ request('search') }}">
                <select name="role" class="form-control" style="max-width:160px">
                    <option value="">Tất cả vai trò</option>
                    <option value="candidate" {{ request('role') === 'candidate' ? 'selected' : '' }}>Ứng viên</option>
                    <option value="company" {{ request('role') === 'company' ? 'selected' : '' }}>Doanh nghiệp</option>
                </select>
                <button type="submit" class="btn btn-primary btn-sm">Tìm</button>
                @if(request()->hasAny(['search', 'role']))
                <a href="{{ route('admin.users.index') }}" class="btn btn-ghost btn-sm">Xóa bộ lọc</a>
                @endif
            </form>
        </div>

        <div class="table-wrap">
            @if($users->isEmpty())
            <div class="empty-state" style="padding:56px">
                <div class="empty-state-icon">👥</div>
                <h3>Không tìm thấy người dùng</h3>
            </div>
            @else
            <table>
                <thead>
                    <tr>
                        <th>Người dùng</th>
                        <th>Vai trò</th>
                        <th>Thông tin thêm</th>
                        <th>Trạng thái</th>
                        <th>Ngày tạo</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $u)
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:10px">
                                <div class="avatar" style="width:36px;height:36px;flex-shrink:0">{{ strtoupper(substr($u->name, 0, 1)) }}</div>
                                <div>
                                    <div style="font-weight:600;font-size:14px">{{ $u->name }}</div>
                                    <div style="font-size:12px;color:var(--text-muted)">{{ $u->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="tag {{ $u->role === 'company' ? 'accent' : '' }}">
                                {{ $u->role === 'candidate' ? 'Ứng viên' : 'Doanh nghiệp' }}
                            </span>
                        </td>
                        <td style="font-size:13px;color:var(--text-muted)">
                            @if($u->role === 'company' && $u->companyProfile)
                            {{ $u->companyProfile->company_name }}
                            @elseif($u->role === 'candidate' && $u->candidateProfile?->title)
                            {{ $u->candidateProfile->title }}
                            @else
                            —
                            @endif
                        </td>
                        <td>
                            <span class="status {{ $u->is_active ? 'status-active' : 'status-locked' }}">
                                {{ $u->is_active ? 'Hoạt động' : 'Đã khóa' }}
                            </span>
                        </td>
                        <td style="font-size:13px;color:var(--text-muted)">{{ $u->created_at->format('d/m/Y') }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.users.toggle', $u) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-sm {{ $u->is_active ? 'btn-danger' : 'btn-success' }}" onclick="return confirm('{{ $u->is_active ? 'Khóa' : 'Kích hoạt' }} tài khoản này?')">
                                    {{ $u->is_active ? '🔒 Khóa' : '🔓 Mở' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>
        @if($users->hasPages())
        <div class="pagination">{{ $users->links() }}</div>
        @endif
    </div>
</div>
@endsection