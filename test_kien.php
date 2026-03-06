<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$user = \App\Models\User::where('name', 'like', '%Chế Thanh Kiên%')->first();
if (!$user) {
    echo "Không tìm thấy user ứng viên nào tên chứa 'Chế Thanh Kiên'.\n";
    exit(0);
}
$profile = $user->candidateProfile;
echo "User: {$user->name}\n";
echo "Skills của ứng viên: " . ($profile ? $profile->skills : 'Trống') . "\n\n";

$job = \App\Models\JobListing::find(1);
if (!$job) {
    echo "Không tìm thấy Job ID 1.\n";
    exit(0);
}
echo "Job: {$job->title}\n";
echo "Skills yêu cầu: {$job->skills_required}\n\n";

if ($profile && $profile->skills) {
    $candidateSkills = array_map(fn($s) => strtolower(trim($s)), explode(',', $profile->skills));
    $jobSkills = array_map(fn($s) => strtolower(trim($s)), explode(',', $job->skills_required ?? ''));
    $matched = array_intersect($candidateSkills, $jobSkills);
    $total = array_unique(array_merge($candidateSkills, $jobSkills));

    echo "--- Tính toán Fallback Match ---\n";
    echo "Ứng viên có " . count($candidateSkills) . " kỹ năng.\n";
    echo "Job yêu cầu " . count($jobSkills) . " kỹ năng.\n";

    echo "Số kỹ năng khớp: " . count($matched) . " (" . implode(', ', $matched) . ")\n";
    echo "Tổng số lượng kỹ năng khác nhau: " . count($total) . "\n";

    $baseScore = count($total) > 0 ? (int) round(count($matched) / count($total) * 100) : 0;
    echo "Điểm gốc (Khớp / Tổng * 100): {$baseScore}%\n";

    $finalScore = min(95, $baseScore + 15);
    echo "Điểm cuối cùng (+15 bonus): {$finalScore}%\n";
}
