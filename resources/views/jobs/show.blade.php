@extends('layouts.app')

@section('title', $job->title)

@section('content')
<div class="page-body">
    <div class="container">
        <div style="display:grid;grid-template-columns:1fr 340px;gap:24px;align-items:start">
            {{-- Main content --}}
            <div>
                {{-- Job header card --}}
                <div class="card" style="margin-bottom:20px">
                    <div style="display:flex;gap:20px;align-items:flex-start;margin-bottom:20px">
                        <div class="company-logo" style="width:64px;height:64px;font-size:24px;border-radius:14px">
                            @if($job->company->companyProfile?->logo)
                            <img src="{{ Storage::url($job->company->companyProfile->logo) }}" alt="">
                            @else
                            {{ strtoupper(substr($job->company->companyProfile?->company_name ?? $job->company->name, 0, 1)) }}
                            @endif
                        </div>
                        <div style="flex:1">
                            <h1 style="font-family:'Sora',sans-serif;font-size:22px;font-weight:700;color:var(--primary);margin-bottom:6px">{{ $job->title }}</h1>
                            <div style="font-size:15px;color:var(--text-muted);font-weight:500">{{ $job->company->companyProfile?->company_name ?? $job->company->name }}</div>
                        </div>
                    </div>

                    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;padding:16px;background:var(--surface-2);border-radius:var(--radius-sm);margin-bottom:20px">
                        <div>
                            <div style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.06em;color:var(--text-muted);margin-bottom:4px">Mức lương</div>
                            <div style="font-size:15px;font-weight:600;color:var(--success)">{{ $job->salary_range }}</div>
                        </div>
                        <div>
                            <div style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.06em;color:var(--text-muted);margin-bottom:4px">Địa điểm</div>
                            <div style="font-size:15px;font-weight:500">{{ $job->location }}</div>
                        </div>
                        <div>
                            <div style="font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.06em;color:var(--text-muted);margin-bottom:4px">Loại hình</div>
                            <div style="font-size:15px;font-weight:500">{{ $job->job_type_label }}</div>
                        </div>
                    </div>

                    <div class="job-tags">
                        @foreach($job->skills_required_array as $skill)
                        <span class="tag">{{ $skill }}</span>
                        @endforeach
                        @if($job->deadline)
                        <span class="tag warning">Hạn: {{ $job->deadline->format('d/m/Y') }}</span>
                        @endif
                    </div>
                </div>

                {{-- Description --}}
                <div class="card" style="margin-bottom:20px">
                    <h2 style="font-size:16px;font-weight:700;margin-bottom:16px;color:var(--primary)">Mô tả công việc</h2>
                    <div style="font-size:14px;line-height:1.8;color:var(--text);white-space:pre-line">{{ $job->description }}</div>

                    @if($job->requirements)
                    <hr class="divider">
                    <h2 style="font-size:16px;font-weight:700;margin-bottom:16px;color:var(--primary)">Yêu cầu</h2>
                    <div style="font-size:14px;line-height:1.8;color:var(--text);white-space:pre-line">{{ $job->requirements }}</div>
                    @endif

                    @if($job->benefits)
                    <hr class="divider">
                    <h2 style="font-size:16px;font-weight:700;margin-bottom:16px;color:var(--primary)">Quyền lợi</h2>
                    <div style="font-size:14px;line-height:1.8;color:var(--text);white-space:pre-line">{{ $job->benefits }}</div>
                    @endif
                </div>

                {{-- Related jobs --}}
                @if($relatedJobs->isNotEmpty())
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Việc làm liên quan</div>
                    </div>
                    <div style="display:flex;flex-direction:column;gap:12px">
                        @foreach($relatedJobs as $related)
                        <a href="{{ route('jobs.show', $related) }}" style="display:flex;gap:12px;align-items:center;padding:12px;border-radius:var(--radius-sm);border:1px solid var(--border);text-decoration:none;transition:all .15s" onmouseover="this.style.borderColor='var(--accent)'" onmouseout="this.style.borderColor='var(--border)'">
                            <div class="company-logo" style="width:40px;height:40px;font-size:16px;">
                                {{ strtoupper(substr($related->company->companyProfile?->company_name ?? $related->company->name, 0, 1)) }}
                            </div>
                            <div>
                                <div style="font-size:14px;font-weight:600;color:var(--text)">{{ $related->title }}</div>
                                <div style="font-size:12px;color:var(--text-muted)">{{ $related->company->companyProfile?->company_name ?? $related->company->name }} · {{ $related->location }}</div>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            {{-- Apply sidebar --}}
            <div style="position:sticky;top:80px">
                <div class="card" style="margin-bottom:16px">
                    @auth
                    @if(auth()->user()->isCandidate())
                    @if($alreadyApplied)
                    <div class="alert alert-success" style="margin-bottom:0">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <circle cx="8" cy="8" r="7" stroke="currentColor" stroke-width="1.5" />
                            <path d="M5 8l2 2 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        Bạn đã ứng tuyển vị trí này
                    </div>
                    @else
                    <h3 style="font-size:16px;font-weight:700;margin-bottom:16px">Ứng tuyển ngay</h3>
                    <form method="POST" action="{{ route('candidate.jobs.apply', $job) }}">
                        @csrf
                        <div class="form-group">
                            <label class="form-label">Thư giới thiệu (không bắt buộc)</label>
                            <textarea name="cover_letter" class="form-control" rows="4" placeholder="Giới thiệu bản thân và lý do bạn phù hợp với vị trí này..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg" style="width:100%">Nộp hồ sơ</button>
                    </form>
                    @endif
                    @else
                    <p style="font-size:14px;color:var(--text-muted);margin-bottom:16px">Đăng nhập với tư cách ứng viên để ứng tuyển vị trí này</p>
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg" style="width:100%;justify-content:center">Đăng nhập để ứng tuyển</a>
                    @endif
                    @else
                    <p style="font-size:14px;color:var(--text-muted);margin-bottom:16px">Đăng nhập để ứng tuyển vị trí này</p>
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg" style="width:100%;justify-content:center">Đăng nhập để ứng tuyển</a>
                    @endauth
                </div>

                {{-- Company info card --}}
                <div class="card">
                    <h3 style="font-size:15px;font-weight:700;margin-bottom:16px">Về công ty</h3>
                    <div style="display:flex;gap:12px;align-items:center;margin-bottom:14px">
                        <div class="company-logo" style="width:44px;height:44px;font-size:18px">
                            @if($job->company->companyProfile?->logo)
                            <img src="{{ Storage::url($job->company->companyProfile->logo) }}" alt="">
                            @else
                            {{ strtoupper(substr($job->company->companyProfile?->company_name ?? $job->company->name, 0, 1)) }}
                            @endif
                        </div>
                        <div>
                            <div style="font-size:14px;font-weight:600">{{ $job->company->companyProfile?->company_name ?? $job->company->name }}</div>
                            @if($job->company->companyProfile?->industry)
                            <div style="font-size:12px;color:var(--text-muted)">{{ $job->company->companyProfile->industry }}</div>
                            @endif
                        </div>
                    </div>
                    @if($job->company->companyProfile?->description)
                    <p style="font-size:13px;color:var(--text-muted);line-height:1.6">{{ Str::limit($job->company->companyProfile->description, 150) }}</p>
                    @endif
                    @if($job->company->companyProfile?->address)
                    <div style="margin-top:12px;font-size:13px;color:var(--text-muted)"><i class="fa-solid fa-location-dot"></i> {{ $job->company->companyProfile->address }}</div>
                    @endif
                    <div style="margin-top: 16px;">
                        <a href="{{ route('companies.show', $job->company) }}" class="btn btn-outline btn-sm" style="width: 100%; justify-content: center;">Xem hồ sơ công ty</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection