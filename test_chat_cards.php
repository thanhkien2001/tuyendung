<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Test the ChatController logic without firing AI (simulate AI response)

$mockAiResponse = "Chào bạn! Với kỹ năng NodeJS và Express của bạn, mình đề xuất [JOB:1] và [JOB:4]. Bạn cũng có thể xem [JOB:2] nếu thích Frontend.";

$jobIds = [];
$replyText = preg_replace_callback('/\[JOB:(\d+)\]/', function ($matches) use (&$jobIds) {
    $job = App\Models\JobListing::find($matches[1]);
    if (!$job) return '';

    $jobIds[] = $job->id;
    return "<strong>{$job->title}</strong>";
}, $mockAiResponse);

$jobIds = array_unique($jobIds);
$jobIds = array_slice($jobIds, 0, 3);

echo "PARSED TEXT: " . $replyText . "\n\n";

if (!empty($jobIds)) {
    echo "GENERATING HTML FOR JOBS: " . implode(', ', $jobIds) . "\n";
    $html = "<div style='display:flex;gap:12px;overflow-x:auto;'>\n";
    foreach ($jobIds as $id) {
        $html .= "  <div class='card'>Card for Job $id</div>\n";
    }
    $html .= "</div>";

    $replyText .= "\n" . $html;
}

echo "FINAL FULL TEXT: \n" . $replyText . "\n";
