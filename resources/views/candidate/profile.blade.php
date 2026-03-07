@extends('layouts.app')

@section('title', 'Hồ sơ cá nhân')

@section('content')
<div class="page-header">
    <div class="page-header-inner">
        <div style="display:flex;align-items:center;gap:12px">
            <a href="{{ route('candidate.dashboard') }}" style="color:var(--text-muted);text-decoration:none;font-size:14px">← Dashboard</a>
            <span style="color:var(--border)">/</span>
            <div class="page-title">Hồ sơ cá nhân</div>
        </div>
        <div class="page-subtitle">Cập nhật thông tin để AI gợi ý việc làm phù hợp hơn</div>
    </div>
</div>

<div class="page-body">
    <div class="container">
        <div style="display:grid;grid-template-columns:280px 1fr;gap:24px">
            {{-- Left: avatar + quick info --}}
            <div>
                <div class="card" style="text-align:center;padding:28px 20px">
                    <div style="width:80px;height:80px;border-radius:50%;background:var(--surface-3);border:2px solid var(--border);display:flex;align-items:center;justify-content:center;font-family:'Sora',sans-serif;font-size:28px;font-weight:700;color:var(--accent);margin:0 auto 12px;overflow:hidden">
                        @if($user->avatar)
                        <img src="{{ Storage::url($user->avatar) }}" alt="" style="width:100%;height:100%;object-fit:cover">
                        @else
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                        @endif
                    </div>
                    <div style="font-size:16px;font-weight:700">{{ $user->name }}</div>
                    <div style="font-size:13px;color:var(--text-muted);margin-top:2px">{{ $user->email }}</div>
                    @if($profile?->title)
                    <div style="font-size:13px;margin-top:8px;padding:4px 12px;background:var(--surface-3);border-radius:20px;display:inline-block;color:var(--text-muted)">{{ $profile->title }}</div>
                    @endif
                </div>

                @if($profile?->skills)
                <div class="card" style="margin-top:16px">
                    <div style="font-size:13px;font-weight:600;margin-bottom:12px">Kỹ năng</div>
                    <div class="job-tags">
                        @foreach($profile->skills_array as $skill)
                        <span class="tag accent">{{ $skill }}</span>
                        @endforeach
                    </div>
                </div>
                @endif

                @if($profile?->cv_file)
                <div class="card" style="margin-top:16px">
                    <div style="font-size:13px;font-weight:600;margin-bottom:10px">CV đã tải lên</div>
                    <a href="{{ Storage::url($profile->cv_file) }}" target="_blank" class="btn btn-outline btn-sm" style="width:100%;justify-content:center">
                        📄 Xem CV
                    </a>
                </div>
                @endif
            </div>

            {{-- Right: form --}}
            <form method="POST" action="{{ route('candidate.profile.update') }}" enctype="multipart/form-data">
                @csrf

                @if($errors->any())
                <div class="alert alert-danger" style="margin-bottom:20px">
                    <div>@foreach($errors->all() as $err)<div>{{ $err }}</div>@endforeach</div>
                </div>
                @endif

                {{-- Privacy & Seeking Status --}}
                <div class="card" style="margin-bottom:20px; border-color: var(--accent); background: linear-gradient(to right, rgba(59, 130, 246, 0.05), transparent);">
                    <div class="card-header" style="border-bottom: none; padding-bottom: 0;">
                        <div class="card-title" style="display:flex; align-items:center; gap: 8px;">
                            <i class="fas fa-shield-alt" style="color:var(--accent)"></i> Trạng thái tìm việc
                        </div>
                    </div>
                    <div style="padding: 20px;">
                        <label style="display: flex; align-items: flex-start; gap: 12px; cursor: pointer;">
                            <input type="checkbox" name="is_seeking" value="1" {{ old('is_seeking', $profile?->is_seeking ?? true) ? 'checked' : '' }} style="margin-top: 4px; width: 18px; height: 18px; accent-color: var(--accent);">
                            <div>
                                <div style="font-weight: 600; font-size: 15px; color: var(--primary);">Cho phép Nhà tuyển dụng tìm kiếm hồ sơ của bạn</div>
                                <div style="font-size: 13px; color: var(--text-muted); margin-top: 4px; line-height: 1.5;">Khi tắt tùy chọn này, hồ sơ của bạn sẽ chuyển sang chế độ ẩn danh. Các công ty sẽ không thể tìm thấy bạn trong hệ thống săn đầu người, bảo vệ quyền riêng tư tối đa.</div>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- Personal info --}}
                <div class="card" style="margin-bottom:20px">
                    <div class="card-header">
                        <div class="card-title">Thông tin cá nhân</div>
                    </div>
                    <div class="grid grid-2">
                        <div class="form-group">
                            <label class="form-label">Họ và tên <span class="required">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Số điện thoại</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" placeholder="0901234567">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Vị trí mong muốn</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title', $profile?->title) }}" placeholder="Junior Developer, Marketing Executive...">
                        <div class="form-hint">Hiển thị như tiêu đề hồ sơ của bạn</div>
                    </div>
                    <div class="form-group" style="margin-bottom:0">
                        <label class="form-label">Giới thiệu bản thân</label>
                        <textarea name="summary" class="form-control" rows="3" placeholder="Tóm tắt kinh nghiệm và điểm mạnh của bạn...">{{ old('summary', $profile?->summary) }}</textarea>
                    </div>
                </div>

                {{-- Skills & Experience --}}
                <div class="card" style="margin-bottom:20px">
                    <div class="card-header">
                        <div class="card-title">Kỹ năng & Kinh nghiệm</div>
                        <span style="display:inline-flex;align-items:center;gap:5px;padding:3px 10px;background:linear-gradient(135deg,rgba(233,69,96,.1),rgba(124,58,237,.1));border:1px solid rgba(124,58,237,.2);border-radius:20px;font-size:11px;font-weight:600;color:#7c3aed">✦ AI dùng dữ liệu này</span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kỹ năng <span class="required">*</span></label>
                        <input type="text" name="skills" class="form-control" value="{{ old('skills', $profile?->skills) }}" placeholder="PHP, Laravel, JavaScript, MySQL, React...">
                        <div class="form-hint">Phân cách bằng dấu phẩy. AI sẽ dùng danh sách này để phân tích và gợi ý việc làm phù hợp.</div>
                    </div>
                    <div class="grid grid-2">
                        <div class="form-group">
                            <label class="form-label">Học vấn</label>
                            <input type="text" name="education" class="form-control" value="{{ old('education', $profile?->education) }}" placeholder="Đại học Bách Khoa TP.HCM - CNTT">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Số năm kinh nghiệm</label>
                            <input type="text" name="experience_years" class="form-control" value="{{ old('experience_years', $profile?->experience_years) }}" placeholder="1 năm, 2 năm, Chưa có...">
                        </div>
                    </div>
                    <div class="grid grid-2" style="margin-bottom:0">
                        <div class="form-group" style="margin-bottom:0">
                            <label class="form-label">Mức lương mong muốn</label>
                            <input type="text" name="expected_salary" class="form-control" value="{{ old('expected_salary', $profile?->expected_salary) }}" placeholder="10-15 triệu VNĐ">
                        </div>
                        <div class="form-group" style="margin-bottom:0">
                            <label class="form-label">Địa điểm làm việc</label>
                            <input type="text" name="location" class="form-control" value="{{ old('location', $profile?->location) }}" placeholder="TP.HCM, Hà Nội, Remote...">
                        </div>
                    </div>
                </div>

                {{-- Documents --}}
                <div class="card" style="margin-bottom:24px">
                    <div class="card-header">
                        <div class="card-title">Hình ảnh & Tài liệu</div>
                    </div>
                    <div class="grid grid-2">
                        <div class="form-group" style="margin-bottom:0">
                            <label class="form-label">Ảnh đại diện</label>
                            <input type="file" name="avatar" class="form-control" accept="image/*">
                            <div class="form-hint">JPG, PNG - tối đa 2MB</div>
                        </div>
                        <div class="form-group" style="margin-bottom:0">
                            <label class="form-label">CV (PDF/Word)</label>
                            <input type="file" name="cv_file" class="form-control" accept=".pdf,.doc,.docx">
                            <div class="form-hint">PDF, DOC, DOCX - tối đa 5MB</div>
                        </div>
                    </div>
                </div>

                {{-- Portfolio & Social --}}
                <div class="card" style="margin-bottom:24px">
                    <div class="card-header">
                        <div class="card-title">Liên kết Portfolio</div>
                    </div>
                    <div class="grid grid-2">
                        <div class="form-group" style="margin-bottom:0">
                            <label class="form-label"><i class="fab fa-github"></i> GitHub Link</label>
                            <input type="url" name="github_link" class="form-control" value="{{ old('github_link', $profile?->github_link) }}" placeholder="https://github.com/your-username">
                        </div>
                        <div class="form-group" style="margin-bottom:0">
                            <label class="form-label"><i class="fab fa-behance"></i> Behance / Dribbble</label>
                            <input type="url" name="behance_link" class="form-control" value="{{ old('behance_link', $profile?->behance_link) }}" placeholder="https://behance.net/your-username">
                        </div>
                    </div>
                </div>

                <div style="display:flex;justify-content:flex-end;gap:10px">
                    <a href="{{ route('candidate.dashboard') }}" class="btn btn-ghost">Hủy</a>
                    <button type="submit" class="btn btn-primary">Lưu hồ sơ</button>
                </div>
            </form>

            <hr style="margin: 40px 0; border: none; border-top: 1px solid var(--border);">

            {{-- Portfolio Projects Manager --}}
            <div class="card" style="margin-bottom:24px" id="portfolio">
                <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                    <div class="card-title">Dự án Portfolio</div>
                    <button type="button" class="btn btn-sm btn-outline" onclick="document.getElementById('add-project-modal').style.display='flex'">+ Thêm dự án</button>
                </div>

                @if($profile && $profile->projects && $profile->projects->count() > 0)
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 16px; padding: 20px;">
                    @foreach($profile->projects as $project)
                    <div style="border: 1px solid var(--border); border-radius: 8px; overflow: hidden; background: var(--surface-2);">
                        @if($project->image_path)
                        <img src="{{ Storage::url($project->image_path) }}" alt="{{ $project->title }}" style="width: 100%; height: 160px; object-fit: cover; border-bottom: 1px solid var(--border);">
                        @else
                        <div style="width: 100%; height: 160px; background: var(--surface-3); display: flex; align-items: center; justify-content: center; color: var(--text-muted); border-bottom: 1px solid var(--border);">
                            Không có ảnh
                        </div>
                        @endif
                        <div style="padding: 16px;">
                            <div style="font-weight: 600; font-size: 16px;">{{ $project->title }}</div>
                            <div style="font-size: 13px; color: var(--text-muted); margin-top: 4px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                {{ $project->description ?: 'Không có mô tả' }}
                            </div>
                            <div style="display: flex; gap: 8px; margin-top: 12px;">
                                @if($project->project_link)
                                <a href="{{ $project->project_link }}" target="_blank" style="font-size: 12px; color: var(--primary); text-decoration: none;"><i class="fas fa-external-link-alt"></i> Xem Live</a>
                                @endif
                                @if($project->github_link)
                                <a href="{{ $project->github_link }}" target="_blank" style="font-size: 12px; color: var(--text-main); text-decoration: none;"><i class="fab fa-github"></i> GitHub</a>
                                @endif
                            </div>
                        </div>
                        <div style="border-top: 1px solid var(--border); padding: 8px 16px; background: var(--surface-1); text-align: right;">
                            <form action="{{ route('candidate.projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa dự án này?');" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background:none;border:none;color:var(--danger);font-size:12px;cursor:pointer;padding:0;">Xóa dự án</button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div style="padding: 40px 20px; text-align: center; color: var(--text-muted); font-size: 14px;">
                    Chưa có dự án nào trong Portfolio của bạn. Hãy thêm dự án để gây ấn tượng với nhà tuyển dụng!
                </div>
                @endif
            </div>

            {{-- Modal Thêm Dự Án --}}
            <div id="add-project-modal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); align-items: center; justify-content: center; z-index: 1000;">
                <div class="card" style="width: 100%; max-width: 500px; margin: 20px; max-height: 90vh; overflow-y: auto;">
                    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <div class="card-title">Thêm Dự Án Mới</div>
                        <button type="button" onclick="document.getElementById('add-project-modal').style.display='none'" style="background:none;border:none;font-size:20px;cursor:pointer">&times;</button>
                    </div>
                    <div style="padding: 20px;">
                        <form action="{{ route('candidate.projects.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label class="form-label">Tên dự án <span style="color:var(--danger)">*</span></label>
                                <input type="text" name="title" class="form-control" required placeholder="Nhập tên dự án...">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Mô tả ngắn</label>
                                <textarea name="description" class="form-control" rows="3" placeholder="Vai trò của bạn, công nghệ sử dụng, kết quả đạt được..."></textarea>
                            </div>
                            <div class="grid grid-2">
                                <div class="form-group">
                                    <label class="form-label"><i class="fas fa-link"></i> Link Live</label>
                                    <input type="url" name="project_link" class="form-control" placeholder="https://example.com">
                                </div>
                                <div class="form-group">
                                    <label class="form-label"><i class="fab fa-github"></i> Link mã nguồn</label>
                                    <input type="url" name="github_link" class="form-control" placeholder="https://github.com/...">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Upload Hình ảnh / Screenshot</label>
                                <input type="file" name="image" class="form-control" accept="image/*">
                                <div class="form-hint">Khuyến nghị tỉ lệ 16:9, tối đa 5MB.</div>
                            </div>
                            <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px;">
                                <button type="button" class="btn btn-ghost" onclick="document.getElementById('add-project-modal').style.display='none'">Hủy</button>
                                <button type="submit" class="btn btn-primary">Lưu dự án</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            {{-- End Modal --}}
        </div>
    </div>
</div>
@endsection