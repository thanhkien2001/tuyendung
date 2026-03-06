@extends('layouts.app')

@section('title', 'Trang chủ')

@push('styles')
<style>
    .hero {
        background: var(--primary);
        padding: 72px 0 80px;
        position: relative;
        overflow: hidden;
    }

    .hero::before {
        content: '';
        position: absolute;
        top: -40%;
        right: -10%;
        width: 600px;
        height: 600px;
        background: radial-gradient(circle, rgba(233, 69, 96, .15) 0%, transparent 70%);
        pointer-events: none;
    }

    .hero-inner {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 24px;
    }

    .hero-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 12px;
        background: rgba(233, 69, 96, .15);
        border: 1px solid rgba(233, 69, 96, .3);
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
        color: var(--accent);
        margin-bottom: 20px;
    }

    .hero-tag::before {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: var(--accent);
        animation: pulse 1.5s infinite;
    }

    @keyframes pulse {

        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: .4;
        }
    }

    .hero h1 {
        font-family: 'Sora', sans-serif;
        font-size: 48px;
        font-weight: 700;
        color: #fff;
        line-height: 1.15;
        margin-bottom: 16px;
        max-width: 580px;
    }

    .hero h1 em {
        color: var(--accent);
        font-style: normal;
    }

    .hero-desc {
        font-size: 16px;
        color: rgba(255, 255, 255, .65);
        max-width: 480px;
        line-height: 1.7;
        margin-bottom: 32px;
    }

    .hero-search {
        display: flex;
        gap: 0;
        max-width: 540px;
        background: #fff;
        border-radius: var(--radius);
        overflow: hidden;
        box-shadow: 0 8px 32px rgba(0, 0, 0, .2);
    }

    .hero-search input {
        flex: 1;
        border: none;
        outline: none;
        padding: 14px 20px;
        font-size: 15px;
        font-family: inherit;
        color: var(--text);
        background: transparent;
    }

    .hero-search input::placeholder {
        color: var(--text-light);
    }

    .hero-search button {
        background: var(--accent);
        border: none;
        color: #fff;
        padding: 0 24px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        font-family: inherit;
        transition: background .15s;
    }

    .hero-search button:hover {
        background: #c73350;
    }

    .hero-stats {
        display: flex;
        gap: 32px;
        margin-top: 36px;
        padding-top: 36px;
        border-top: 1px solid rgba(255, 255, 255, .08);
    }

    .hero-stat-value {
        font-family: 'Sora', sans-serif;
        font-size: 24px;
        font-weight: 700;
        color: #fff;
    }

    .hero-stat-label {
        font-size: 13px;
        color: rgba(255, 255, 255, .5);
        margin-top: 2px;
    }

    /* Section */
    .section {
        padding: 56px 0;
    }

    .section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 28px;
    }

    .section-title {
        font-family: 'Sora', sans-serif;
        font-size: 22px;
        font-weight: 700;
        color: var(--primary);
    }

    .section-title span {
        color: var(--accent);
    }

    .section-subtitle {
        font-size: 14px;
        color: var(--text-muted);
        margin-top: 4px;
    }

    /* How it works */
    .how-it-works {
        background: var(--surface);
        border-top: 1px solid var(--border);
        border-bottom: 1px solid var(--border);
        padding: 56px 0;
    }

    .step-card {
        text-align: center;
        padding: 28px 20px;
        position: relative;
    }

    .step-number {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: rgba(233, 69, 96, .08);
        border: 1px solid rgba(233, 69, 96, .2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Sora', sans-serif;
        font-size: 16px;
        font-weight: 700;
        color: var(--accent);
        margin: 0 auto 16px;
    }

    .step-title {
        font-size: 15px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .step-desc {
        font-size: 13px;
        color: var(--text-muted);
        line-height: 1.6;
    }

    /* AI badge */
    .ai-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 10px;
        background: linear-gradient(135deg, rgba(233, 69, 96, .1), rgba(124, 58, 237, .1));
        border: 1px solid rgba(124, 58, 237, .2);
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        color: #7c3aed;
        letter-spacing: .03em;
    }
</style>
@endpush

@section('content')
{{-- Hero --}}
<section class="hero">
    <div class="hero-inner">
        <div class="hero-tag">AI-powered matching</div>
        <h1>Tìm việc <em>thông minh</em><br>với sự hỗ trợ của AI</h1>
        <p class="hero-desc">Hệ thống phân tích kỹ năng của bạn và đề xuất công việc phù hợp nhất — nhanh hơn, chính xác hơn.</p>

        <form action="{{ route('jobs.index') }}" method="GET" class="hero-search">
            <input type="text" name="keyword" placeholder="Tìm kiếm vị trí, kỹ năng, công ty..." value="{{ request('keyword') }}">
            <button type="submit">Tìm kiếm</button>
        </form>

        <div class="hero-stats">
            <div>
                <div class="hero-stat-value">{{ number_format($stats['total_jobs']) }}</div>
                <div class="hero-stat-label">Việc làm đang tuyển</div>
            </div>
            <div>
                <div class="hero-stat-value">{{ number_format($stats['total_companies']) }}</div>
                <div class="hero-stat-label">Doanh nghiệp</div>
            </div>
            <div>
                <div class="hero-stat-value">{{ number_format($stats['total_candidates']) }}</div>
                <div class="hero-stat-label">Ứng viên đăng ký</div>
            </div>
        </div>
    </div>
</section>

{{-- How it works --}}
<section class="how-it-works">
    <div class="container">
        <div class="section-header">
            <div>
                <div class="section-title">Cách hoạt động</div>
                <div class="section-subtitle">3 bước đơn giản để tìm việc phù hợp</div>
            </div>
            <span class="ai-badge">✦ Gemini AI</span>
        </div>
        <div class="grid grid-3">
            <div class="step-card">
                <div class="step-number">1</div>
                <div class="step-title">Tạo hồ sơ</div>
                <div class="step-desc">Điền thông tin kỹ năng, kinh nghiệm và mong muốn nghề nghiệp của bạn</div>
            </div>
            <div class="step-card">
                <div class="step-number">2</div>
                <div class="step-title">AI phân tích</div>
                <div class="step-desc">Gemini AI đọc hồ sơ và chấm điểm phù hợp với từng vị trí tuyển dụng</div>
            </div>
            <div class="step-card">
                <div class="step-number">3</div>
                <div class="step-title">Ứng tuyển ngay</div>
                <div class="step-desc">Xem danh sách gợi ý và gửi hồ sơ chỉ với một nút bấm</div>
            </div>
        </div>
    </div>
</section>

{{-- Featured Jobs --}}
<section class="section">
    <div class="container">
        <div class="section-header">
            <div>
                <div class="section-title">Việc làm <span>nổi bật</span></div>
                <div class="section-subtitle">Cập nhật mới nhất từ các doanh nghiệp</div>
            </div>
            <a href="{{ route('jobs.index') }}" class="btn btn-outline btn-sm">Xem tất cả →</a>
        </div>

        @if($featuredJobs->isEmpty())
        <div class="empty-state">
            <div class="empty-state-icon">📋</div>
            <h3>Chưa có tin tuyển dụng</h3>
            <p>Hãy quay lại sau!</p>
        </div>
        @else
        <div class="grid grid-3">
            @foreach($featuredJobs as $job)
            <div class="job-card">
                <div class="job-card-header">
                    <div class="company-logo">
                        @if($job->company->companyProfile?->logo)
                        <img src="{{ Storage::url($job->company->companyProfile->logo) }}" alt="">
                        @else
                        {{ strtoupper(substr($job->company->companyProfile?->company_name ?? $job->company->name, 0, 1)) }}
                        @endif
                    </div>
                    <div style="flex:1;min-width:0">
                        <div class="job-title"><a href="{{ route('jobs.show', $job) }}">{{ $job->title }}</a></div>
                        <div class="job-company">{{ $job->company->companyProfile?->company_name ?? $job->company->name }}</div>
                    </div>
                </div>
                <div class="job-tags">
                    <span class="tag">{{ $job->location }}</span>
                    <span class="tag accent">{{ $job->job_type_label }}</span>
                    @if($job->deadline)
                    <span class="tag">HSD: {{ $job->deadline->format('d/m/Y') }}</span>
                    @endif
                </div>
                <div class="job-footer">
                    <span class="job-salary">{{ $job->salary_range }}</span>
                    <a href="{{ route('jobs.show', $job) }}" class="btn btn-sm btn-outline">Xem →</a>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</section>
@endsection