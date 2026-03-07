@extends('layouts.app')

@section('title', 'CV Builder')

@section('content')
<div class="page-header">
    <div class="page-header-inner">
        <div style="display:flex;align-items:center;gap:12px">
            <a href="{{ route('candidate.dashboard') }}" style="color:var(--text-muted);text-decoration:none;font-size:14px">← Dashboard</a>
            <span style="color:var(--border)">/</span>
            <div class="page-title">CV Builder</div>
        </div>
        <div class="page-subtitle">Xem trước hồ sơ và xuất CV ra định dạng PDF dễ dàng.</div>
    </div>
</div>

<div class="page-body">
    <div class="container">
        <div style="display: flex; gap: 30px; align-items: flex-start;">

            {{-- Toolbar --}}
            <div style="width: 300px; padding: 20px; background: var(--surface-1); border: 1px solid var(--border); border-radius: 12px; position: sticky; top: 20px;">
                <h3 style="margin-bottom: 20px; font-size: 16px;">Tùy chọn xuất bản</h3>

                <div style="margin-bottom: 15px;">
                    <label style="display:block; font-size: 13px; font-weight: 600; margin-bottom: 8px;">Mẫu CV</label>
                    <select class="form-control" style="background: var(--surface-2)">
                        <option value="minimal">Minimal (Tối giản)</option>
                        <option value="professional" disabled>Professional (Sắp ra mắt)</option>
                        <option value="creative" disabled>Creative (Sắp ra mắt)</option>
                    </select>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display:block; font-size: 13px; font-weight: 600; margin-bottom: 8px;">Dữ liệu hiển thị</label>
                    <div style="display: flex; flex-direction: column; gap: 8px; font-size: 14px;">
                        <label><input type="checkbox" checked disabled> Thông tin cá nhân</label>
                        <label><input type="checkbox" checked disabled> Kỹ năng</label>
                        <label><input type="checkbox" checked disabled> Kinh nghiệm</label>
                        <label><input type="checkbox" checked disabled> Dự án Portfolio</label>
                    </div>
                </div>

                <hr style="border: none; border-top: 1px solid var(--border); margin: 20px 0;">

                <a href="{{ route('candidate.cv-builder.export') }}" target="_blank" class="btn btn-primary" style="width: 100%; justify-content: center; font-size: 15px;">
                    <i class="fas fa-file-pdf" style="margin-right: 8px;"></i> Xuất ra PDF
                </a>
                <p style="font-size: 12px; color: var(--text-muted); margin-top: 12px; text-align: center;">Mở tab mới và chọn "Save as PDF" trong hệ thống Print của trình duyệt.</p>
            </div>

            {{-- Live Preview --}}
            <div style="flex: 1; min-height: 800px; background: #fff; box-shadow: 0 10px 30px rgba(0,0,0,0.1); border-radius: 4px; padding: 40px; color: #333;">
                {{-- Minimal Template Preview --}}
                <div id="cv-preview">
                    <div style="border-bottom: 2px solid #333; padding-bottom: 20px; margin-bottom: 20px;">
                        <h1 style="font-size: 32px; font-weight: 800; margin: 0; color: #111;">{{ $user->name }}</h1>
                        <div style="font-size: 18px; color: #555; margin-top: 5px;">{{ $profile->title ?? 'Vị trí ứng tuyển' }}</div>
                        <div style="display: flex; gap: 15px; font-size: 13px; color: #666; margin-top: 15px;">
                            <span><i class="fas fa-envelope"></i> {{ $user->email }}</span>
                            @if($user->phone)<span><i class="fas fa-phone"></i> {{ $user->phone }}</span>@endif
                            @if($profile->location)<span><i class="fas fa-map-marker-alt"></i> {{ $profile->location }}</span>@endif
                            @if($profile->github_link)<span><i class="fab fa-github"></i> {{ parse_url($profile->github_link, PHP_URL_PATH) }}</span>@endif
                        </div>
                    </div>

                    @if($profile->summary)
                    <div style="margin-bottom: 25px;">
                        <h2 style="font-size: 16px; font-weight: 700; color: #111; text-transform: uppercase; margin-bottom: 10px; padding-bottom: 5px; border-bottom: 1px solid #eee;">Giới thiệu bản thân</h2>
                        <p style="font-size: 14px; line-height: 1.6; margin: 0;">{{ $profile->summary }}</p>
                    </div>
                    @endif

                    @if($profile->experience_years)
                    <div style="margin-bottom: 25px;">
                        <h2 style="font-size: 16px; font-weight: 700; color: #111; text-transform: uppercase; margin-bottom: 10px; padding-bottom: 5px; border-bottom: 1px solid #eee;">Kinh nghiệm làm việc</h2>
                        <p style="font-size: 14px; line-height: 1.6; margin: 0;"><strong>Số năm kinh nghiệm:</strong> {{ $profile->experience_years }}</p>
                    </div>
                    @endif

                    @if($profile->education)
                    <div style="margin-bottom: 25px;">
                        <h2 style="font-size: 16px; font-weight: 700; color: #111; text-transform: uppercase; margin-bottom: 10px; padding-bottom: 5px; border-bottom: 1px solid #eee;">Học vấn</h2>
                        <p style="font-size: 14px; line-height: 1.6; margin: 0;">{{ $profile->education }}</p>
                    </div>
                    @endif

                    @if(!empty($profile->skills_array))
                    <div style="margin-bottom: 25px;">
                        <h2 style="font-size: 16px; font-weight: 700; color: #111; text-transform: uppercase; margin-bottom: 10px; padding-bottom: 5px; border-bottom: 1px solid #eee;">Kỹ năng cốt lõi</h2>
                        <div style="font-size: 14px; line-height: 1.6;">
                            {{ implode(' • ', $profile->skills_array) }}
                        </div>
                    </div>
                    @endif

                    @if($profile->projects && $profile->projects->count() > 0)
                    <div style="margin-bottom: 25px;">
                        <h2 style="font-size: 16px; font-weight: 700; color: #111; text-transform: uppercase; margin-bottom: 15px; padding-bottom: 5px; border-bottom: 1px solid #eee;">Dự án nổi bật (Portfolio)</h2>

                        @foreach($profile->projects as $project)
                        <div style="margin-bottom: 15px;">
                            <div style="display: flex; justify-content: space-between; align-items: baseline;">
                                <h3 style="font-size: 15px; font-weight: 600; margin: 0; color: #222;">{{ $project->title }}</h3>
                                <div style="font-size: 12px; color: #666;">
                                    @if($project->project_link)<a href="{{ $project->project_link }}" style="color: #666; text-decoration: none; margin-right: 10px;">Live Link</a>@endif
                                    @if($project->github_link)<a href="{{ $project->github_link }}" style="color: #666; text-decoration: none;">GitHub</a>@endif
                                </div>
                            </div>
                            <p style="font-size: 13px; line-height: 1.6; margin: 5px 0 0 0; color: #444;">{{ $project->description }}</p>
                        </div>
                        @endforeach
                    </div>
                    @endif

                </div>
            </div>

        </div>
    </div>
</div>
@endsection