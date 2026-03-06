@extends('layouts.app')

@section('title', 'Đăng tin tuyển dụng')

@section('content')
<div class="page-header">
    <div class="page-header-inner">
        <div style="display:flex;align-items:center;gap:12px">
            <a href="{{ route('company.jobs.index') }}" style="color:var(--text-muted);text-decoration:none;font-size:14px">← Quản lý tin</a>
            <span style="color:var(--border)">/</span>
            <div class="page-title">Đăng tin tuyển dụng</div>
        </div>
        <div class="page-subtitle">Tin sẽ được admin duyệt trước khi hiển thị công khai</div>
    </div>
</div>

<div class="page-body">
    <div class="container">
        <div style="max-width:760px">
            @if($errors->any())
            <div class="alert alert-danger">
                <div>@foreach($errors->all() as $err)<div>{{ $err }}</div>@endforeach</div>
            </div>
            @endif

            <form method="POST" action="{{ route('company.jobs.store') }}">
                @csrf

                <div class="card" style="margin-bottom:20px">
                    <div class="card-header">
                        <div class="card-title">Thông tin cơ bản</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tiêu đề vị trí <span class="required">*</span></label>
                        <input type="text" name="title" class="form-control" value="{{ old('title') }}" placeholder="Frontend Developer, Marketing Manager..." required>
                    </div>
                    <div class="grid grid-2">
                        <div class="form-group">
                            <label class="form-label">Loại công việc <span class="required">*</span></label>
                            <select name="job_type" class="form-control" required>
                                @foreach(['full-time' => 'Toàn thời gian', 'part-time' => 'Bán thời gian', 'internship' => 'Thực tập', 'freelance' => 'Freelance'] as $val => $label)
                                <option value="{{ $val }}" {{ old('job_type') === $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Địa điểm <span class="required">*</span></label>
                            <input type="text" name="location" class="form-control" value="{{ old('location') }}" placeholder="TP.HCM, Hà Nội, Remote..." required>
                        </div>
                    </div>
                    <div class="grid grid-2">
                        <div class="form-group" style="margin-bottom:0">
                            <label class="form-label">Lương tối thiểu (VNĐ)</label>
                            <input type="number" name="salary_min" class="form-control" value="{{ old('salary_min') }}" placeholder="8000000">
                        </div>
                        <div class="form-group" style="margin-bottom:0">
                            <label class="form-label">Lương tối đa (VNĐ)</label>
                            <input type="number" name="salary_max" class="form-control" value="{{ old('salary_max') }}" placeholder="15000000">
                        </div>
                    </div>
                </div>

                <div class="card" style="margin-bottom:20px">
                    <div class="card-header">
                        <div class="card-title">Nội dung tin đăng</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Mô tả công việc <span class="required">*</span></label>
                        <textarea name="description" class="form-control" rows="5" placeholder="Mô tả chi tiết về công việc, môi trường làm việc..." required>{{ old('description') }}</textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Yêu cầu ứng viên</label>
                        <textarea name="requirements" class="form-control" rows="4" placeholder="Kinh nghiệm, bằng cấp, kỹ năng cần thiết...">{{ old('requirements') }}</textarea>
                    </div>
                    <div class="form-group" style="margin-bottom:0">
                        <label class="form-label">Quyền lợi</label>
                        <textarea name="benefits" class="form-control" rows="3" placeholder="Lương thưởng, bảo hiểm, nghỉ phép...">{{ old('benefits') }}</textarea>
                    </div>
                </div>

                <div class="card" style="margin-bottom:24px">
                    <div class="card-header">
                        <div class="card-title">Kỹ năng & Thời hạn</div>
                        <span style="display:inline-flex;align-items:center;gap:5px;padding:3px 10px;background:linear-gradient(135deg,rgba(233,69,96,.1),rgba(124,58,237,.1));border:1px solid rgba(124,58,237,.2);border-radius:20px;font-size:11px;font-weight:600;color:#7c3aed">✦ AI dùng dữ liệu này</span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kỹ năng yêu cầu</label>
                        <input type="text" name="skills_required" class="form-control" value="{{ old('skills_required') }}" placeholder="PHP, Laravel, MySQL, React, Git...">
                        <div class="form-hint">Phân cách bằng dấu phẩy. AI sẽ so khớp với kỹ năng của ứng viên để gợi ý việc làm chính xác hơn.</div>
                    </div>
                    <div class="form-group" style="margin-bottom:0">
                        <label class="form-label">Hạn nộp hồ sơ</label>
                        <input type="date" name="deadline" class="form-control" value="{{ old('deadline') }}">
                    </div>
                </div>

                <div style="display:flex;justify-content:flex-end;gap:10px">
                    <a href="{{ route('company.jobs.index') }}" class="btn btn-ghost">Hủy</a>
                    <button type="submit" class="btn btn-primary">Gửi duyệt tin →</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection