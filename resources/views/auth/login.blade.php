@extends('layouts.app')

@section('title', 'Đăng nhập')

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
        max-width: 420px;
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

    .auth-footer a:hover {
        text-decoration: underline;
    }

    .checkbox-row {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .checkbox-row input {
        accent-color: var(--accent);
    }

    .checkbox-row label {
        font-size: 13px;
        color: var(--text-muted);
        cursor: pointer;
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
            <div class="auth-title">Đăng nhập</div>
            <div class="auth-subtitle">Chào mừng trở lại!</div>

            @if($errors->any())
            <div class="alert alert-danger">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <circle cx="8" cy="8" r="7" stroke="currentColor" stroke-width="1.5" />
                    <path d="M8 5v4M8 11v.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                </svg>
                {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="ban@example.com" value="{{ old('email') }}" autocomplete="email" required>
                </div>
                <div class="form-group">
                    <label class="form-label" style="display:flex;justify-content:space-between">
                        Mật khẩu
                    </label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" autocomplete="current-password" required>
                </div>
                <div class="form-group" style="margin-bottom:24px">
                    <label class="checkbox-row">
                        <input type="checkbox" name="remember">
                        <span>Ghi nhớ đăng nhập</span>
                    </label>
                </div>
                <button type="submit" class="btn btn-primary btn-lg" style="width:100%">Đăng nhập</button>
            </form>
        </div>

        <div class="auth-footer">
            Chưa có tài khoản? <a href="{{ route('register') }}">Đăng ký ngay</a>
        </div>
    </div>
</div>
@endsection