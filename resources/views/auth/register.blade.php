@extends('layouts.app')

@section('title', 'Đăng ký tài khoản')

@push('styles')
<style>
    .auth-wrap {
        min-height: calc(100vh - 60px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 24px;
    }

    .auth-box {
        width: 100%;
        max-width: 480px;
    }

    .auth-logo {
        text-align: center;
        margin-bottom: 32px;
    }

    .auth-logo a {
        font-family: 'Sora', sans-serif;
        font-size: 24px;
        font-weight: 700;
        color: var(--primary);
        text-decoration: none;
    }

    .auth-logo a span {
        color: var(--accent);
    }

    .auth-logo p {
        font-size: 14px;
        color: var(--text-muted);
        margin-top: 6px;
    }

    .auth-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 32px;
        box-shadow: var(--shadow-md);
    }

    .auth-title {
        font-family: 'Sora', sans-serif;
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .auth-subtitle {
        font-size: 14px;
        color: var(--text-muted);
        margin-bottom: 28px;
    }

    .auth-footer {
        text-align: center;
        margin-top: 20px;
        font-size: 14px;
        color: var(--text-muted);
    }

    .auth-footer a {
        color: var(--accent);
        font-weight: 500;
        text-decoration: none;
    }

    .role-picker {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-bottom: 24px;
    }

    .role-option input {
        display: none;
    }

    .role-label {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        padding: 16px;
        border: 1.5px solid var(--border);
        border-radius: var(--radius);
        cursor: pointer;
        transition: all .15s;
        text-align: center;
    }

    .role-label:hover {
        border-color: var(--text-muted);
    }

    .role-option input:checked+.role-label {
        border-color: var(--accent);
        background: rgba(233, 69, 96, .04);
    }

    .role-icon {
        font-size: 28px;
    }

    .role-name {
        font-size: 14px;
        font-weight: 600;
        color: var(--text);
    }

    .role-desc {
        font-size: 12px;
        color: var(--text-muted);
    }
</style>
@endpush

@section('content')
<div class="auth-wrap">
    <div class="auth-box">
        <div class="auth-logo">
            <a href="{{ route('home') }}">Tuyen<span>Dung</span></a>
            <p>Cổng nghề nghiệp thông minh</p>
        </div>

        <div class="auth-card">
            <div class="auth-title">Tạo tài khoản</div>
            <div class="auth-subtitle">Chọn loại tài khoản phù hợp với bạn</div>

            @if($errors->any())
            <div class="alert alert-danger">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <circle cx="8" cy="8" r="7" stroke="currentColor" stroke-width="1.5" />
                    <path d="M8 5v4M8 11v.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                </svg>
                <div>
                    @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
            @endif

            <form method="POST" action="{{ route('register') }}" id="registerForm">
                @csrf

                {{-- Role picker --}}
                <div class="role-picker">
                    <label class="role-option">
                        <input type="radio" name="role" value="candidate" {{ old('role', 'candidate') === 'candidate' ? 'checked' : '' }} required>
                        <div class="role-label">
                            <span class="role-icon">🎓</span>
                            <span class="role-name">Ứng viên</span>
                            <span class="role-desc">Tìm việc làm phù hợp</span>
                        </div>
                    </label>
                    <label class="role-option">
                        <input type="radio" name="role" value="company" {{ old('role') === 'company' ? 'checked' : '' }}>
                        <div class="role-label">
                            <span class="role-icon">🏢</span>
                            <span class="role-name">Doanh nghiệp</span>
                            <span class="role-desc">Đăng tin, tìm ứng viên</span>
                        </div>
                    </label>
                </div>

                <div class="form-group">
                    <label class="form-label">Họ và tên <span class="required">*</span></label>
                    <input type="text" name="name" class="form-control" placeholder="Nguyễn Văn A" value="{{ old('name') }}" required>
                </div>

                <div id="companyNameGroup" style="display:none">
                    <div class="form-group">
                        <label class="form-label">Tên công ty <span class="required">*</span></label>
                        <input type="text" name="company_name" class="form-control" placeholder="Công ty TNHH ABC" value="{{ old('company_name') }}">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Email <span class="required">*</span></label>
                    <input type="email" name="email" class="form-control" placeholder="ban@example.com" value="{{ old('email') }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Mật khẩu <span class="required">*</span></label>
                    <input type="password" name="password" class="form-control" placeholder="Tối thiểu 8 ký tự" required>
                </div>

                <div class="form-group" style="margin-bottom:24px">
                    <label class="form-label">Xác nhận mật khẩu <span class="required">*</span></label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Nhập lại mật khẩu" required>
                </div>

                <button type="submit" class="btn btn-primary btn-lg" style="width:100%">Tạo tài khoản</button>
            </form>
        </div>

        <div class="auth-footer">
            Đã có tài khoản? <a href="{{ route('login') }}">Đăng nhập</a>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const roleInputs = document.querySelectorAll('input[name="role"]');
    const companyGroup = document.getElementById('companyNameGroup');
    const companyInput = companyGroup.querySelector('input');

    function toggleCompany() {
        const isCompany = document.querySelector('input[name="role"]:checked')?.value === 'company';
        companyGroup.style.display = isCompany ? 'block' : 'none';
        companyInput.required = isCompany;
    }

    roleInputs.forEach(r => r.addEventListener('change', toggleCompany));
    toggleCompany();
</script>
@endpush
@endsection