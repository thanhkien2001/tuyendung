@extends('layouts.app')

@section('title', 'TuyenDung.vn — Nền tảng kết nối việc làm thông minh')

@push('styles')
<style>
    .welcome-page {
        overflow-x: hidden;
    }

    /* Hero Section */
    .hero-section {
        padding: 40px 0 80px;
        background: radial-gradient(circle at 10% 20%, rgba(59, 130, 246, 0.05) 0%, transparent 50%),
            radial-gradient(circle at 90% 80%, rgba(59, 130, 246, 0.03) 0%, transparent 50%);
    }

    .hero-container {
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 32px;
        display: grid;
        grid-template-columns: 1.1fr 0.9fr;
        gap: 60px;
        align-items: center;
    }

    .badge-new {
        display: inline-block;
        padding: 8px 16px;
        background: var(--accent-soft);
        color: var(--accent);
        border-radius: 100px;
        font-weight: 700;
        font-size: 13px;
        margin-bottom: 24px;
        border: 1px solid rgba(59, 130, 246, 0.2);
    }

    .hero-title {
        font-size: 64px;
        font-weight: 800;
        line-height: 1.1;
        color: var(--primary);
        margin-bottom: 24px;
        letter-spacing: -2px;
    }

    .hero-title span {
        background: var(--gradient-accent);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .hero-subtitle {
        font-size: 19px;
        color: var(--text-muted);
        line-height: 1.6;
        margin-bottom: 40px;
        max-width: 540px;
    }

    .search-box {
        background: #fff;
        padding: 12px;
        border-radius: 20px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.08);
        display: flex;
        gap: 12px;
        margin-bottom: 48px;
        border: 1px solid var(--border);
    }

    .search-input {
        flex: 1;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 0 16px;
        border-right: 1px solid var(--border);
    }

    .location-input {
        border-right: none;
    }

    .search-input i {
        color: var(--accent);
    }

    .search-input input {
        width: 100%;
        border: none;
        outline: none;
        font-size: 15px;
        font-family: inherit;
        background: transparent;
    }

    .hero-stats {
        display: flex;
        gap: 48px;
    }

    .stat-item strong {
        display: block;
        font-size: 24px;
        color: var(--primary);
        font-weight: 800;
    }

    .stat-item span {
        font-size: 14px;
        color: var(--text-muted);
    }

    .hero-image {
        position: relative;
    }

    .hero-image img {
        width: 100%;
        border-radius: 32px;
        box-shadow: var(--shadow-lg);
        animation: float 6s ease-in-out infinite;
    }

    @keyframes float {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-20px);
        }
    }

    .glass-card {
        position: absolute;
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(8px);
        padding: 16px 20px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        gap: 12px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.7);
    }

    .card-1 {
        top: 20%;
        left: -40px;
    }

    .card-2 {
        bottom: 10%;
        right: -20px;
    }

    .glass-card i {
        font-size: 24px;
    }

    .card-1 i {
        color: var(--success);
    }

    .card-2 i {
        color: var(--accent);
    }

    .glass-card span {
        display: block;
        font-size: 12px;
        color: var(--text-muted);
    }

    .glass-card strong {
        font-size: 15px;
        color: var(--primary);
    }

    /* How it Works Section */
    .how-it-works-section {
        padding: 60px 0;
        background: var(--surface);
    }

    .section-header-compact {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        margin-bottom: 40px;
        border-bottom: 1px solid var(--border);
        padding-bottom: 20px;
    }

    .ai-badge-gemini {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 18px;
        background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
        color: #fff;
        border-radius: 100px;
        font-weight: 700;
        font-size: 13px;
        box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
    }

    .steps-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 40px;
        position: relative;
    }

    .step-card-premium {
        background: #fff;
        padding: 30px 24px;
        border-radius: 24px;
        border: 1px solid var(--border);
        position: relative;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        z-index: 1;
    }

    .step-card-premium:hover {
        border-color: var(--accent);
        transform: translateY(-10px);
        box-shadow: var(--shadow-lg);
    }

    .step-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 30px;
    }

    .step-num {
        font-family: 'Sora', sans-serif;
        font-size: 48px;
        font-weight: 800;
        color: var(--surface-3);
        line-height: 1;
        letter-spacing: -2px;
        transition: color 0.3s;
    }

    .step-card-premium:hover .step-num {
        color: var(--accent-hover);
        opacity: 0.15;
    }

    .step-icon-bg {
        width: 56px;
        height: 56px;
        background: var(--surface-2);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary);
        font-size: 20px;
        transition: all 0.3s;
    }

    .step-card-premium:hover .step-icon-bg {
        background: var(--gradient-accent);
        color: #fff;
        transform: rotate(-10deg);
    }

    .step-body h3 {
        font-size: 22px;
        font-weight: 800;
        margin-bottom: 12px;
        color: var(--primary);
    }

    .step-body p {
        font-size: 15px;
        color: var(--text-muted);
        line-height: 1.6;
    }

    .step-arrow {
        position: absolute;
        right: -30px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--border);
        font-size: 24px;
        z-index: 0;
    }

    /* Features Section */
    .features-section {
        padding: 60px 0;
        background: #fff;
        border-top: 1px solid var(--border);
    }

    .section-header-centered {
        text-align: center;
        max-width: 700px;
        margin: 0 auto 40px;
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 32px;
    }

    .feature-card {
        padding: 30px;
        border-radius: 24px;
        background: var(--surface-2);
        transition: all 0.3s;
        border: 1px solid transparent;
    }

    .feature-card:hover {
        border-color: var(--accent);
        transform: translateY(-8px);
        background: #fff;
        box-shadow: var(--shadow-md);
    }

    .feature-icon {
        width: 60px;
        height: 60px;
        background: var(--gradient-accent);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 24px;
        margin-bottom: 24px;
    }

    /* Jobs Section */
    .jobs-section {
        padding: 60px 0;
        background: var(--surface-2);
    }

    .section-header-flex {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        margin-bottom: 48px;
    }

    /* Featured Companies */
    .companies-section {
        padding: 60px 0;
        background: var(--surface);
    }

    .companies-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 30px;
        margin-top: 40px;
    }

    .company-logo-card {
        padding: 30px;
        background: var(--surface-2);
        border-radius: 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        transition: all 0.3s;
        border: 1px solid transparent;
        text-decoration: none;
    }

    .company-logo-card:hover {
        background: #fff;
        border-color: var(--accent);
        transform: translateY(-5px);
        box-shadow: var(--shadow-md);
    }

    .company-logo-card img {
        max-width: 80px;
        height: 80px;
        object-fit: contain;
        margin-bottom: 12px;
        filter: grayscale(1);
        transition: filter 0.3s;
    }

    .company-logo-card:hover img {
        filter: grayscale(0);
    }

    .company-logo-card strong {
        font-size: 15px;
        color: var(--primary);
        display: block;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        width: 100%;
    }

    /* Redesigned CTA Section */
    .cta-modern {
        padding: 60px 0 80px;
        background: var(--surface-2);
    }

    .cta-card {
        background: var(--gradient-primary);
        border-radius: 40px;
        padding: 60px 40px;
        display: grid;
        grid-template-columns: 1.2fr 0.8fr;
        gap: 60px;
        align-items: center;
        color: #fff;
        position: relative;
        overflow: hidden;
    }

    .cta-card::after {
        content: '';
        position: absolute;
        top: -100px;
        right: -100px;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.05) 0%, transparent 70%);
        pointer-events: none;
    }

    .cta-text h2 {
        font-size: 48px;
        font-weight: 800;
        margin-bottom: 24px;
        line-height: 1.2;
    }

    .cta-text h2 span {
        background: var(--gradient-accent);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .cta-text p {
        font-size: 18px;
        opacity: 0.8;
        margin-bottom: 32px;
    }

    .cta-features {
        display: flex;
        flex-direction: column;
        gap: 16px;
        margin-bottom: 40px;
    }

    .cta-feature-item {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 16px;
    }

    .cta-feature-item i {
        color: #10b981;
        font-size: 18px;
    }

    .cta-action-btns {
        display: flex;
        gap: 20px;
    }

    .cta-visual {
        position: relative;
        display: flex;
        justify-content: center;
    }

    .cta-stats-box {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        padding: 30px;
        border-radius: 24px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        width: 100%;
        max-width: 320px;
        text-align: center;
    }

    .cta-stat-circle strong {
        font-size: 44px;
        color: var(--accent);
        display: block;
        margin-bottom: 4px;
    }

    @media (max-width: 1024px) {

        .hero-container,
        .steps-grid,
        .features-grid,
        .cta-card {
            grid-template-columns: 1fr;
            text-align: center;
        }

        .hero-content,
        .cta-text {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .hero-title,
        .cta-text h2 {
            font-size: 48px;
        }

        .step-arrow,
        .cta-visual {
            display: none;
        }

        .cta-action-btns {
            justify-content: center;
            flex-direction: column;
            width: 100%;
        }

        .cta-features {
            align-items: center;
        }
    }
</style>
@endpush

@section('content')
<div class="welcome-page">
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-container">
            <div class="hero-content">
                <div class="badge-new">✨ Mới: Tích hợp AI chấm điểm hồ sơ</div>
                <h1 class="hero-title">Tìm việc <span>thông minh</span><br>Bứt phá sự nghiệp</h1>
                <p class="hero-subtitle">Hệ thống phân tích kỹ năng của bạn và đề xuất công việc phù hợp nhất — nhanh hơn, chính xác hơn với hỗ trợ từ Gemini AI.</p>

                <form action="{{ route('jobs.index') }}" method="GET" class="search-box">
                    <div class="search-input">
                        <i class="fas fa-search"></i>
                        <input type="text" name="keyword" placeholder="Vị trí tuyển dụng, kỹ năng..." value="{{ request('keyword') }}">
                    </div>
                    <div class="search-input location-input">
                        <i class="fas fa-map-marker-alt"></i>
                        <input type="text" name="location" placeholder="Địa điểm (Toàn quốc)">
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg">Tìm kiếm ngay</button>
                </form>

                <div class="hero-stats">
                    <div class="stat-item">
                        <strong>{{ number_format($stats['total_jobs']) }}+</strong>
                        <span>Việc làm mới</span>
                    </div>
                    <div class="stat-item">
                        <strong>{{ number_format($stats['total_companies']) }}+</strong>
                        <span>Công ty lớn</span>
                    </div>
                    <div class="stat-item">
                        <strong>{{ number_format($stats['total_candidates']) }}+</strong>
                        <span>Ứng viên đăng ký</span>
                    </div>
                </div>
            </div>
            <div class="hero-image">
                <img src="{{ asset('images/hero.png') }}" alt="Hero Image">
                <div class="glass-card card-1">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <span>CV Matching</span>
                        <strong>Match 98%</strong>
                    </div>
                </div>
                <div class="glass-card card-2">
                    <i class="fas fa-paper-plane"></i>
                    <div>
                        <span>Gửi ứng tuyển</span>
                        <strong>Thành công!</strong>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How it Works Section -->
    <section class="how-it-works-section">
        <div class="container">
            <div class="section-header-compact">
                <div class="header-left">
                    <h2 class="section-title">Cách hoạt động</h2>
                    <p class="section-subtitle">3 bước đơn giản để tìm việc phù hợp</p>
                </div>
                <div class="header-right">
                    <span class="ai-badge-gemini">✦ Gemini AI Powered</span>
                </div>
            </div>

            <div class="steps-grid">
                <div class="step-card-premium">
                    <div class="step-header">
                        <div class="step-num">01</div>
                        <div class="step-icon-bg"><i class="fas fa-user-edit"></i></div>
                    </div>
                    <div class="step-body">
                        <h3>Tạo hồ sơ</h3>
                        <p>Điền thông tin kỹ năng, kinh nghiệm và mong muốn nghề nghiệp của bạn chỉ trong vài phút.</p>
                    </div>
                    <div class="step-arrow"><i class="fas fa-chevron-right"></i></div>
                </div>
                <div class="step-card-premium">
                    <div class="step-header">
                        <div class="step-num">02</div>
                        <div class="step-icon-bg"><i class="fas fa-microchip"></i></div>
                    </div>
                    <div class="step-body">
                        <h3>AI phân tích</h3>
                        <p>Gemini AI đọc hồ sơ và chấm điểm phù hợp với từng vị trí tuyển dụng dựa trên hàng nghìn tiêu chuẩn.</p>
                    </div>
                    <div class="step-arrow"><i class="fas fa-chevron-right"></i></div>
                </div>
                <div class="step-card-premium">
                    <div class="step-header">
                        <div class="step-num">03</div>
                        <div class="step-icon-bg"><i class="fas fa-paper-plane"></i></div>
                    </div>
                    <div class="step-body">
                        <h3>Ứng tuyển ngay</h3>
                        <p>Xem danh sách gợi ý việc làm "điểm cao" nhất và gửi hồ sơ chỉ với một nút bấm duy nhất.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <div class="section-header-centered">
                <h2 class="section-title">Tại sao chọn TuyenDung.vn?</h2>
                <p class="section-subtitle">Chúng tôi cung cấp các công cụ hiện đại nhất để hành trình tìm việc của bạn trở nên dễ dàng.</p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-brain"></i></div>
                    <h3>AI Phân tích CV</h3>
                    <p>Hệ thống AI tự động chấm điểm CV dựa trên mô tả công việc, giúp bạn biết độ phù hợp trước khi nộp.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-bolt"></i></div>
                    <h3>Ứng tuyển 1-Click</h3>
                    <p>Chỉ với một cú nhấp chuột, hồ sơ của bạn sẽ được gửi trực tiếp đến nhà tuyển dụng.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-bell"></i></div>
                    <h3>Thông báo Real-time</h3>
                    <p>Nhận ngay thông báo khi hồ sơ được xem, được chấp nhận hoặc có việc làm mới phù hợp.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Jobs Section -->
    <section class="jobs-section">
        <div class="container">
            <div class="section-header-flex">
                <div>
                    <h2 class="section-title">Việc làm <span>nổi bật</span></h2>
                    <p class="section-subtitle">Cập nhật mới nhất từ các doanh nghiệp hàng đầu</p>
                </div>
                <a href="{{ route('jobs.index') }}" class="btn btn-outline">Xem tất cả việc làm →</a>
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
                        <a href="{{ route('jobs.show', $job) }}" class="btn btn-sm btn-outline">Xem chi tiết →</a>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </section>

    <!-- Featured Companies Section -->
    @if($featuredCompanies->isNotEmpty())
    <section class="companies-section">
        <div class="container">
            <div class="section-header-compact">
                <div class="header-left">
                    <h2 class="section-title">Nhà tuyển dụng <span>hàng đầu</span></h2>
                    <p class="section-subtitle">Kết nối với những tên tuổi lớn nhất trong thị trường lao động</p>
                </div>
            </div>

            <div class="companies-grid">
                @foreach($featuredCompanies as $company)
                <a href="#" class="company-logo-card">
                    @if($company->companyProfile?->logo)
                    <img src="{{ Storage::url($company->companyProfile->logo) }}" alt="{{ $company->companyProfile->company_name }}">
                    @else
                    <div style="width: 80px; height: 80px; background: var(--surface-3); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 12px; font-weight: 800; color: var(--text-muted); font-size: 24px;">
                        {{ strtoupper(substr($company->companyProfile?->company_name ?? $company->name, 0, 1)) }}
                    </div>
                    @endif
                    <strong>{{ $company->companyProfile?->company_name ?? $company->name }}</strong>
                    <span style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">{{ $company->jobListings()->count() }} tin đang tuyển</span>
                </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Redesigned CTA Section -->
    <section class="cta-modern">
        <div class="container">
            <div class="cta-card">
                <div class="cta-text">
                    <div class="badge-new" style="background: rgba(255,255,255,0.1); color: #fff; border: 1px solid rgba(255,255,255,0.2);">🚀 Ứng tuyển ngay hôm nay</div>
                    <h2>Bắt đầu xây dựng <br>sự nghiệp <span>bứt phá</span></h2>
                    <p>Hãy để AI của chúng tôi đồng hành cùng bạn trên hành trình tìm kiếm công việc mơ ước.</p>

                    <div class="cta-features">
                        <div class="cta-feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Phân tích hồ sơ miễn phí bằng AI</span>
                        </div>
                        <div class="cta-feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Kết nối trực tiếp với 10,000+ Nhà tuyển dụng</span>
                        </div>
                        <div class="cta-feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Nhận thông tin tuyển dụng 24/7</span>
                        </div>
                    </div>

                    <div class="cta-action-btns">
                        <a href="{{ route('register') }}" class="btn btn-primary btn-lg" style="background: white; color: var(--primary); font-weight: 800; padding: 15px 35px;">Đăng ký Ứng viên</a>
                        <a href="{{ route('register', ['type' => 'company']) }}" class="btn btn-outline btn-lg" style="color: white; border-color: white; padding: 15px 35px;">Dành cho Nhà tuyển dụng</a>
                    </div>
                </div>

                <div class="cta-visual">
                    <div class="cta-stats-box">
                        <div class="cta-stat-circle">
                            <strong>{{ number_format($stats['total_jobs']) }}+</strong>
                            <span style="color: rgba(255,255,255,0.6); font-size: 14px;">Việc làm đang mở</span>
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; text-align: left;">
                            <div>
                                <div style="font-size: 20px; font-weight: 800;">100%</div>
                                <div style="color: rgba(255,255,255,0.6); font-size: 12px;">Miễn phí</div>
                            </div>
                            <div>
                                <div style="font-size: 20px; font-weight: 800;">24/7</div>
                                <div style="color: rgba(255,255,255,0.6); font-size: 12px;">Hỗ trợ AI</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection