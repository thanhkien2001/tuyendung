@extends('layouts.app')

@section('title', 'Chỉnh sửa tin tuyển dụng')

@section('content')
<div class="page-header">
    <div class="page-header-inner">
        <div style="display:flex;align-items:center;gap:12px">
            <a href="{{ route('company.jobs.index') }}" style="color:var(--text-muted);text-decoration:none;font-size:14px">← Quản lý tin</a>
            <span style="color:var(--border)">/</span>
            <div class="page-title">Chỉnh sửa tin</div>
        </div>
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

            <form method="POST" action="{{ route('company.jobs.update', $job) }}">
                @csrf
                @method('PUT')

                <div class="card" style="margin-bottom:20px">
                    <div class="card-header">
                        <div class="card-title">Thông tin cơ bản</div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Tiêu đề vị trí <span class="required">*</span></label>
                        <input type="text" name="title" class="form-control" value="{{ old('title', $job->title) }}" required>
                    </div>
                    <div class="grid grid-2">
                        <div class="form-group">
                            <label class="form-label">Loại công việc</label>
                            <select name="job_type" class="form-control">
                                @foreach(['full-time' => 'Toàn thời gian', 'part-time' => 'Bán thời gian', 'internship' => 'Thực tập', 'freelance' => 'Freelance'] as $val => $label)
                                <option value="{{ $val }}" {{ old('job_type', $job->job_type) === $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Địa điểm <span class="required">*</span></label>
                            <input type="text" name="location" class="form-control" value="{{ old('location', $job->location) }}" required>
                        </div>
                    </div>
                    <div class="grid grid-2">
                        <div class="form-group" style="margin-bottom:0"><label class="form-label">Lương tối thiểu</label><input type="number" name="salary_min" class="form-control" value="{{ old('salary_min', $job->salary_min) }}"></div>
                        <div class="form-group" style="margin-bottom:0"><label class="form-label">Lương tối đa</label><input type="number" name="salary_max" class="form-control" value="{{ old('salary_max', $job->salary_max) }}"></div>
                    </div>
                </div>

                <div class="card" style="margin-bottom:20px">
                    <div class="card-header">
                        <div class="card-title">Nội dung</div>
                    </div>
                    <div class="form-group"><label class="form-label">Mô tả công việc <span class="required">*</span></label><textarea name="description" class="form-control" rows="5" required>{{ old('description', $job->description) }}</textarea></div>
                    <div class="form-group"><label class="form-label">Yêu cầu</label><textarea name="requirements" class="form-control" rows="4">{{ old('requirements', $job->requirements) }}</textarea></div>
                    <div class="form-group" style="margin-bottom:0"><label class="form-label">Quyền lợi</label><textarea name="benefits" class="form-control" rows="3">{{ old('benefits', $job->benefits) }}</textarea></div>
                </div>

                <div class="card" style="margin-bottom:24px">
                    <div class="card-header">
                        <div class="card-title">Kỹ năng & Thời hạn</div>
                    </div>
                    <div class="form-group"><label class="form-label">Kỹ năng yêu cầu</label><input type="text" name="skills_required" class="form-control" value="{{ old('skills_required', $job->skills_required) }}" placeholder="PHP, Laravel, MySQL...">
                        <div class="form-hint">Phân cách bằng dấu phẩy</div>
                    </div>
                    <div class="form-group" style="margin-bottom:0"><label class="form-label">Hạn nộp hồ sơ</label><input type="date" name="deadline" class="form-control" value="{{ old('deadline', $job->deadline?->format('Y-m-d')) }}"></div>
                </div>

                <div style="display:flex;justify-content:flex-end;gap:10px">
                    <a href="{{ route('company.jobs.index') }}" class="btn btn-ghost">Hủy</a>
                    <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection