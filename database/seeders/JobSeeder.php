<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\JobListing;
use App\Models\CompanyProfile;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class JobSeeder extends Seeder
{
    public function run(): void
    {
        // Tạo thêm vài công ty
        $companies = [
            [
                'email' => 'tech@fpt.vn',
                'name' => 'FPT Software',
                'profile' => ['company_name' => 'FPT Software', 'industry' => 'IT', 'address' => 'Khu CNC, Quận 9, TP.HCM']
            ],
            [
                'email' => 'hr@shopee.vn',
                'name' => 'Shopee Vietnam',
                'profile' => ['company_name' => 'Shopee', 'industry' => 'E-commerce', 'address' => 'Saigon Centre, Q.1, TP.HCM']
            ],
            [
                'email' => 'tuyendung@vng.com',
                'name' => 'VNG Corporation',
                'profile' => ['company_name' => 'VNG Group', 'industry' => 'IT / Entertainment', 'address' => 'Z06 Đường số 13, Quận 7, TP.HCM']
            ],
            [
                'email' => 'hr.agency@ogilvy.com',
                'name' => 'Ogilvy Vietnam',
                'profile' => ['company_name' => 'Ogilvy', 'industry' => 'Marketing & Advertising', 'address' => 'Centec Tower, Q.3, TP.HCM']
            ]
        ];

        $companyModels = [];
        foreach ($companies as $c) {
            $user = User::firstOrCreate(
                ['email' => $c['email']],
                ['name' => $c['name'], 'role' => 'company', 'password' => Hash::make('password'), 'is_active' => true]
            );
            CompanyProfile::firstOrCreate(['user_id' => $user->id], $c['profile']);
            $companyModels[] = $user;
        }

        // Tạo 30 Jobs
        $jobs = [
            // IT & Software
            ['title' => 'Backend Node.js Developer', 'company' => 0, 'skills' => 'Node.js, Express, MongoDB, Redis, AWS', 'type' => 'full-time', 'loc' => 'TP.HCM', 'min' => 20000000, 'max' => 35000000],
            ['title' => 'Mobile App Developer (Flutter)', 'company' => 2, 'skills' => 'Flutter, Dart, Firebase, REST API, iOS, Android', 'type' => 'full-time', 'loc' => 'Hà Nội', 'min' => 15000000, 'max' => 30000000],
            ['title' => 'DevOps Engineer', 'company' => 0, 'skills' => 'Linux, Docker, Kubernetes, CI/CD, AWS, Terraform', 'type' => 'full-time', 'loc' => 'Hà Nội', 'min' => 30000000, 'max' => 50000000],
            ['title' => 'Python Backend Engineer (AI/ML)', 'company' => 0, 'skills' => 'Python, Django, FastAPI, Machine Learning, SQL', 'type' => 'full-time', 'loc' => 'TP.HCM', 'min' => 25000000, 'max' => 45000000],
            ['title' => 'Vue.js Frontend Specialist', 'company' => 2, 'skills' => 'Vue.js, Nuxt.js, JavaScript, TailwindCSS, Vuex', 'type' => 'full-time', 'loc' => 'Remote', 'min' => 18000000, 'max' => 28000000],

            // Marketing & Sales
            ['title' => 'Digital Marketing Manager', 'company' => 1, 'skills' => 'Digital Marketing, Facebook Ads, Google Ads, SEO, Analytics', 'type' => 'full-time', 'loc' => 'TP.HCM', 'min' => 30000000, 'max' => 45000000],
            ['title' => 'Content Creator / Copywriter', 'company' => 3, 'skills' => 'Video Editing, Copywriting, Social Media, TikTok, Canva', 'type' => 'full-time', 'loc' => 'TP.HCM', 'min' => 10000000, 'max' => 18000000],
            ['title' => 'Performance Marketing Executive', 'company' => 1, 'skills' => 'Performance Marketing, Data Analysis, Excel, ROI, Ads', 'type' => 'full-time', 'loc' => 'Hà Nội', 'min' => 12000000, 'max' => 20000000],
            ['title' => 'B2B Sales Representative', 'company' => 2, 'skills' => 'B2B Sales, Negotiation, CRM, Communication', 'type' => 'full-time', 'loc' => 'Đà Nẵng', 'min' => 10000000, 'max' => null],
            ['title' => 'PR & Event Coordinator', 'company' => 3, 'skills' => 'Public Relations, Event Management, Communication, Media', 'type' => 'full-time', 'loc' => 'TP.HCM', 'min' => 15000000, 'max' => 25000000],

            // Design & UI/UX
            ['title' => 'Senior UI/UX Designer', 'company' => 3, 'skills' => 'Figma, UI/UX, Wireframing, Prototyping, Adobe XD', 'type' => 'full-time', 'loc' => 'TP.HCM', 'min' => 25000000, 'max' => 40000000],
            ['title' => 'Graphic Designer 2D', 'company' => 1, 'skills' => 'Adobe Illustrator, Photoshop, Branding, Layout', 'type' => 'full-time', 'loc' => 'TP.HCM', 'min' => 10000000, 'max' => 16000000],
            ['title' => 'Product Designer', 'company' => 2, 'skills' => 'Product Design, UI/UX, User Research, Figma, Interaction Design', 'type' => 'full-time', 'loc' => 'Hà Nội', 'min' => 20000000, 'max' => 35000000],

            // Finance & Operations
            ['title' => 'Chuyên viên Kế toán Nội bộ', 'company' => 1, 'skills' => 'Kế toán, Excel, MISA, Thuế, Báo cáo tài chính', 'type' => 'full-time', 'loc' => 'TP.HCM', 'min' => 12000000, 'max' => 18000000],
            ['title' => 'Financial Analyst', 'company' => 1, 'skills' => 'Finance, Data Analysis, Modeling, Excel, SQL', 'type' => 'full-time', 'loc' => 'TP.HCM', 'min' => 20000000, 'max' => 30000000],
            ['title' => 'Logistics Coordinator', 'company' => 1, 'skills' => 'Logistics, Supply Chain, Operations, ERP, Excel', 'type' => 'full-time', 'loc' => 'Đồng Nai', 'min' => 15000000, 'max' => 22000000],

            // Others
            ['title' => 'HR Business Partner (HRBP)', 'company' => 0, 'skills' => 'Human Resources, Recruitment, Employee Relations, Labor Law', 'type' => 'full-time', 'loc' => 'TP.HCM', 'min' => 25000000, 'max' => 40000000],
            ['title' => 'Customer Success Specialist', 'company' => 2, 'skills' => 'Customer Service, Communication, CRM, Problem Solving', 'type' => 'full-time', 'loc' => 'Remote', 'min' => 10000000, 'max' => 15000000],
            ['title' => 'Thực tập sinh Lập trình iOS', 'company' => 0, 'skills' => 'Swift, iOS, Xcode, OOP', 'type' => 'internship', 'loc' => 'Hà Nội', 'min' => 3000000, 'max' => 6000000],
            ['title' => 'Business Analyst (BA)', 'company' => 0, 'skills' => 'BA, UML, SQL, Agile, Scrum, Figma', 'type' => 'full-time', 'loc' => 'TP.HCM', 'min' => 18000000, 'max' => 30000000],
            ['title' => 'Data Scientist', 'company' => 2, 'skills' => 'Python, R, Machine Learning, SQL, Big Data', 'type' => 'full-time', 'loc' => 'TP.HCM', 'min' => 35000000, 'max' => 60000000],
            ['title' => 'Giám đốc Vận hành (COO)', 'company' => 1, 'skills' => 'Operations, Management, Strategy, Leadership, Business', 'type' => 'full-time', 'loc' => 'Hà Nội', 'min' => 60000000, 'max' => 100000000],
        ];

        $now = Carbon::now();

        foreach ($jobs as $idx => $jd) {
            JobListing::create([
                'company_id' => $companyModels[$jd['company']]->id,
                'title' => $jd['title'],
                'description' => "Đội ngũ chuyên nghiệp của chúng tôi đang tìm kiếm vị trí {$jd['title']}. Tham gia cùng chúng tôi để phát triển sự nghiệp đỉnh cao với môi trường linh hoạt và lộ trình thăng tiến rõ ràng.\n\nPhúc lợi hấp dẫn, bảo hiểm sức khỏe đầy đủ, team building mỗi quý.",
                'requirements' => "Yêu cầu ứng viên có kiến thức chuyên môn tốt về: {$jd['skills']}. Có tinh thần trách nhiệm, làm việc độc lập và teamwork hiệu quả.",
                'benefits' => "13 tháng lương + Thưởng dự án. Đóng BHXH đầy đủ. Gói bảo hiểm sức khỏe Premium.",
                'skills_required' => $jd['skills'],
                'location' => $jd['loc'],
                'salary_min' => $jd['min'],
                'salary_max' => $jd['max'],
                'job_type' => $jd['type'],
                'status' => 'approved',
                'deadline' => clone $now->addDays(rand(10, 60)),
                'created_at' => clone $now->subDays(rand(1, 20)),
                'updated_at' => $now,
            ]);
        }

        $this->command->info("✅ Đã chèn thêm 22 Jobs mới đa dạng các mảng (IT, HR, Marketing, Design...).");
    }
}
