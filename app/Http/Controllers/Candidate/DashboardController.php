<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Ai\Agents\JobMatchingAgent;
use App\Models\JobListing;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();
        $profile = $user->candidateProfile;

        $applications = $user->applications()
            ->with('job.company.companyProfile')
            ->latest()
            ->get();

        $aiSuggestions = [];
        $aiAvailable = false;

        // Call AI only if profile has skills
        if ($profile && !empty($profile->skills)) {
            try {
                $aiSuggestions = $this->getAiJobSuggestions($profile);
                $aiAvailable = true;
            } catch (\Exception $e) {
                Log::warning('AI job suggestion failed: ' . $e->getMessage());
                // Fallback: keyword-based matching
                $aiSuggestions = $this->getKeywordBasedSuggestions($profile);
            }
        }

        $latestJobs = JobListing::approved()->with('company.companyProfile')->latest()->limit(5)->get();

        return view('candidate.dashboard', compact('user', 'profile', 'applications', 'aiSuggestions', 'latestJobs', 'aiAvailable'));
    }

    /**
     * Get AI-powered job suggestions using Gemini.
     */
    private function getAiJobSuggestions($profile): array
    {
        $jobs = JobListing::approved()
            ->with('company.companyProfile')
            ->latest()
            ->limit(20)
            ->get();

        if ($jobs->isEmpty()) {
            return [];
        }

        $jobsText = $jobs->map(function ($job) {
            return "Job ID: {$job->id}\nVị trí: {$job->title}\nMô tả: {$job->description}\nKỹ năng yêu cầu: {$job->skills_required}\nLoại: {$job->job_type_label}\nĐịa điểm: {$job->location}";
        })->join("\n---\n");

        $prompt = <<<PROMPT
        Hồ sơ ứng viên:
        - Tên: {$profile->user->name}
        - Kỹ năng: {$profile->skills}
        - Kinh nghiệm: {$profile->experience_years} năm
        - Vị trí mong muốn: {$profile->title}
        - Học vấn: {$profile->education}

        Danh sách công việc cần đánh giá:
        {$jobsText}

        Hãy chấm điểm phù hợp cho mỗi công việc và trả về top 6 công việc có điểm cao nhất.
        PROMPT;

        // Call AI with 30s timeout to avoid hanging on rate limit / network issues
        $response = (new JobMatchingAgent)->prompt($prompt, timeout: 30);

        // AgentResponse->text contains raw JSON string for structured output
        $decoded = json_decode($response->text, true);
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
            Log::warning('AI response JSON decode failed: ' . $response->text);
            return [];
        }
        $matches = $decoded['matches'] ?? [];

        // Filter score >= 60
        $matches = array_filter($matches, fn($match) => $match['score'] >= 60);

        // Sort by score descending, take top 6
        usort($matches, fn($a, $b) => $b['score'] - $a['score']);
        $matches = array_slice($matches, 0, 6);

        // Attach actual job models
        $jobsById = $jobs->keyBy('id');
        $suggestions = [];

        foreach ($matches as $match) {
            if (isset($jobsById[$match['job_id']])) {
                $suggestions[] = [
                    'job'    => $jobsById[$match['job_id']],
                    'score'  => $match['score'],
                    'reason' => $match['reason'],
                ];
            }
        }

        return $suggestions;
    }

    /**
     * Fallback: score jobs by keyword overlap with candidate skills.
     */
    private function getKeywordBasedSuggestions($profile): array
    {
        $candidateSkills = array_map(
            fn($s) => strtolower(trim($s)),
            explode(',', $profile->skills)
        );

        $jobs = JobListing::approved()
            ->with('company.companyProfile')
            ->latest()
            ->limit(20)
            ->get();

        $scored = $jobs->map(function ($job) use ($candidateSkills) {
            $jobSkills = array_map(
                fn($s) => strtolower(trim($s)),
                explode(',', $job->skills_required ?? '')
            );

            if (empty($jobSkills) || $jobSkills === ['']) {
                $score = 30; // base score
            } else {
                $matched = count(array_intersect($candidateSkills, $jobSkills));
                $total   = count(array_unique(array_merge($candidateSkills, $jobSkills)));
                $score   = $total > 0 ? (int) round($matched / $total * 100) : 0;
                // Boost score a bit to make it more realistic
                $score = min(95, $score + 15);
            }

            $matchedSkills = array_intersect($candidateSkills, array_map(fn($s) => strtolower(trim($s)), explode(',', $job->skills_required ?? '')));
            $reason = !empty($matchedSkills)
                ? 'Kỹ năng phù hợp: ' . implode(', ', array_slice($matchedSkills, 0, 3))
                : 'Vị trí phù hợp với hồ sơ của bạn.';

            return ['job' => $job, 'score' => $score, 'reason' => $reason];
        })->filter(fn($item) => $item['score'] >= 60)
            ->sortByDesc('score')
            ->take(6)
            ->values()
            ->toArray();

        return $scored;
    }
}
