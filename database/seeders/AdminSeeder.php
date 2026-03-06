<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\CandidateProfile;
use App\Models\CompanyProfile;
use App\Models\JobListing;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::firstOrCreate(
            ['email' => 'admin@tuyendung.vn'],
            [
                'name' => 'Quản trị viên',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        // Demo company
        $company = User::firstOrCreate(
            ['email' => 'hr@techcorp.vn'],
            [
                'name' => 'TechCorp Vietnam',
                'password' => Hash::make('password'),
                'role' => 'company',
                'is_active' => true,
            ]
        );

        $companyProfile = CompanyProfile::firstOrCreate(
            ['user_id' => $company->id],
            [
                'company_name' => 'TechCorp Vietnam',
                'description' => 'Công ty công nghệ hàng đầu Việt Nam, chuyên phát triển phần mềm doanh nghiệp và giải pháp AI.',
                'address' => '123 Nguyễn Huệ, Q.1, TP.HCM',
                'industry' => 'Công nghệ thông tin',
                'company_size' => '51-200',
                'website' => 'https://techcorp.vn',
            ]
        );

        // Sample jobs
        $sampleJobs = [
            [
                'title' => 'Senior Laravel Developer',
                'description' => 'Chúng tôi cần một Senior Laravel Developer có kinh nghiệm xây dựng hệ thống backend phức tạp, làm việc với API RESTful và tích hợp các dịch vụ bên thứ ba.',
                'requirements' => "- Có ít nhất 3 năm kinh nghiệm với Laravel\n- Thành thạo MySQL, Redis\n- Kinh nghiệm với Docker, CI/CD\n- Hiểu biết về design patterns",
                'benefits' => "- Lương cạnh tranh từ 25-40 triệu\n- Thưởng hiệu suất hàng quý\n- Bảo hiểm sức khỏe cao cấp\n- Làm việc flexible",
                'skills_required' => 'PHP, Laravel, MySQL, Redis, Docker, Git, REST API',
                'location' => 'TP.HCM',
                'salary_min' => 25000000,
                'salary_max' => 40000000,
                'job_type' => 'full-time',
                'status' => 'approved',
                'deadline' => now()->addMonths(2),
            ],
            [
                'title' => 'Frontend Developer (React)',
                'description' => 'Vị trí Frontend Developer tập trung vào xây dựng giao diện người dùng hiện đại với React.js, TypeScript và các công nghệ web mới nhất.',
                'requirements' => "- 2+ năm kinh nghiệm ReactJS\n- Biết TypeScript\n- Familiar với Git, REST API\n- CSS/SCSS thành thạo",
                'benefits' => "- Lương 15-25 triệu\n- Remote 2 ngày/tuần\n- Môi trường year code chất lượng cao",
                'skills_required' => 'React, TypeScript, JavaScript, CSS, Git, REST API',
                'location' => 'Hà Nội',
                'salary_min' => 15000000,
                'salary_max' => 25000000,
                'job_type' => 'full-time',
                'status' => 'approved',
                'deadline' => now()->addMonths(1),
            ],
            [
                'title' => 'Thực tập sinh Marketing',
                'description' => 'Cơ hội thực tập tuyệt vời tại bộ phận Digital Marketing. Bạn sẽ được học và thực hành các kỹ năng marketing thực tế.',
                'requirements' => "- Sinh viên năm 3-4 chuyên ngành Marketing\n- Biết sử dụng Facebook Ads, Google Ads cơ bản\n- Sáng tạo, chịu học hỏi",
                'benefits' => "- Phụ cấp 3-5 triệu/tháng\n- Cơ hội được ký hợp đồng chính thức\n- Được đào tạo bài bản",
                'skills_required' => 'Marketing, Facebook Ads, Google Ads, Canva, Excel',
                'location' => 'TP.HCM',
                'salary_min' => 3000000,
                'salary_max' => 5000000,
                'job_type' => 'internship',
                'status' => 'approved',
                'deadline' => now()->addWeeks(3),
            ],
            [
                'title' => 'Data Analyst',
                'description' => 'Tìm kiếm Data Analyst có kinh nghiệm phân tích dữ liệu kinh doanh, xây dựng dashboard và báo cáo phục vụ quyết định chiến lược.',
                'requirements' => "- 2+ năm kinh nghiệm phân tích dữ liệu\n- Thành thạo Python, SQL\n- Biết Power BI hoặc Tableau\n- Tư duy phân tích tốt",
                'benefits' => "- Lương 18-28 triệu\n- Dự án AI thú vị\n- Team trẻ năng động",
                'skills_required' => 'Python, SQL, Excel, Power BI, Tableau, Statistics',
                'location' => 'Remote',
                'salary_min' => 18000000,
                'salary_max' => 28000000,
                'job_type' => 'full-time',
                'status' => 'pending',
            ],
        ];

        foreach ($sampleJobs as $jobData) {
            JobListing::firstOrCreate(
                ['title' => $jobData['title'], 'company_id' => $company->id],
                $jobData + ['company_id' => $company->id]
            );
        }

        // Demo candidate
        $candidate = User::firstOrCreate(
            ['email' => 'candidate@tuyendung.vn'],
            [
                'name' => 'Nguyễn Văn Bình',
                'password' => Hash::make('password'),
                'role' => 'candidate',
                'is_active' => true,
            ]
        );

        CandidateProfile::firstOrCreate(
            ['user_id' => $candidate->id],
            [
                'title' => 'Full-stack Developer',
                'summary' => 'Lập trình viên với 2 năm kinh nghiệm phát triển web với Laravel và ReactJS. Đam mê công nghệ mới và giải quyết vấn đề phức tạp.',
                'skills' => 'PHP, Laravel, React, JavaScript, MySQL, Git, Docker',
                'education' => 'Đại học Bách Khoa TP.HCM - Kỹ thuật máy tính',
                'experience_years' => '2 năm',
                'expected_salary' => '15-20 triệu VNĐ',
                'location' => 'TP.HCM',
            ]
        );

        $this->command->info('✅ Admin: admin@tuyendung.vn / password');
        $this->command->info('✅ Company: hr@techcorp.vn / password');
        $this->command->info('✅ Candidate: candidate@tuyendung.vn / password');
    }
}
