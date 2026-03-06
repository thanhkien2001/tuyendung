@extends('layouts.app')

@section('title', 'Admin Dashboard')

@push('styles')
<style>
    .admin-stat {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .admin-stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .admin-stat-value {
        font-family: 'Sora', sans-serif;
        font-size: 24px;
        font-weight: 700;
        color: var(--primary);
    }

    .admin-stat-label {
        font-size: 12px;
        color: var(--text-muted);
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="page-header-inner">
        <div class="page-title">Bảng điều khiển Admin</div>
        <div class="page-subtitle">Tổng quan hệ thống TuyenDung.vn</div>
    </div>
</div>

<div class="page-body">
    <div class="container">
        {{-- Stats grid --}}
        <div class="grid grid-3" style="margin-bottom:24px">
            <div class="admin-stat">
                <div class="admin-stat-icon" style="background:rgba(233,69,96,.1)">🎓</div>
                <div>
                    <div class="admin-stat-value">{{ number_format($stats['total_candidates']) }}</div>
                    <div class="admin-stat-label">Ứng viên đăng ký</div>
                </div>
            </div>
            <div class="admin-stat">
                <div class="admin-stat-icon" style="background:rgba(8,145,178,.1)">🏢</div>
                <div>
                    <div class="admin-stat-value">{{ number_format($stats['total_companies']) }}</div>
                    <div class="admin-stat-label">Doanh nghiệp</div>
                </div>
            </div>
            <div class="admin-stat">
                <div class="admin-stat-icon" style="background:rgba(22,163,74,.1)">✅</div>
                <div>
                    <div class="admin-stat-value">{{ number_format($stats['accepted_applications']) }}</div>
                    <div class="admin-stat-label">Hồ sơ được duyệt</div>
                </div>
            </div>
            <div class="admin-stat">
                <div class="admin-stat-icon" style="background:rgba(217,119,6,.1)">⏳</div>
                <div>
                    <div class="admin-stat-value">{{ number_format($stats['pending_jobs']) }}</div>
                    <div class="admin-stat-label">Tin chờ duyệt</div>
                </div>
            </div>
            <div class="admin-stat">
                <div class="admin-stat-icon" style="background:rgba(124,58,237,.1)">📋</div>
                <div>
                    <div class="admin-stat-value">{{ number_format($stats['total_jobs']) }}</div>
                    <div class="admin-stat-label">Tổng tin đăng</div>
                </div>
            </div>
            <div class="admin-stat">
                <div class="admin-stat-icon" style="background:rgba(233,69,96,.1)">📄</div>
                <div>
                    <div class="admin-stat-value">{{ number_format($stats['total_applications']) }}</div>
                    <div class="admin-stat-label">Tổng hồ sơ ứng tuyển</div>
                </div>
            </div>
        </div>

        <div class="grid grid-2">
            {{-- Pending jobs requiring attention --}}
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Tin đang chờ duyệt</div>
                    @if($stats['pending_jobs'] > 0)
                    <span class="tag warning">{{ $stats['pending_jobs'] }} cần duyệt</span>
                    @endif
                </div>
                @if($pendingJobs->isEmpty())
                <div class="empty-state" style="padding:32px">
                    <div class="empty-state-icon">✅</div>
                    <h3>Không có tin chờ duyệt</h3>
                    <p>Tất cả đã được xử lý</p>
                </div>
                @else
                @foreach($pendingJobs as $job)
                <div style="display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid var(--border)">
                    <div style="flex:1;min-width:0">
                        <div style="font-size:14px;font-weight:600;margin-bottom:2px">{{ $job->title }}</div>
                        <div style="font-size:12px;color:var(--text-muted)">{{ $job->company->companyProfile?->company_name ?? $job->company->name }} · {{ $job->created_at->diffForHumans() }}</div>
                    </div>
                    <div style="display:flex;gap:6px;flex-shrink:0">
                        <form method="POST" action="{{ route('admin.jobs.approve', $job) }}">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-success btn-sm">Duyệt</button>
                        </form>
                        <form method="POST" action="{{ route('admin.jobs.reject', $job) }}">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-danger btn-sm">Từ chối</button>
                        </form>
                    </div>
                </div>
                @endforeach
                <a href="{{ route('admin.jobs.index') }}" style="display:block;padding-top:12px;font-size:13px;color:var(--accent);text-decoration:none;font-weight:500">Xem tất cả →</a>
                @endif
            </div>

            {{-- Recent users --}}
            <div class="card">
                <div class="card-header">
                    <div class="card-title">Người dùng mới đăng ký</div>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline btn-sm">Quản lý →</a>
                </div>
                @foreach($recentUsers as $u)
                <div style="display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid var(--border)">
                    <div class="avatar">{{ strtoupper(substr($u->name, 0, 1)) }}</div>
                    <div style="flex:1;min-width:0">
                        <div style="font-size:14px;font-weight:500">{{ $u->name }}</div>
                        <div style="font-size:12px;color:var(--text-muted)">{{ $u->email }}</div>
                    </div>
                    <div style="text-align:right">
                        <span class="tag {{ $u->role === 'candidate' ? '' : 'accent' }}">{{ $u->role === 'candidate' ? 'Ứng viên' : 'Doanh nghiệp' }}</span>
                        <div style="font-size:11px;color:var(--text-muted);margin-top:4px">{{ $u->created_at->diffForHumans() }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection