@extends('layouts.app')

@section('title', 'Tìm việc làm')

@push('styles')
<style>
    .jobs-layout {
        display: grid;
        grid-template-columns: 260px 1fr;
        gap: 24px;
        align-items: start;
    }

    .filter-sidebar {
        position: sticky;
        top: 80px;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 20px;
    }

    .filter-title {
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 16px;
        color: var(--text);
    }

    .filter-section {
        margin-bottom: 20px;
    }

    .filter-section-label {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .08em;
        color: var(--text-muted);
        margin-bottom: 8px;
    }

    .filter-search-input {
        width: 100%;
        padding: 9px 13px;
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        font-size: 14px;
        font-family: inherit;
        outline: none;
        transition: border-color .15s;
    }

    .filter-search-input:focus {
        border-color: var(--accent);
    }

    .radio-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .radio-item {
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
    }

    .radio-item input {
        accent-color: var(--accent);
    }

    .radio-item label {
        font-size: 13px;
        color: var(--text-muted);
        cursor: pointer;
    }

    .jobs-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
    }

    .jobs-count {
        font-size: 14px;
        color: var(--text-muted);
    }

    .jobs-count strong {
        color: var(--text);
    }

    .jobs-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .job-list-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 20px;
        display: flex;
        gap: 16px;
        align-items: flex-start;
        transition: all .2s;
    }

    .job-list-card:hover {
        border-color: var(--accent);
        box-shadow: var(--shadow-md);
    }

    .job-list-body {
        flex: 1;
        min-width: 0;
    }

    .job-list-title {
        font-size: 16px;
        font-weight: 600;
        color: var(--text);
        margin-bottom: 4px;
    }

    .job-list-title a {
        text-decoration: none;
        color: inherit;
    }

    .job-list-title a:hover {
        color: var(--accent);
    }

    .job-list-company {
        font-size: 13px;
        color: var(--text-muted);
        margin-bottom: 10px;
    }

    .job-list-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 12px;
    }

    .job-list-meta span {
        font-size: 13px;
        color: var(--text-muted);
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .job-list-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="page-header-inner">
        <div class="page-title">Việc làm</div>
        <div class="page-subtitle">Khám phá các cơ hội nghề nghiệp phù hợp với bạn</div>
    </div>
</div>

<div class="page-body">
    <div class="container">
        <div class="jobs-layout">
            {{-- Filter sidebar --}}
            <aside class="filter-sidebar">
                <div class="filter-title">Bộ lọc</div>
                <form method="GET" action="{{ route('jobs.index') }}" id="filterForm">
                    <div class="filter-section">
                        <div class="filter-section-label">Từ khóa</div>
                        <input type="text" name="keyword" class="filter-search-input" placeholder="Vị trí, kỹ năng..." value="{{ request('keyword') }}">
                    </div>
                    <div class="filter-section">
                        <div class="filter-section-label">Địa điểm</div>
                        <input type="text" name="location" class="filter-search-input" placeholder="Hà Nội, TP.HCM..." value="{{ request('location') }}">
                    </div>
                    <div class="filter-section">
                        <div class="filter-section-label">Loại công việc</div>
                        <div class="radio-group">
                            <label class="radio-item">
                                <input type="radio" name="job_type" value="" {{ !request('job_type') ? 'checked' : '' }}>
                                <label>Tất cả</label>
                            </label>
                            @foreach(['full-time' => 'Toàn thời gian', 'part-time' => 'Bán thời gian', 'internship' => 'Thực tập', 'freelance' => 'Freelance'] as $val => $label)
                            <label class="radio-item">
                                <input type="radio" name="job_type" value="{{ $val }}" {{ request('job_type') === $val ? 'checked' : '' }}>
                                <label>{{ $label }}</label>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%">Áp dụng</button>
                    @if(request()->hasAny(['keyword', 'location', 'job_type']))
                    <a href="{{ route('jobs.index') }}" class="btn btn-ghost" style="width:100%;margin-top:8px;justify-content:center">Xóa bộ lọc</a>
                    @endif
                </form>
            </aside>

            {{-- Job list --}}
            <div>
                <div class="jobs-header">
                    <div class="jobs-count">Tìm thấy <strong>{{ $jobs->total() }}</strong> việc làm</div>
                </div>

                @if($jobs->isEmpty())
                <div class="card">
                    <div class="empty-state">
                        <div class="empty-state-icon">🔍</div>
                        <h3>Không tìm thấy kết quả</h3>
                        <p>Thử thay đổi từ khóa hoặc bộ lọc khác</p>
                    </div>
                </div>
                @else
                <div class="jobs-list">
                    @foreach($jobs as $job)
                    <div class="job-list-card">
                        <div class="company-logo" style="width:52px;height:52px;font-size:20px">
                            @if($job->company->companyProfile?->logo)
                            <img src="{{ Storage::url($job->company->companyProfile->logo) }}" alt="">
                            @else
                            {{ strtoupper(substr($job->company->companyProfile?->company_name ?? $job->company->name, 0, 1)) }}
                            @endif
                        </div>
                        <div class="job-list-body">
                            <div class="job-list-title">
                                <a href="{{ route('jobs.show', $job) }}">{{ $job->title }}</a>
                            </div>
                            <div class="job-list-company">{{ $job->company->companyProfile?->company_name ?? $job->company->name }}</div>
                            <div class="job-list-meta">
                                <span><i class="fa-solid fa-location-dot"></i> {{ $job->location }}</span>
                                <span><i class="fa-solid fa-briefcase"></i> {{ $job->job_type_label }}</span>
                                @if($job->deadline)
                                <span><i class="fa-regular fa-calendar-days"></i> {{ $job->deadline->format('d/m/Y') }}</span>
                                @endif
                            </div>
                            <div class="job-tags">
                                @foreach(array_slice($job->skills_required_array, 0, 4) as $skill)
                                <span class="tag">{{ $skill }}</span>
                                @endforeach
                            </div>
                            <div class="job-list-footer" style="margin-top:14px">
                                <span class="job-salary">{{ $job->salary_range }}</span>
                                <a href="{{ route('jobs.show', $job) }}" class="btn btn-sm btn-outline">Xem chi tiết →</a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                @if($jobs->hasPages())
                <div class="pagination-container" style="margin-top:20px;">
                    {{ $jobs->links() }}
                </div>
                @endif
                @endif
            </div>
        </div>
    </div>
</div>
@endsection