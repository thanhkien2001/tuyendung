@extends('layouts.app')

@section('title', $job->title . ' — Admin')

@section('content')
<div class="page-header">
    <div class="page-header-inner">
        <div style="display:flex;align-items:center;gap:12px">
            <a href="{{ route('admin.jobs.index') }}" style="color:var(--text-muted);text-decoration:none;font-size:14px">← Tin tuyển dụng</a>
            <span style="color:var(--border)">/</span>
            <div class="page-title">Chi tiết tin đăng</div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container">
        <div style="display:grid;grid-template-columns:1fr 300px;gap:24px">
            <div>
                <div class="card" style="margin-bottom:20px">
                    <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:16px">
                        <div>
                            <h1 style="font-family:'Sora',sans-serif;font-size:22px;font-weight:700;color:var(--primary);margin-bottom:6px">{{ $job->title }}</h1>
                            <div style="font-size:15px;color:var(--text-muted)">{{ $job->company->companyProfile?->company_name ?? $job->company->name }}</div>
                        </div>
                        <span class="status status-{{ $job->status }}">{{ match($job->status) { 'pending' => 'Chờ duyệt', 'approved' => 'Đã duyệt', 'rejected' => 'Từ chối', 'closed' => 'Đã đóng', default => $job->status } }}</span>
                    </div>

                    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;padding:14px;background:var(--surface-2);border-radius:var(--radius-sm);margin-bottom:16px">
                        <div>
                            <div style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.06em;color:var(--text-muted);margin-bottom:4px">Loại</div>
                            <div style="font-size:14px;font-weight:500">{{ $job->job_type_label }}</div>
                        </div>
                        <div>
                            <div style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.06em;color:var(--text-muted);margin-bottom:4px">Địa điểm</div>
                            <div style="font-size:14px;font-weight:500">{{ $job->location }}</div>
                        </div>
                        <div>
                            <div style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.06em;color:var(--text-muted);margin-bottom:4px">Lương</div>
                            <div style="font-size:14px;font-weight:600;color:var(--success)">{{ $job->salary_range }}</div>
                        </div>
                    </div>

                    <h2 style="font-size:15px;font-weight:700;margin-bottom:10px">Mô tả công việc</h2>
                    <div style="font-size:14px;line-height:1.8;white-space:pre-line;color:var(--text)">{{ $job->description }}</div>

                    @if($job->requirements)
                    <hr class="divider">
                    <h2 style="font-size:15px;font-weight:700;margin-bottom:10px">Yêu cầu</h2>
                    <div style="font-size:14px;line-height:1.8;white-space:pre-line;color:var(--text)">{{ $job->requirements }}</div>
                    @endif
                </div>
            </div>

            <div>
                @if($job->status === 'pending')
                <div class="card" style="margin-bottom:16px">
                    <div style="font-size:15px;font-weight:700;margin-bottom:16px">Quyết định duyệt</div>
                    <form method="POST" action="{{ route('admin.jobs.approve', $job) }}" style="margin-bottom:10px">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn btn-success" style="width:100%">✅ Duyệt & Công khai</button>
                    </form>
                    <form method="POST" action="{{ route('admin.jobs.reject', $job) }}">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn btn-danger" style="width:100%">❌ Từ chối tin này</button>
                    </form>
                </div>
                @endif

                <div class="card">
                    <div style="font-size:14px;font-weight:600;margin-bottom:12px">Thông tin doanh nghiệp</div>
                    <div style="font-size:13px;color:var(--text-muted);margin-bottom:4px">Tên công ty</div>
                    <div style="font-size:14px;font-weight:500;margin-bottom:10px">{{ $job->company->companyProfile?->company_name ?? $job->company->name }}</div>
                    <div style="font-size:13px;color:var(--text-muted);margin-bottom:4px">Email</div>
                    <div style="font-size:14px;margin-bottom:10px">{{ $job->company->email }}</div>
                    <div style="font-size:13px;color:var(--text-muted);margin-bottom:4px">Hồ sơ đã nhận</div>
                    <div style="font-size:20px;font-weight:700;color:var(--primary)">{{ $job->applications->count() }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection