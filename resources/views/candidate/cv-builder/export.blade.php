<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV - {{ $user->name }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            color: #333;
            line-height: 1.5;
            background: #fff;
            margin: 0;
            padding: 0;
            -webkit-print-color-adjust: exact;
        }

        .container {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            padding: 20mm;
            box-sizing: border-box;
        }

        @media print {
            body {
                background: #fff;
            }

            .container {
                margin: 0;
                padding: 10mm;
                width: 100%;
            }

            .no-print {
                display: none;
            }

            @page {
                size: A4;
                margin: 0;
            }
        }

        .header {
            border-bottom: 2px solid #222;
            padding-bottom: 25px;
            margin-bottom: 30px;
        }

        .name {
            font-size: 38px;
            font-weight: 800;
            letter-spacing: -1px;
            color: #111;
            margin: 0 0 5px 0;
        }

        .title {
            font-size: 20px;
            color: #555;
            margin: 0 0 15px 0;
        }

        .contact-info {
            display: flex;
            gap: 15px;
            font-size: 13px;
            color: #666;
            flex-wrap: wrap;
        }

        .section {
            margin-bottom: 30px;
        }

        .section-title {
            font-size: 16px;
            font-weight: 700;
            color: #111;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 8px;
            margin-top: 0;
            margin-bottom: 15px;
        }

        .section-content {
            font-size: 14px;
            line-height: 1.6;
        }

        .project-item {
            margin-bottom: 20px;
        }

        .project-header {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            margin-bottom: 5px;
        }

        .project-title {
            font-weight: 600;
            font-size: 15px;
            color: #222;
            margin: 0;
        }

        .project-links a {
            color: #666;
            text-decoration: none;
            font-size: 12px;
            margin-left: 10px;
        }

        .project-desc {
            color: #555;
            margin: 0;
            font-size: 13px;
        }
    </style>
</head>

<body>
    <div class="no-print" style="text-align: center; padding: 20px; background: #f8f9fa; border-bottom: 1px solid #ddd; position: sticky; top: 0;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #000; color: #fff; border: none; border-radius: 4px; font-weight: 600; cursor: pointer;">Lưu thành PDF</button>
        <div style="font-size: 12px; color: #666; margin-top: 8px;">Mẹo: Ở hộp thoại In, hãy chọn "Save as PDF" và bỏ tích "Headers and footers".</div>
    </div>

    <div class="container">
        <div class="header">
            <h1 class="name">{{ $user->name }}</h1>
            <p class="title">{{ $profile->title ?? 'Vị trí ứng tuyển' }}</p>
            <div class="contact-info">
                <span>Email: {{ $user->email }}</span>
                @if($user->phone)<span>• Phone: {{ $user->phone }}</span>@endif
                @if($profile->location)<span>• Location: {{ $profile->location }}</span>@endif
                @if($profile->github_link)<span>• GitHub: {{ parse_url($profile->github_link, PHP_URL_PATH) }}</span>@endif
            </div>
        </div>

        @if($profile->summary)
        <div class="section">
            <h2 class="section-title">Giới thiệu bản thân</h2>
            <div class="section-content">
                {{ $profile->summary }}
            </div>
        </div>
        @endif

        @if($profile->experience_years)
        <div class="section">
            <h2 class="section-title">Kinh nghiệm làm việc</h2>
            <div class="section-content">
                <strong>Tổng số năm kinh nghiệm:</strong> {{ $profile->experience_years }}
            </div>
        </div>
        @endif

        @if($profile->education)
        <div class="section">
            <h2 class="section-title">Học vấn</h2>
            <div class="section-content">
                {{ $profile->education }}
            </div>
        </div>
        @endif

        @if(!empty($profile->skills_array))
        <div class="section">
            <h2 class="section-title">Kỹ năng cốt lõi</h2>
            <div class="section-content" style="font-weight: 500;">
                {{ implode(' • ', $profile->skills_array) }}
            </div>
        </div>
        @endif

        @if($profile->projects && $profile->projects->count() > 0)
        <div class="section">
            <h2 class="section-title">Dự án Portfolio</h2>
            <div class="section-content">
                @foreach($profile->projects as $project)
                <div class="project-item">
                    <div class="project-header">
                        <h3 class="project-title">{{ $project->title }}</h3>
                        <div class="project-links">
                            @if($project->project_link)<a href="{{ $project->project_link }}" target="_blank">Live Demo</a>@endif
                            @if($project->github_link)<a href="{{ $project->github_link }}" target="_blank">Source Code</a>@endif
                        </div>
                    </div>
                    <p class="project-desc">{{ $project->description }}</p>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    <script>
        // Tự động mở hộp thoại in sau một chút delay để hình ảnh và font load xong
        setTimeout(() => {
            window.print();
        }, 500);
    </script>
</body>

</html>