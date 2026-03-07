@extends('layouts.app')

@section('title', ($profile?->company_name ?? $company->name) . ' - Tuyển dụng')

@section('content')
<div class="page-body" style="padding-top: 0;">
    {{-- Banner Section --}}
    <div style="width: 100%; height: 350px; background-color: var(--surface-3); position: relative; overflow: hidden;">
        @if($profile?->banner)
        <img src="{{ Storage::url($profile->banner) }}" style="width: 100%; height: 100%; object-fit: cover;" alt="Banner">
        @else
        <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,var(--surface-3),#e2e8f0);color:var(--text-muted);font-size:20px;">
            <i class="far fa-image" style="margin-right:10px;"></i> Chưa có ảnh bìa
        </div>
        @endif
        <div style="position: absolute; bottom: 0; left: 0; right: 0; height: 150px; background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);"></div>
    </div>

    <div class="container" style="position: relative; margin-top: -80px; z-index: 10;">
        {{-- Profile Header Card --}}
        <div class="card" style="display: flex; gap: 24px; padding: 24px; align-items: flex-end; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
            <div style="width: 140px; height: 140px; border-radius: 12px; border: 4px solid #fff; background: #fff; overflow: hidden; flex-shrink: 0; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
                @if($profile?->logo)
                <img src="{{ Storage::url($profile->logo) }}" alt="Logo" style="width: 100%; height: 100%; object-fit: cover;">
                @else
                <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:40px;font-weight:700;color:var(--accent);background:var(--surface-2)">
                    {{ strtoupper(substr($profile?->company_name ?? $company->name, 0, 1)) }}
                </div>
                @endif
            </div>

            <div style="flex: 1; min-width: 0;">
                <h1 style="font-size: 28px; font-weight: 800; margin: 0 0 8px 0; color: var(--text);">{{ $profile?->company_name ?? $company->name }}</h1>
                <div style="display: flex; flex-wrap: wrap; gap: 16px; font-size: 14px; color: var(--text-muted); margin-bottom: 16px;">
                    @if($profile?->industry)
                    <span><i class="fas fa-briefcase"></i> {{ $profile->industry }}</span>
                    @endif
                    @if($profile?->company_size)
                    <span><i class="fas fa-users"></i> {{ $profile->company_size }} nhân sự</span>
                    @endif
                    @if($profile?->website)
                    <span><i class="fas fa-globe"></i> <a href="{{ $profile->website }}" target="_blank" style="color:var(--accent);text-decoration:none">{{ parse_url($profile->website, PHP_URL_HOST) ?? $profile->website }}</a></span>
                    @endif
                    @if($profile?->address)
                    <span><i class="fas fa-map-marker-alt"></i> {{ $profile->address }}</span>
                    @endif
                </div>
            </div>

            <div style="flex-shrink: 0; text-align: right;">
                @if(auth()->check() && auth()->user()->isCandidate())
                <form action="{{ route('companies.follow', $company) }}" method="POST">
                    @csrf
                    @if($isFollowing)
                    <button type="submit" class="btn btn-outline" style="border-color: var(--danger); color: var(--danger);">
                        <i class="fas fa-heart-broken" style="margin-right: 8px;"></i> Bỏ theo dõi
                    </button>
                    @else
                    <button type="submit" class="btn btn-primary" style="background: var(--accent); border-color: var(--accent);">
                        <i class="fas fa-heart" style="margin-right: 8px;"></i> Theo dõi
                    </button>
                    @endif
                </form>
                @endif
                <div style="margin-top: 8px; font-size: 13px; color: var(--text-muted)">
                    {{ $company->companyFollowers()->count() }} người theo dõi
                </div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px; margin-top: 24px;">
            {{-- Main Content --}}
            <div>
                {{-- Giới thiệu --}}
                <div class="card" style="margin-bottom: 24px;">
                    <div class="card-header">
                        <h2 class="card-title" style="font-size: 18px;">Giới thiệu công ty</h2>
                    </div>
                    <div style="font-size: 15px; line-height: 1.6; color: var(--text); padding: 0 4px;">
                        {!! nl2br(e($profile?->description ?? 'Đang cập nhật')) !!}
                    </div>
                </div>

                {{-- Văn hóa & Đãi ngộ --}}
                @if($profile?->culture_description)
                <div class="card" style="margin-bottom: 24px;">
                    <div class="card-header">
                        <h2 class="card-title" style="font-size: 18px;"><i class="fas fa-coffee" style="color:#f59e0b; margin-right:8px;"></i> Văn hóa & Đãi ngộ</h2>
                    </div>
                    <div style="font-size: 15px; line-height: 1.6; color: var(--text); padding: 0 4px;">
                        {!! nl2br(e($profile->culture_description)) !!}
                    </div>
                </div>
                @endif

                {{-- Gallery / Hình ảnh hoạt động --}}
                @if($profile?->gallery && count($profile->gallery) > 0)
                <div class="card" style="margin-bottom: 24px;">
                    <div class="card-header">
                        <h2 class="card-title" style="font-size: 18px;"><i class="fas fa-images" style="color:#10b981; margin-right:8px;"></i> Môi trường làm việc</h2>
                    </div>
                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px;">
                        @foreach($profile->gallery as $image)
                        <div style="height: 150px; border-radius: 8px; overflow: hidden; border: 1px solid var(--border);">
                            <img src="{{ Storage::url($image) }}" alt="Gallery" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            {{-- Sidebar Content --}}
            <div>
                {{-- YouTube Video embed --}}
                @if($profile?->video_link)
                @php
                // Thử lấy ID youtube đơn giản
                preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/\s]{11})%i', $profile->video_link, $match);
                $youtube_id = $match[1] ?? null;
                @endphp
                @if($youtube_id)
                <div class="card" style="margin-bottom: 24px; padding: 0; overflow: hidden;">
                    <iframe width="100%" height="220" src="https://www.youtube.com/embed/{{ $youtube_id }}" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen style="display:block;"></iframe>
                </div>
                @endif
                @endif

                {{-- Tuyển dụng --}}
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title" style="font-size: 18px;">Vị trí đang tuyển ({{ $company->jobListings->count() }})</h2>
                    </div>

                    @if($company->jobListings->isEmpty())
                    <div style="text-align: center; padding: 20px 0; color: var(--text-muted); font-size: 14px;">
                        Công ty hiện chưa có vị trí ứng tuyển nào đang mở.
                    </div>
                    @else
                    <div style="display: flex; flex-direction: column; gap: 12px;">
                        @foreach($company->jobListings as $job)
                        <a href="{{ route('jobs.show', $job) }}" style="display: block; padding: 12px; border: 1px solid var(--border); border-radius: 8px; text-decoration: none; transition: border-color 0.2s ease;">
                            <div style="font-weight: 600; color: var(--text); font-size: 14px; margin-bottom: 4px;">{{ $job->title }}</div>
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <span style="font-size: 12px; color: var(--text-muted);"><i class="fas fa-location-dot"></i> {{ $job->location }}</span>
                                <span style="font-size: 12px; font-weight: 600; color: var(--success);"><i class="fas fa-money-bill-wave"></i> {{ $job->salary_range ?? 'Thỏa thuận' }}</span>
                            </div>
                        </a>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection