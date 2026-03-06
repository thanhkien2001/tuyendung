@extends('layouts.app')

@section('title', 'Hồ sơ ứng tuyển — ' . $job->title)

@section('content')
<div class="page-header">
    <div class="page-header-inner">
        <div style="display:flex;align-items:center;gap:12px">
            <a href="{{ route('company.jobs.index') }}" style="color:var(--text-muted);text-decoration:none;font-size:14px">← Tin tuyển dụng</a>
            <span style="color:var(--border)">/</span>
            <div class="page-title">{{ $job->title }}</div>
        </div>
        <div class="page-subtitle">{{ $applications->total() }} hồ sơ đã nộp</div>
    </div>
</div>

<div class="page-body">
    <div class="container">
        @if($applications->isEmpty())
        <div class="card">
            <div class="empty-state" style="padding:56px">
                <div class="empty-state-icon">📬</div>
                <h3>Chưa có hồ sơ nào</h3>
                <p>Ứng viên sẽ xuất hiện ở đây khi họ ứng tuyển</p>
            </div>
        </div>
        @else
        <div style="display:flex;flex-direction:column;gap:12px">
            @foreach($applications as $app)
            <div class="card" style="padding:20px">
                <div style="display:flex;gap:16px;align-items:flex-start">
                    <div class="avatar" style="width:48px;height:48px;font-size:18px;flex-shrink:0">
                        @if($app->candidate->avatar)
                        <img src="{{ Storage::url($app->candidate->avatar) }}" alt="">
                        @else
                        {{ strtoupper(substr($app->candidate->name, 0, 1)) }}
                        @endif
                    </div>
                    <div style="flex:1;min-width:0">
                        <div style="display:flex;align-items:center;gap:10px;margin-bottom:4px">
                            <span style="font-size:15px;font-weight:600">{{ $app->candidate->name }}</span>
                            <span class="status status-{{ $app->status }}">{{ $app->status_label }}</span>
                        </div>
                        <div style="font-size:13px;color:var(--text-muted)">{{ $app->candidate->email }}</div>
                        @if($app->candidate->candidateProfile?->title)
                        <div style="font-size:13px;color:var(--text-muted)">{{ $app->candidate->candidateProfile->title }}</div>
                        @endif
                        @if($app->candidate->candidateProfile?->skills)
                        <div class="job-tags" style="margin-top:8px">
                            @foreach(array_slice($app->candidate->candidateProfile->skills_array, 0, 5) as $skill)
                            <span class="tag">{{ $skill }}</span>
                            @endforeach
                        </div>
                        @endif
                        @if($app->cover_letter)
                        <div style="margin-top:10px;font-size:13px;color:var(--text-muted);line-height:1.6;background:var(--surface-2);padding:12px;border-radius:var(--radius-sm);border-left:3px solid var(--border)">
                            {{ Str::limit($app->cover_letter, 200) }}
                        </div>
                        @endif
                    </div>
                    <div style="flex-shrink:0;text-align:right">
                        <div style="font-size:12px;color:var(--text-muted);margin-bottom:10px">{{ $app->created_at->diffForHumans() }}</div>
                        <a href="{{ route('company.applications.show', $app) }}" class="btn btn-outline btn-sm">Xem chi tiết →</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @if($applications->hasPages())
        <div class="pagination">{{ $applications->links() }}</div>
        @endif
        @endif
    </div>
</div>
@endsection