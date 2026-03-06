@extends('layouts.app')

@section('title', 'Kiểm soát tin tuyển dụng')

@section('content')
<div class="page-header">
    <div class="page-header-inner">
        <div class="page-title">Kiểm soát tin tuyển dụng</div>
        <div class="page-subtitle">Duyệt và quản lý tất cả tin đăng trên hệ thống</div>
    </div>
</div>

<div class="page-body">
    <div class="container">
        {{-- Filter --}}
        <div class="card" style="margin-bottom:20px;padding:16px 20px">
            <form method="GET" action="{{ route('admin.jobs.index') }}" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
                <input type="text" name="search" class="form-control" style="max-width:250px" placeholder="Tìm tiêu đề..." value="{{ request('search') }}">
                <select name="status" class="form-control" style="max-width:160px">
                    <option value="" {{ !request('status') ? 'selected' : '' }}>Chờ duyệt</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Đã duyệt</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Đã từ chối</option>
                    <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Đã đóng</option>
                </select>
                <button type="submit" class="btn btn-primary btn-sm">Lọc</button>
                <a href="{{ route('admin.jobs.index') }}" class="btn btn-ghost btn-sm">Reset</a>
            </form>
        </div>

        <div class="table-wrap">
            @if($jobs->isEmpty())
            <div class="empty-state" style="padding:56px">
                <div class="empty-state-icon">📋</div>
                <h3>Không có tin nào</h3>
                <p>Không có tin tuyển dụng với trạng thái này</p>
            </div>
            @else
            <table>
                <thead>
                    <tr>
                        <th>Tin tuyển dụng</th>
                        <th>Doanh nghiệp</th>
                        <th>Loại</th>
                        <th>Trạng thái</th>
                        <th>Ngày đăng</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($jobs as $job)
                    <tr>
                        <td>
                            <div style="font-weight:600;font-size:14px">{{ $job->title }}</div>
                            <div style="font-size:12px;color:var(--text-muted)"><i class="fa-solid fa-location-dot"></i> {{ $job->location }}</div>
                            @if(!empty($job->skills_required_array))
                            <div class="job-tags" style="margin-top:6px">
                                @foreach(array_slice($job->skills_required_array, 0, 3) as $skill)
                                <span class="tag" style="font-size:11px">{{ $skill }}</span>
                                @endforeach
                            </div>
                            @endif
                        </td>
                        <td style="font-size:13px">{{ $job->company->companyProfile?->company_name ?? $job->company->name }}</td>
                        <td><span class="tag">{{ $job->job_type_label }}</span></td>
                        <td>
                            <span class="status status-{{ $job->status }}">
                                {{ match($job->status) { 'pending' => 'Chờ duyệt', 'approved' => 'Đã duyệt', 'rejected' => 'Từ chối', 'closed' => 'Đã đóng', default => $job->status } }}
                            </span>
                        </td>
                        <td style="font-size:13px;color:var(--text-muted)">{{ $job->created_at->format('d/m/Y') }}</td>
                        <td>
                            <div style="display:flex;gap:6px;align-items:center">
                                <a href="{{ route('admin.jobs.show', $job) }}" class="btn btn-ghost btn-sm">Xem</a>
                                @if($job->status === 'pending')
                                <form method="POST" action="{{ route('admin.jobs.approve', $job) }}" style="display:inline">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn-success btn-sm">Duyệt</button>
                                </form>
                                <form method="POST" action="{{ route('admin.jobs.reject', $job) }}" style="display:inline">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn-danger btn-sm">Từ chối</button>
                                </form>
                                @endif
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