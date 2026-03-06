@extends('layouts.app')

@section('title', 'Quản lý tin tuyển dụng')

@section('content')
<div class="page-header">
    <div class="page-header-inner">
        <div style="display:flex;align-items:center;justify-content:space-between">
            <div>
                <div class="page-title">Tin tuyển dụng</div>
                <div class="page-subtitle">Quản lý các tin đã đăng</div>
            </div>
            <a href="{{ route('company.jobs.create') }}" class="btn btn-primary">+ Đăng tin mới</a>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container">
        <div class="table-wrap">
            @if($jobs->isEmpty())
            <div class="empty-state" style="padding:56px">
                <div class="empty-state-icon">📋</div>
                <h3>Chưa có tin tuyển dụng</h3>
                <p>Đăng tin đầu tiên để tìm ứng viên</p>
                <a href="{{ route('company.jobs.create') }}" class="btn btn-primary btn-sm" style="margin-top:16px">Đăng tin →</a>
            </div>
            @else
            <table>
                <thead>
                    <tr>
                        <th>Vị trí</th>
                        <th>Loại</th>
                        <th>Lương</th>
                        <th>Hạn nộp</th>
                        <th>Trạng thái</th>
                        <th>Hồ sơ</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($jobs as $job)
                    <tr>
                        <td>
                            <div style="font-weight:600;font-size:14px">{{ $job->title }}</div>
                            <div style="font-size:12px;color:var(--text-muted)">{{ $job->location }}</div>
                        </td>
                        <td><span class="tag">{{ $job->job_type_label }}</span></td>
                        <td style="font-size:13px;color:var(--success);font-weight:500">{{ $job->salary_range }}</td>
                        <td style="font-size:13px;color:var(--text-muted)">
                            {{ $job->deadline ? $job->deadline->format('d/m/Y') : '—' }}
                        </td>
                        <td>
                            <span class="status status-{{ $job->status }}">
                                {{ match($job->status) { 'pending' => 'Chờ duyệt', 'approved' => 'Đang đăng', 'rejected' => 'Bị từ chối', 'closed' => 'Đã đóng', default => $job->status } }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('company.applications.index', $job) }}" style="color:var(--accent);font-weight:600;text-decoration:none;font-size:14px">
                                {{ $job->applications()->count() }}
                            </a>
                        </td>
                        <td>
                            <div style="display:flex;gap:6px;flex-wrap:nowrap">
                                <a href="{{ route('company.jobs.edit', $job) }}" class="btn btn-ghost btn-sm">Sửa</a>
                                @if($job->status === 'approved')
                                <form method="POST" action="{{ route('company.jobs.close', $job) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn-ghost btn-sm" onclick="return confirm('Đóng tin này?')">Đóng</button>
                                </form>
                                @endif
                                <form method="POST" action="{{ route('company.jobs.destroy', $job) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-ghost btn-sm" style="color:var(--danger)" onclick="return confirm('Xóa tin này?')">Xóa</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>
        @if($jobs->hasPages())
        <div class="pagination">{{ $jobs->links() }}</div>
        @endif
    </div>
</div>
@endsection