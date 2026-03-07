<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\JobListing;
use App\Models\CandidateProfile;
use App\Models\Application;
use Illuminate\Support\Str;

class ShopeeKanbanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $shopeeHr = User::where('email', 'hr@shopee.vn')->first();

        if (!$shopeeHr) {
            $this->command->error('Tài khoản hr@shopee.vn không tồn tại. Vui lòng chạy seeder cơ bản trước.');
            return;
        }

        // Tạo 1 Job nếu chưa có, hoặc lấy Job đầu tiên
        $job = JobListing::firstOrCreate(
            ['company_id' => $shopeeHr->id, 'title' => 'Senior Fullstack Engineer (VueJS/Laravel)'],
            [
                'description' => 'Mô tả công việc ảo cho Shopee',
                'requirements' => 'Yêu cầu 3+ năm kinh nghiệm',
                'benefits' => 'Lương 2000$ - 3000$',
                'salary_min' => 2000,
                'salary_max' => 3000,
                'location' => 'Hà Nội',
                'status' => 'approved',
                'deadline' => now()->addDays(30),
            ]
        );

        $fakeCandidates = [
            ['name' => 'Nguyễn Minh Hiếu', 'email' => 'hieunguyen1@example.com', 'title' => 'Backend Developer', 'skills' => ['Laravel', 'MySQL', 'Redis']],
            ['name' => 'Trần Thị Thảo', 'email' => 'thaotran2@example.com', 'title' => 'Frontend ReactJS', 'skills' => ['ReactJS', 'TailwindCSS']],
            ['name' => 'Lê Quốc Việt', 'email' => 'vietle3@example.com', 'title' => 'Fullstack Node/Vue', 'skills' => ['VueJS', 'NodeJS', 'MongoDB']],
            ['name' => 'Phạm Văn Thành', 'email' => 'thanhpham4@example.com', 'title' => 'Senior DevOps', 'skills' => ['Docker', 'Kubernetes', 'AWS']],
            ['name' => 'Hoàng Ngọc Ánh', 'email' => 'anhhoang5@example.com', 'title' => 'UI/UX Designer', 'skills' => ['Figma', 'Adobe XD']],
            ['name' => 'Đỗ Xuân Tùng', 'email' => 'tungdo6@example.com', 'title' => 'System Architect', 'skills' => ['Microservices', 'Go', 'PostgreSQL']],
            ['name' => 'Bùi Tuấn Anh', 'email' => 'tuanbui7@example.com', 'title' => 'PHP Developer', 'skills' => ['Laravel', 'Symfony']],
            ['name' => 'Vũ Hải Yến', 'email' => 'yenvu8@example.com', 'title' => 'QA/Tester', 'skills' => ['Manual Testing', 'Cypress']],
        ];

        $statuses = ['reviewing', 'accepted', 'rejected'];

        foreach ($fakeCandidates as $key => $fakeCandidate) {
            // Generate user
            $candidateUser = User::firstOrCreate(
                ['email' => $fakeCandidate['email']],
                [
                    'name' => $fakeCandidate['name'],
                    'password' => bcrypt('password'),
                    'role' => 'candidate',
                    'email_verified_at' => now(),
                ]
            );

            // Generate profile
            CandidateProfile::firstOrCreate(
                ['user_id' => $candidateUser->id],
                [
                    'title' => $fakeCandidate['title'],
                    'experience_years' => rand(1, 5),
                    'skills' => implode(', ', $fakeCandidate['skills']),
                    'cv_file' => 'dummy/cv_' . Str::random(5) . '.pdf',
                ]
            );

            // Generate application
            $status = $statuses[$key % 3]; // Phân bổ đều status

            Application::firstOrCreate(
                ['job_id' => $job->id, 'candidate_id' => $candidateUser->id],
                [
                    'cover_letter' => 'Tôi rất mong muốn được làm việc tại Shopee. Tôi có kinh nghiệm ' . rand(1, 4) . ' năm ở vị trí tương đương.',
                    'status' => $status,
                    'created_at' => now()->subDays(rand(1, 10))->subHours(rand(1, 24)),
                ]
            );
        }

        $this->command->info('Đã seed thành công dải dữ liệu Ứng viên (Kanban Board) cho hr@shopee.vn');
    }
}
