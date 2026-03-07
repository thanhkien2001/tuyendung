@extends('layouts.app')

@section('title', 'Dashboard Doanh nghiệp')

@section('content')
<div class="page-header">
    <div class="page-header-inner">
        <div style="display:flex;align-items:center;justify-content:space-between">
            <div>
                <div class="page-title">{{ $profile?->company_name ?? $user->name }}</div>
                <div class="page-subtitle">Quản lý tin tuyển dụng và thương hiệu</div>
            </div>
            <div style="display:flex;gap:12px;">
                <a href="{{ route('company.profile.edit') }}" class="btn btn-outline" style="border-color: var(--accent); color: var(--accent);"><i class="fas fa-building" style="margin-right: 8px;"></i> Cập nhật Thương hiệu</a>
                <a href="{{ route('company.jobs.create') }}" class="btn btn-primary">+ Đăng tin mới</a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container">
        {{-- Stats --}}
        <div class="grid grid-4" style="margin-bottom:24px">
            <div class="stat-box accent-border">
                <div class="stat-label">Tổng tin đăng</div>
                <div class="stat-value">{{ $totalJobs }}</div>
            </div>
            <div class="stat-box success-border">
                <div class="stat-label">Đang hoạt động</div>
                <div class="stat-value">{{ $activeJobs }}</div>
            </div>
            <div class="stat-box warning-border">
                <div class="stat-label">Chờ duyệt</div>
                <div class="stat-value">{{ $pendingJobs }}</div>
            </div>
            <div class="stat-box info-border">
                <div class="stat-label">Tổng hồ sơ</div>
                <div class="stat-value">{{ $totalApplications }}</div>
            </div>
        </div>

        {{-- Recent jobs --}}
        <div class="card">
            <div class="card-header">
                <div class="card-title">Tin tuyển dụng gần đây</div>
                <a href="{{ route('company.jobs.index') }}" class="btn btn-outline btn-sm">Quản lý tất cả →</a>
            </div>
            @if($recentJobs->isEmpty())
            <div class="empty-state" style="padding:32px">
                <div class="empty-state-icon">📋</div>
                <h3>Chưa có tin tuyển dụng</h3>
                <p>Bắt đầu đăng tin để tìm ứng viên phù hợp</p>
                <a href="{{ route('company.jobs.create') }}" class="btn btn-primary btn-sm" style="margin-top:12px">Đăng tin ngay</a>
            </div>
            @else
            <div class="table-wrap" style="border:none;box-shadow:none">
                <table>
                    <thead>
                        <tr>
                            <th>Vị trí tuyển dụng</th>
                            <th>Loại</th>
                            <th>Trạng thái</th>
                            <th>Hồ sơ</th>
                            <th>Ngày đăng</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentJobs as $job)
                        <tr>
                            <td>
                                <div style="font-weight:600;font-size:14px">{{ $job->title }}</div>
                                <div style="font-size:12px;color:var(--text-muted)"><i class="fa-solid fa-location-dot"></i> {{ $job->location }}</div>
                            </td>
                            <td><span class="tag">{{ $job->job_type_label }}</span></td>
                            <td>
                                <span class="status status-{{ $job->status }}">
                                    {{ match($job->status) { 'pending' => 'Chờ duyệt', 'approved' => 'Đang đăng', 'rejected' => 'Bị từ chối', 'closed' => 'Đã đóng', default => $job->status } }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('company.applications.index', $job) }}" style="font-weight:600;color:var(--accent);text-decoration:none">
                                    {{ $job->applications->count() }} hồ sơ
                                </a>
                            </td>
                            <td style="font-size:13px;color:var(--text-muted)">{{ $job->created_at->format('d/m/Y') }}</td>
                            <td>
                                <a href="{{ route('company.jobs.edit', $job) }}" class="btn btn-ghost btn-sm">Sửa</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection