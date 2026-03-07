@extends('layouts.app')

@section('title', 'Hồ sơ Thương hiệu')

@section('content')
<div class="page-header">
    <div class="page-header-inner">
        <div style="display:flex;align-items:center;gap:12px">
            <a href="{{ route('company.dashboard') }}" style="color:var(--text-muted);text-decoration:none;font-size:14px">← Dashboard</a>
            <span style="color:var(--border)">/</span>
            <div class="page-title">Hồ sơ Thương hiệu Nhà tuyển dụng</div>
        </div>
        <div class="page-subtitle">Xây dựng hình ảnh chuyên nghiệp giúp thu hút ứng viên tài năng.</div>
    </div>
</div>

<div class="page-body">
    <div class="container">
        <form action="{{ route('company.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            @if(session('success'))
            <div class="alert alert-success" style="margin-bottom: 24px;">{{ session('success') }}</div>
            @endif

            @if($errors->any())
            <div class="alert alert-danger" style="margin-bottom: 24px;">
                @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
                @endforeach
            </div>
            @endif

            <div style="display:grid;grid-template-columns:1fr 300px;gap:24px">
                {{-- Cột trái --}}
                <div>
                    {{-- Thông tin cơ bản --}}
                    <div class="card" style="margin-bottom:24px">
                        <div class="card-header">
                            <div class="card-title">1. Thông tin cơ bản</div>
                        </div>
                        <div class="grid grid-2">
                            <div class="form-group">
                                <label class="form-label">Tên công ty <span style="color:var(--danger)">*</span></label>
                                <input type="text" name="company_name" class="form-control" value="{{ old('company_name', $profile?->company_name) }}" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Lĩnh vực hoạt động</label>
                                <input type="text" name="industry" class="form-control" value="{{ old('industry', $profile?->industry) }}" placeholder="VD: Công nghệ thông tin, F&B...">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Mã số thuế / Website</label>
                                <input type="url" name="website" class="form-control" value="{{ old('website', $profile?->website) }}" placeholder="https://...">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Quy mô nhân sự</label>
                                <select name="company_size" class="form-control">
                                    <option value="">Chọn quy mô...</option>
                                    <option value="1-50" {{ old('company_size', $profile?->company_size) == '1-50' ? 'selected' : '' }}>1 - 50 nhân viên</option>
                                    <option value="51-150" {{ old('company_size', $profile?->company_size) == '51-150' ? 'selected' : '' }}>51 - 150 nhân viên</option>
                                    <option value="150-500" {{ old('company_size', $profile?->company_size) == '150-500' ? 'selected' : '' }}>150 - 500 nhân viên</option>
                                    <option value="500+" {{ old('company_size', $profile?->company_size) == '500+' ? 'selected' : '' }}>Hơn 500 nhân viên</option>
                                </select>
                            </div>
                        </div>
                        <div class="grid grid-2" style="margin-bottom:0">
                            <div class="form-group" style="margin-bottom:0">
                                <label class="form-label">Số điện thoại liên hệ</label>
                                <input type="text" name="phone" class="form-control" value="{{ old('phone', $profile?->phone) }}">
                            </div>
                            <div class="form-group" style="margin-bottom:0">
                                <label class="form-label">Địa chỉ trụ sở chính</label>
                                <input type="text" name="address" class="form-control" value="{{ old('address', $profile?->address) }}">
                            </div>
                        </div>
                    </div>

                    {{-- Giới thiệu & Văn hóa --}}
                    <div class="card" style="margin-bottom:24px">
                        <div class="card-header">
                            <div class="card-title">2. Giới thiệu & Văn hóa doanh nghiệp</div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Giới thiệu tổng quan <span style="color:var(--danger)">*</span></label>
                            <textarea name="description" class="form-control" rows="5" required placeholder="Công ty chúng tôi là...">{{ old('description', $profile?->description) }}</textarea>
                            <div class="form-hint">Mô tả ngắn gọn về lịch sử, sứ mệnh và mục tiêu phát triển.</div>
                        </div>
                        <div class="form-group" style="margin-bottom:0">
                            <label class="form-label">Văn hóa & Đãi ngộ</label>
                            <textarea name="culture_description" class="form-control" rows="4" placeholder="Môi trường làm việc trẻ trung... Cung cấp Macbook... Lương tháng 13...">{{ old('culture_description', $profile?->culture_description) }}</textarea>
                        </div>
                    </div>

                    {{-- Nhúng Video --}}
                    <div class="card" style="margin-bottom:24px">
                        <div class="card-header">
                            <div class="card-title">3. Đa phương tiện</div>
                        </div>
                        <div class="form-group" style="margin-bottom:0">
                            <label class="form-label"><i class="fab fa-youtube" style="color:#ef4444"></i> Video giới thiệu (YouTube/Vimeo View)</label>
                            <input type="url" name="video_link" class="form-control" value="{{ old('video_link', $profile?->video_link) }}" placeholder="https://www.youtube.com/watch?v=...">
                            <div class="form-hint">Thêm một video tổng quan về công ty giúp ứng viên có cái nhìn chân thực hơn.</div>
                        </div>
                    </div>

                    <div style="text-align: right">
                        <button type="submit" class="btn btn-primary btn-lg">Lưu Hồ Sơ Thương Hiệu</button>
                    </div>
                </div>

                {{-- Cột phải Hình ảnh --}}
                <div>
                    <div class="card" style="margin-bottom:24px">
                        <div class="card-header">
                            <div class="card-title">Logo & Banner</div>
                        </div>

                        {{-- Logo --}}
                        <div class="form-group">
                            <label class="form-label">Logo công ty</label>
                            <div style="margin-bottom:12px;width:100px;height:100px;border-radius:12px;border:1px solid var(--border);display:flex;align-items:center;justify-content:center;background:var(--surface-2);overflow:hidden">
                                @if($profile?->logo)
                                <img src="{{ Storage::url($profile->logo) }}" style="width:100%;height:100%;object-fit:cover">
                                @else
                                <span style="color:var(--text-muted);font-size:12px;text-align:center">1:1<br>Tỉ lệ vuông</span>
                                @endif
                            </div>
                            <input type="file" name="logo" class="form-control" accept="image/*">
                        </div>

                        {{-- Banner --}}
                        <div class="form-group" style="margin-bottom:0">
                            <label class="form-label">Banner trang Profile</label>
                            <div style="margin-bottom:12px;width:100%;height:120px;border-radius:8px;border:1px solid var(--border);display:flex;align-items:center;justify-content:center;background:var(--surface-2);overflow:hidden">
                                @if($profile?->banner)
                                <img src="{{ Storage::url($profile->banner) }}" style="width:100%;height:100%;object-fit:cover">
                                @else
                                <span style="color:var(--text-muted);font-size:12px">Khuyến nghị: 1920x400px</span>
                                @endif
                            </div>
                            <input type="file" name="banner" class="form-control" accept="image/*">
                        </div>
                    </div>

                    {{-- Thư viện ảnh --}}
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">Thư viện ảnh Văn phòng</div>
                        </div>
                        <div class="form-group" style="margin-bottom:0">
                            <label class="form-label">Tải lên nhiều ảnh (Slider)</label>
                            <input type="file" name="gallery[]" class="form-control" accept="image/*" multiple>
                            <div class="form-hint">Giữ phím Ctrl/Cmd để chọn nhiều ảnh. Môi trường làm việc, sự kiện team building...</div>
                        </div>

                        @if($profile?->gallery && count($profile->gallery) > 0)
                        <div style="margin-top:16px;display:grid;grid-template-columns:1fr 1fr;gap:8px">
                            @foreach($profile->gallery as $galFile)
                            <div style="border-radius:6px;overflow:hidden;border:1px solid var(--border);height:80px">
                                <img src="{{ Storage::url($galFile) }}" style="width:100%;height:100%;object-fit:cover">
                            </div>
                            @endforeach
                        </div>
                        <div style="font-size:12px;color:var(--text-muted);margin-top:8px">Bạn đang có {{ count($profile->gallery) }} ảnh trong thư viện. Tải lên mới sẽ ghi đè ảnh cũ.</div>
                        @endif
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection