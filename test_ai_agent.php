<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== TEST GROQ AI ===\n";
$profile = App\Models\CandidateProfile::with('user')->first();
$jobs = App\Models\JobListing::approved()->get();
$jobsText = $jobs->map(fn($j) => "Job ID: {$j->id}\nTitle: {$j->title}\nSkills: {$j->skills_required}")->join("\n---\n");

$prompt = <<<PROMPT
Hồ sơ ứng viên:
- Kỹ năng: {$profile->skills}
- Kinh nghiệm: {$profile->experience_years}
Danh sách việc làm:
{$jobsText}
Hãy trả về JSON danh sách (matches) chứa job_id, score (0-100), reason.
PROMPT;

try {
    $response = (new App\Ai\Agents\JobMatchingAgent)->prompt($prompt, timeout: 30);
    echo "AI Response:\n" . $response->text . "\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
