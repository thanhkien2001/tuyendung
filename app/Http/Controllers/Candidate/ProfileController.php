<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = auth()->user();
        $profile = $user->candidateProfile;
        return view('candidate.profile', compact('user', 'profile'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'avatar' => ['nullable', 'image', 'max:2048'],
            'title' => ['nullable', 'string', 'max:255'],
            'summary' => ['nullable', 'string', 'max:2000'],
            'skills' => ['nullable', 'string', 'max:1000'],
            'education' => ['nullable', 'string', 'max:500'],
            'experience_years' => ['nullable', 'string', 'max:50'],
            'expected_salary' => ['nullable', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:255'],
            'cv_file' => ['nullable', 'mimes:pdf,doc,docx', 'max:5120'],
            'is_seeking' => ['nullable', 'boolean'],
            'github_link' => ['nullable', 'string', 'max:255', 'url'],
            'behance_link' => ['nullable', 'string', 'max:255', 'url'],
        ], [
            'avatar.image' => 'File avatar phải là hình ảnh',
            'avatar.max' => 'Avatar không được lớn hơn 2MB',
            'cv_file.mimes' => 'CV phải là file PDF, DOC hoặc DOCX',
            'cv_file.max' => 'CV không được lớn hơn 5MB',
            'github_link.url' => 'Link GitHub không hợp lệ',
            'behance_link.url' => 'Link Behance không hợp lệ',
        ]);

        $user = auth()->user();

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $user->update(['avatar' => $avatarPath]);
        }

        $user->update([
            'name' => $request->name,
            'phone' => $request->phone,
        ]);

        $profileData = [
            'title' => $request->title,
            'summary' => $request->summary,
            'skills' => $request->skills,
            'education' => $request->education,
            'experience_years' => $request->experience_years,
            'expected_salary' => $request->expected_salary,
            'location' => $request->location,
            'is_seeking' => $request->has('is_seeking'),
            'github_link' => $request->github_link,
            'behance_link' => $request->behance_link,
        ];


        // Handle CV file upload
        if ($request->hasFile('cv_file')) {
            $cvPath = $request->file('cv_file')->store('cvs', 'public');
            $profileData['cv_file'] = $cvPath;

            if ($request->file('cv_file')->getClientOriginalExtension() === 'pdf') {
                try {
                    $parser = new \Smalot\PdfParser\Parser();
                    $pdf = $parser->parseFile(storage_path("app/public/{$cvPath}"));
                    $text = $pdf->getText();

                    if (!empty(trim($text))) {
                        $text = mb_substr($text, 0, 10000); // Limit text length

                        $schema = [
                            'name' => 'string, Tên ứng viên',
                            'title' => 'string, Chức danh chuyên môn / Vị trí',
                            'years_of_experience' => 'integer, Số năm kinh nghiệm làm việc (tính bằng số nguyên)',
                            'skills' => 'array of strings, Danh sách các kỹ năng cốt lõi (frameworks, ngôn ngữ)',
                        ];

                        $parsedData = \Laravel\Ai\Facades\Ai::object(
                            "Bóc tách thông tin từ nội dung CV PDF. Trả về đúng định dạng yêu cầu. Nội dung CV:\n\n" . $text,
                            $schema
                        );

                        if ($parsedData) {
                            $profileData['parsed_cv_data'] = $parsedData;

                            // Auto-fill some fields if they are currently completely empty
                            if (empty($profileData['skills']) && !empty($parsedData['skills'])) {
                                $profileData['skills'] = implode(', ', $parsedData['skills']);
                            }
                            if (empty($profileData['experience_years']) && !empty($parsedData['years_of_experience'])) {
                                $profileData['experience_years'] = $parsedData['years_of_experience'] . ' năm';
                            }
                            if (empty($profileData['title']) && !empty($parsedData['title'])) {
                                $profileData['title'] = $parsedData['title'];
                            }
                        }
                    }
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error('Lỗi phân tích CV PDF: ' . $e->getMessage());
                }
            }
        }

        $user->candidateProfile()->updateOrCreate(
            ['user_id' => $user->id],
            $profileData
        );

        return back()->with('success', 'Cập nhật hồ sơ thành công!');
    }
}
