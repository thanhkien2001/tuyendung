@extends('layouts.app')

@section('title', 'TuyenDung.vn — Nền tảng kết nối việc làm thông minh')

@section('content')
<div class="welcome-page">
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-container">
            <div class="hero-content">
                <div class="badge-new">✨ Mới: Tích hợp AI chấm điểm hồ sơ</div>
                <h1 class="hero-title">Kết nối tương lai <br><span>Sự nghiệp</span> bứt phá</h1>
                <p class="hero-subtitle">Tìm kiếm hàng nghìn cơ hội việc làm từ các công ty hàng đầu. Ứng tuyển nhanh chóng, nhận phản hồi tức thì với sự hỗ trợ của AI.</p>

                <form action="{{ route('jobs.index') }}" method="GET" class="search-box">
                    <div class="search-input">
                        <i class="fas fa-search"></i>
                        <input type="text" name="keyword" placeholder="Vị trí tuyển dụng, kỹ năng...">
                    </div>
                    <div class="search-input location-input">
                        <i class="fas fa-map-marker-alt"></i>
                        <input type="text" name="location" placeholder="Địa điểm (Toàn quốc)">
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg">Tìm kiếm ngay</button>
                </form>

                <div class="hero-stats">
                    <div class="stat-item">
                        <strong>5,000+</strong>
                        <span>Việc làm mới</span>
                    </div>
                    <div class="stat-item">
                        <strong>1,200+</strong>
                        <span>Công ty lớn</span>
                    </div>
                    <div class="stat-item">
                        <strong>24/7</strong>
                        <span>Hỗ trợ AI</span>
                    </div>
                </div>
            </div>
            <div class="hero-image">
                <img src="/home/kienpro214/.gemini/antigravity/brain/1280f829-8bee-4282-b35d-92980b8f16b8/tuyendung_hero_modern_v2_1772790402566.png" alt="Hero Image">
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
            <div class="section-header">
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

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="cta-container">
            <div class="cta-content">
                <h2>Bắt đầu xây dựng sự nghiệp ngay hôm nay</h2>
                <p>Tham gia cùng hàng nghìn ứng viên và doanh nghiệp đang kết nối mỗi ngày.</p>
                <div class="cta-btns">
                    <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Đăng ký ứng viên</a>
                    <a href="{{ route('register', ['type' => 'company']) }}" class="btn btn-outline btn-lg" style="color:white; border-color: white;">Dành cho doanh nghiệp</a>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
    .welcome-page {
        overflow-x: hidden;
    }

    /* How it Works Section */
    .how-it-works-section {
        padding: 50px 0 80px;
        background: var(--surface);
    }

    .section-header-compact {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        margin-bottom: 50px;
        border-bottom: 1px solid var(--border);
        padding-bottom: 24px;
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
        padding: 40px 32px;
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

    @media (max-width: 1024px) {
        .steps-grid {
            grid-template-columns: 1fr;
            gap: 24px;
        }

        .step-arrow {
            display: none;
        }

        .section-header-compact {
            flex-direction: column;
            align-items: flex-start;
            gap: 20px;
        }
    }

    /* Hero Section */
    .hero-section {
        padding: 60px 0 100px;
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

    /* Features Section */
    .features-section {
        padding: 100px 0;
        background: #fff;
    }

    .container {
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 32px;
    }

    .section-header {
        text-align: center;
        max-width: 700px;
        margin: 0 auto 60px;
    }

    .section-title {
        font-size: 40px;
        font-weight: 800;
        color: var(--primary);
        margin-bottom: 16px;
        letter-spacing: -1px;
    }

    .section-subtitle {
        font-size: 18px;
        color: var(--text-muted);
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 32px;
    }

    .feature-card {
        padding: 40px;
        border-radius: 24px;
        background: var(--surface-2);
        transition: all 0.3s;
        border: 1px solid transparent;
    }

    .feature-card:hover {
        background: #fff;
        box-shadow: var(--shadow-md);
        border-color: var(--border);
        transform: translateY(-8px);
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

    .feature-card h3 {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 16px;
        color: var(--primary);
    }

    .feature-card p {
        color: var(--text-muted);
        line-height: 1.6;
    }

    /* CTA Section */
    .cta-section {
        padding-bottom: 100px;
    }

    .cta-container {
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 32px;
    }

    .cta-content {
        background: var(--gradient-primary);
        border-radius: 32px;
        padding: 80px 40px;
        text-align: center;
        color: #fff;
        position: relative;
        overflow: hidden;
    }

    .cta-content::before {
        content: '';
        position: absolute;
        top: -50px;
        right: -50px;
        width: 200px;
        height: 200px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
    }

    .cta-content h2 {
        font-size: 48px;
        font-weight: 800;
        margin-bottom: 24px;
        letter-spacing: -1px;
    }

    .cta-content p {
        font-size: 20px;
        opacity: 0.8;
        margin-bottom: 40px;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }

    .cta-btns {
        display: flex;
        justify-content: center;
        gap: 16px;
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .hero-container {
            grid-template-columns: 1fr;
            text-align: center;
        }

        .hero-content {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .hero-subtitle {
            margin-left: auto;
            margin-right: auto;
        }

        .hero-title {
            font-size: 48px;
        }

        .features-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .search-box {
            flex-direction: column;
            background: transparent;
            box-shadow: none;
            padding: 0;
        }

        .search-input {
            background: #fff;
            padding: 16px;
            border-radius: 12px;
            border: 1px solid var(--border);
        }

        .hero-title {
            font-size: 36px;
        }

        .cta-btns {
            flex-direction: column;
        }
    }
</style>
@endsection