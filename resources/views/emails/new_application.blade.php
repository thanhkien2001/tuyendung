<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            text-align: center;
            padding-bottom: 20px;
            border-bottom: 2px solid #3b82f6;
            margin-bottom: 20px;
        }

        .company-name {
            font-size: 24px;
            font-weight: bold;
            color: #1a1a2e;
        }

        .content {
            margin-bottom: 30px;
        }

        .highlight {
            font-weight: bold;
            color: #3b82f6;
        }

        .info-box {
            background-color: #f8f9fa;
            border: 1px solid #e9ecef;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }

        .btn {
            display: inline-block;
            background-color: #3b82f6;
            color: #ffffff !important;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 4px;
            font-weight: bold;
            margin-top: 15px;
        }

        .footer {
            text-align: center;
            font-size: 12px;
            color: #666666;
            border-top: 1px solid #e8e4dd;
            padding-top: 20px;
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="company-name">TuyenDung.vn</div>
        <p>Thông báo Ứng viên mới</p>
    </div>

    <div class="content">
        <p>Chào nhà tuyển dụng <strong>{{ $application->job->company->name }}</strong>,</p>

        <p>Bạn vừa nhận được một hồ sơ ứng tuyển mới cho vị trí <span class="highlight">{{ $application->job->title }}</span>.</p>

        <div class="info-box">
            <p style="margin-top: 0;"><strong>Thông tin ứng viên:</strong></p>
            <ul style="margin-bottom: 0;">
                <li>Họ và tên: <strong>{{ $application->candidate->name }}</strong></li>
                <li>Email: {{ $application->candidate->email }}</li>
                <li>Thời gian nộp: {{ $application->created_at->format('d/m/Y H:i') }}</li>
            </ul>
        </div>

        @if($application->cover_letter)
        <p><strong>Thư giới thiệu (Cover Letter):</strong></p>
        <div style="font-style: italic; color: #555; border-left: 3px solid #ccc; padding-left: 10px; margin-bottom: 20px;">
            {!! nl2br(e($application->cover_letter)) !!}
        </div>
        @endif

        <p style="text-align: center;">
            <a href="{{ url('/doanh-nghiep/ung-vien/' . $application->id) }}" class="btn">Xem chi tiết hồ sơ</a>
        </p>

        <p>Theo hệ thống TuyenDung.vn, việc phản hồi ứng viên nhanh chóng sẽ giúp tăng tỷ lệ tuyển dụng thành công lên thêm 40%.</p>
    </div>

    <div class="footer">
        <p>Đây là email thông báo tự động từ hệ thống TuyenDung.vn dành cho Doanh nghiệp.</p>
        <p>&copy; {{ date('Y') }} TuyenDung.vn. All rights reserved.</p>
    </div>
</body>

</html>