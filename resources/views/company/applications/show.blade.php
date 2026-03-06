@extends('layouts.app')

@section('title', 'Chi tiết hồ sơ — ' . $application->candidate->name)

@section('content')
<div class="page-header">
    <div class="page-header-inner">
        <div style="display:flex;align-items:center;gap:12px">
            <a href="{{ route('company.applications.index', $application->job) }}" style="color:var(--text-muted);text-decoration:none;font-size:14px">← Danh sách hồ sơ</a>
            <span style="color:var(--border)">/</span>
            <div class="page-title">{{ $application->candidate->name }}</div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container">
        <div style="display:grid;grid-template-columns:1fr 320px;gap:24px">
            {{-- Candidate info --}}
            <div>
                <div class="card" style="margin-bottom:20px">
                    <div style="display:flex;gap:20px;align-items:flex-start">
                        <div class="avatar" style="width:64px;height:64px;font-size:24px;border-radius:14px;flex-shrink:0">
                            @if($application->candidate->avatar)
                            <img src="{{ Storage::url($application->candidate->avatar) }}" alt="">
                            @else
                            {{ strtoupper(substr($application->candidate->name, 0, 1)) }}
                            @endif
                        </div>
                        <div style="flex:1">
                            <h1 style="font-size:20px;font-weight:700;color:var(--primary);margin-bottom:4px">{{ $application->candidate->name }}</h1>
                            @if($application->candidate->candidateProfile?->title)
                            <div style="font-size:14px;color:var(--text-muted);margin-bottom:6px">{{ $application->candidate->candidateProfile->title }}</div>
                            @endif
                            <div style="font-size:14px;color:var(--text-muted)">{{ $application->candidate->email }}</div>
                            @if($application->candidate->phone)
                            <div style="font-size:14px;color:var(--text-muted)">📞 {{ $application->candidate->phone }}</div>
                            @endif
                        </div>
                        <span class="status status-{{ $application->status }}" style="flex-shrink:0">{{ $application->status_label }}</span>
                    </div>

                    @if($application->candidate->candidateProfile)
                    @php $cp = $application->candidate->candidateProfile; @endphp
                    <hr class="divider">

                    @if($cp->summary)
                    <div style="margin-bottom:16px">
                        <div style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:.06em;color:var(--text-muted);margin-bottom:6px">Giới thiệu</div>
                        <p style="font-size:14px;line-height:1.7;color:var(--text)">{{ $cp->summary }}</p>
                    </div>
                    @endif

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
                        @if($cp->education)
                        <div>
                            <div style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:.06em;color:var(--text-muted);margin-bottom:4px">Học vấn</div>
                            <div style="font-size:14px">{{ $cp->education }}</div>
                        </div>
                        @endif
                        @if($cp->experience_years)
                        <div>
                            <div style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:.06em;color:var(--text-muted);margin-bottom:4px">Kinh nghiệm</div>
                            <div style="font-size:14px">{{ $cp->experience_years }}</div>
                        </div>
                        @endif
                        @if($cp->expected_salary)
                        <div>
                            <div style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:.06em;color:var(--text-muted);margin-bottom:4px">Lương mong muốn</div>
                            <div style="font-size:14px;font-weight:500;color:var(--success)">{{ $cp->expected_salary }}</div>
                        </div>
                        @endif
                        @if($cp->location)
                        <div>
                            <div style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:.06em;color:var(--text-muted);margin-bottom:4px">Địa điểm</div>
                            <div style="font-size:14px">{{ $cp->location }}</div>
                        </div>
                        @endif
                    </div>

                    @if($cp->skills)
                    <div>
                        <div style="font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:.06em;color:var(--text-muted);margin-bottom:8px">Kỹ năng</div>
                        <div class="job-tags">@foreach($cp->skills_array as $skill)<span class="tag accent">{{ $skill }}</span>@endforeach</div>
                    </div>
                    @endif

                    @if($cp->cv_file)
                    <div style="margin-top:16px">
                        <a href="{{ Storage::url($cp->cv_file) }}" target="_blank" class="btn btn-outline btn-sm">📄 Tải CV</a>
                    </div>
                    @endif
                    @endif
                </div>

                @if($application->cover_letter)
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Thư giới thiệu</div>
                    </div>
                    <div style="font-size:14px;line-height:1.8;white-space:pre-line;color:var(--text)">{{ $application->cover_letter }}</div>
                </div>
                @endif
            </div>

            {{-- Review sidebar --}}
            <div>
                <div class="card">
                    <div style="font-size:15px;font-weight:700;margin-bottom:16px">Phê duyệt hồ sơ</div>
                    <div style="font-size:13px;color:var(--text-muted);margin-bottom:4px">Vị trí ứng tuyển</div>
                    <div style="font-size:14px;font-weight:600;margin-bottom:16px;padding:10px;background:var(--surface-2);border-radius:var(--radius-sm)">{{ $application->job->title }}</div>
                    <div style="font-size:13px;color:var(--text-muted);margin-bottom:4px">Ngày nộp</div>
                    <div style="font-size:14px;margin-bottom:16px">{{ $application->created_at->format('d/m/Y H:i') }}</div>

                    <form method="POST" action="{{ route('company.applications.status', $application) }}">
                        @csrf @method('PATCH')
                        <div class="form-group">
                            <label class="form-label">Trạng thái</label>
                            <select name="status" class="form-control">
                                @foreach(['reviewing' => 'Đang xem xét', 'accepted' => 'Chấp nhận phỏng vấn', 'rejected' => 'Từ chối'] as $val => $label)
                                <option value="{{ $val }}" {{ $application->status === $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Ghi chú (không bắt buộc)</label>
                            <textarea name="company_note" class="form-control" rows="3" placeholder="Phản hồi cho ứng viên...">{{ $application->company_note }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width:100%">Cập nhật trạng thái</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection