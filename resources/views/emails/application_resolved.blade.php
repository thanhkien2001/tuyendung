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
            border-bottom: 2px solid #e94560;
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
            color: #e94560;
        }

        .note-box {
            background-color: #f8f7f5;
            border-left: 4px solid #e94560;
            padding: 15px;
            margin: 20px 0;
            border-radius: 0 4px 4px 0;
        }

        .status-accepted {
            color: #28a745;
            font-weight: bold;
        }

        .status-rejected {
            color: #dc3545;
            font-weight: bold;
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
        <p>Kết nối ứng viên và doanh nghiệp thông minh</p>
    </div>

    <div class="content">
        <p>Chào bạn <strong>{{ $application->candidate->name }}</strong>,</p>

        <p>Cảm ơn bạn đã quan tâm và ứng tuyển vào vị trí <span class="highlight">{{ $application->job->title }}</span> tại công ty <strong>{{ $application->job->company->companyProfile->company_name ?? $application->job->company->name }}</strong>.</p>

        <p>Chúng tôi xin thông báo trạng thái hồ sơ ứng tuyển của bạn hiện tại là:
            @if($application->status === 'accepted')
            <span class="status-accepted">Đã được chấp nhận phỏng vấn</span>.
            @else
            <span class="status-rejected">Rất tiếc, hồ sơ của bạn chưa phù hợp</span>.
            @endif
        </p>

        @if($application->company_note)
        <div class="note-box">
            <strong>Ghi chú từ bộ phận tuyển dụng:</strong><br><br>
            {!! nl2br(e($application->company_note)) !!}
        </div>
        @endif

        @if($application->status === 'accepted')
        <p>Bộ phận tuyển dụng sẽ sớm liên hệ trực tiếp với bạn qua số điện thoại hoặc email để trao đổi thêm về lịch phỏng vấn chi tiết.</p>
        <p>Hãy chú ý theo dõi các phương thức liên lạc nhé!</p>
        @else
        <p>Chúng tôi sẽ lưu trữ hồ sơ của bạn trong hệ thống và rất mong có cơ hội được hợp tác với bạn ở những vị trí phù hợp hơn trong tương lai.</p>
        @endif

        <p>Chúc bạn thật nhiều gặt hái trên con đường sự nghiệp!</p>
        <p>Trân trọng,<br>
            <strong>Đội ngũ {{ $application->job->company->companyProfile->company_name ?? $application->job->company->name }}</strong>
        </p>
    </div>

    <div class="footer">
        <p>Đây là email tự động từ hệ thống TuyenDung.vn, vui lòng không phản hồi lại email này.</p>
        <p>&copy; {{ date('Y') }} TuyenDung.vn. All rights reserved.</p>
    </div>
</body>

</html>