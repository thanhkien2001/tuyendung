@extends('layouts.app')

@section('title', 'Dashboard Ứng viên')

@push('styles')
<style>
    .ai-section-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
    }

    .ai-label {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 12px;
        background: linear-gradient(135deg, rgba(233, 69, 96, .12), rgba(124, 58, 237, .12));
        border: 1px solid rgba(124, 58, 237, .25);
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        color: #7c3aed;
        letter-spacing: .03em;
    }

    .ai-card-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
    }

    .application-row {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 14px 0;
        border-bottom: 1px solid var(--border);
    }

    .application-row:last-child {
        border-bottom: none;
    }

    .app-job-title {
        font-size: 14px;
        font-weight: 600;
        color: var(--text);
    }

    .app-job-title a {
        text-decoration: none;
        color: inherit;
    }

    .app-job-title a:hover {
        color: var(--accent);
    }

    .app-company {
        font-size: 12px;
        color: var(--text-muted);
        margin-top: 2px;
    }

    .profile-completion {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 20px;
    }

    .progress-bar {
        width: 100%;
        height: 6px;
        background: var(--surface-3);
        border-radius: 3px;
        overflow: hidden;
        margin: 8px 0;
    }

    .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, var(--accent), #f97316);
        border-radius: 3px;
        transition: width .6s ease;
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="page-header-inner">
        <div style="display:flex;align-items:center;justify-content:space-between">
            <div>
                <div class="page-title">Xin chào, {{ Str::limit($user->name, 20) }} 👋</div>
                <div class="page-subtitle">Quản lý hồ sơ và theo dõi ứng tuyển của bạn</div>
            </div>
            <a href="{{ route('candidate.profile.edit') }}" class="btn btn-outline">Cập nhật hồ sơ</a>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container">
        {{-- Stats row --}}
        <div class="grid grid-3" style="margin-bottom:24px">
            <div class="stat-box accent-border">
                <div class="stat-label">Đã ứng tuyển</div>
                <div class="stat-value">{{ $applications->count() }}</div>
                <div class="stat-desc">vị trí</div>
            </div>
            <div class="stat-box success-border">
                <div class="stat-label">Được chấp nhận</div>
                <div class="stat-value">{{ $applications->where('status','accepted')->count() }}</div>
                <div class="stat-desc">hồ sơ</div>
            </div>
            <div class="stat-box info-border">
                <div class="stat-label">Đang xem xét</div>
                <div class="stat-value">{{ $applications->where('status','reviewing')->count() }}</div>
                <div class="stat-desc">hồ sơ</div>
            </div>
        </div>

        <div class="grid" style="grid-template-columns:1fr 320px;gap:24px">
            {{-- Main column --}}
            <div>
                {{-- AI Suggestions --}}
                <div class="card" style="margin-bottom:20px">
                    <div class="ai-section-header">
                        <div class="card-title" style="margin:0">Gợi ý việc làm</div>
                        @if($aiAvailable)
                        <div class="ai-label">✦ Gemini AI</div>
                        @else
                        <div style="display:inline-flex;align-items:center;gap:5px;padding:4px 12px;background:var(--surface-3);border:1px solid var(--border);border-radius:20px;font-size:12px;font-weight:500;color:var(--text-muted)">⚡ Gợi ý theo kỹ năng</div>
                        @endif
                    </div>

                    @if(empty($aiSuggestions))
                    @if(!$profile || empty($profile->skills))
                    <div style="padding:32px;text-align:center;background:var(--surface-2);border-radius:var(--radius-sm)">
                        <div style="font-size:32px;margin-bottom:12px;opacity:.5">🤖</div>
                        <div style="font-size:14px;font-weight:600;color:var(--text);margin-bottom:6px">AI chưa có dữ liệu để phân tích</div>
                        <p style="font-size:13px;color:var(--text-muted);margin-bottom:16px">Điền kỹ năng vào hồ sơ để AI gợi ý việc làm phù hợp nhất</p>
                        <a href="{{ route('candidate.profile.edit') }}" class="btn btn-primary btn-sm">Cập nhật kỹ năng →</a>
                    </div>
                    @else
                    <div style="padding:32px;text-align:center">
                        <div style="font-size:13px;color:var(--text-muted)">Chưa có việc làm phù hợp trong hệ thống</div>
                    </div>
                    @endif
                    @else
                    <div class="ai-card-grid">
                        @foreach($aiSuggestions as $suggestion)
                        <div class="ai-card">
                            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:10px">
                                <div>
                                    <div style="font-size:14px;font-weight:600;color:var(--text);margin-bottom:2px">
                                        <a href="{{ route('jobs.show', $suggestion['job']) }}" style="text-decoration:none;color:inherit" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='inherit'">
                                            {{ $suggestion['job']->title }}
                                        </a>
                                    </div>
                                    <div style="font-size:12px;color:var(--text-muted)">
                                        {{ $suggestion['job']->company->companyProfile?->company_name ?? $suggestion['job']->company->name }}
                                    </div>
                                </div>
                                <div class="ai-score">{{ $suggestion['score'] }}%</div>
                            </div>
                            <div class="score-bar">
                                <div class="score-fill" data-score="{{ $suggestion['score'] }}" style="width:0%"></div>
                            </div>
                            <div class="ai-reason">{{ $suggestion['reason'] }}</div>
                            <div style="display:flex;align-items:center;justify-content:space-between;margin-top:12px">
                                <span class="tag">{{ $suggestion['job']->location }}</span>
                                <a href="{{ route('jobs.show', $suggestion['job']) }}" class="btn btn-sm btn-outline">Xem →</a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>

                {{-- Applications --}}
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Lịch sử ứng tuyển</div>
                        <span style="font-size:13px;color:var(--text-muted)">{{ $applications->count() }} hồ sơ</span>
                    </div>
                    @if($applications->isEmpty())
                    <div class="empty-state" style="padding:32px">
                        <div class="empty-state-icon">📄</div>
                        <h3>Chưa có hồ sơ nào</h3>
                        <p>Bắt đầu tìm kiếm và ứng tuyển việc làm</p>
                        <a href="{{ route('jobs.index') }}" class="btn btn-primary btn-sm" style="margin-top:12px">Tìm việc →</a>
                    </div>
                    @else
                    @foreach($applications as $app)
                    <div class="application-row">
                        <div class="company-logo" style="width:40px;height:40px;font-size:15px;flex-shrink:0">
                            {{ strtoupper(substr($app->job->company->companyProfile?->company_name ?? $app->job->company->name, 0, 1)) }}
                        </div>
                        <div style="flex:1;min-width:0">
                            <div class="app-job-title">
                                <a href="{{ route('jobs.show', $app->job) }}">{{ $app->job->title }}</a>
                            </div>
                            <div class="app-company">{{ $app->job->company->companyProfile?->company_name ?? $app->job->company->name }}</div>
                        </div>
                        <div style="text-align:right;flex-shrink:0">
                            <span class="status status-{{ $app->status }}">{{ $app->status_label }}</span>
                            <div style="font-size:11px;color:var(--text-muted);margin-top:4px">{{ $app->created_at->diffForHumans() }}</div>
                        </div>
                    </div>
                    @endforeach
                    @endif
                </div>
            </div>

            {{-- Right sidebar --}}
            <div>
                {{-- Profile completion --}}
                <div class="profile-completion" style="margin-bottom:16px">
                    <div style="font-size:14px;font-weight:600;margin-bottom:12px">Hồ sơ của bạn</div>
                    @php
                    $completedFields = 0;
                    $totalFields = 6;
                    if($profile) {
                    if($profile->title) $completedFields++;
                    if($profile->summary) $completedFields++;
                    if($profile->skills) $completedFields++;
                    if($profile->education) $completedFields++;
                    if($profile->experience_years) $completedFields++;
                    if($profile->cv_file) $completedFields++;
                    }
                    $percent = $totalFields > 0 ? round($completedFields / $totalFields * 100) : 0;
                    @endphp
                    <div style="display:flex;justify-content:space-between;align-items:center">
                        <span style="font-size:12px;color:var(--text-muted)">Mức độ hoàn thiện</span>
                        <span style="font-size:14px;font-weight:700;color:{{ $percent >= 80 ? 'var(--success)' : 'var(--accent)' }}">{{ $percent }}%</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width:{{ $percent }}%"></div>
                    </div>
                    <div style="font-size:12px;color:var(--text-muted);margin-bottom:14px">{{ $completedFields }}/{{ $totalFields }} mục đã điền</div>
                    <a href="{{ route('candidate.profile.edit') }}" class="btn btn-outline btn-sm" style="width:100%;justify-content:center">Chỉnh sửa hồ sơ</a>
                </div>

                {{-- Latest jobs --}}
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Việc làm mới</div>
                    </div>
                    @foreach($latestJobs as $lj)
                    <a href="{{ route('jobs.show', $lj) }}" style="display:block;padding:10px 0;border-bottom:1px solid var(--border);text-decoration:none" onmouseover="this.style.opacity='.8'" onmouseout="this.style.opacity='1'">
                        <div style="font-size:13px;font-weight:600;color:var(--text)">{{ $lj->title }}</div>
                        <div style="font-size:12px;color:var(--text-muted);margin-top:2px">{{ $lj->company->companyProfile?->company_name ?? $lj->company->name }} · {{ $lj->location }}</div>
                    </a>
                    @endforeach
                    <a href="{{ route('jobs.index') }}" style="display:block;padding-top:12px;font-size:13px;color:var(--accent);text-decoration:none;font-weight:500">Xem tất cả →</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection