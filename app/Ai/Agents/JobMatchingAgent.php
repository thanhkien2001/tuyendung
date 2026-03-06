<?php

namespace App\Ai\Agents;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Attributes\Provider;
use Laravel\Ai\Attributes\Model;
use Laravel\Ai\Attributes\Temperature;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\HasStructuredOutput;
use Laravel\Ai\Enums\Lab;
use Laravel\Ai\Promptable;
use Stringable;

#[Provider(Lab::Groq)]
#[Model('llama-3.3-70b-versatile')]
#[Temperature(0.3)]
class JobMatchingAgent implements Agent, HasStructuredOutput
{
    use Promptable;

    /**
     * Get the instructions that the agent should follow.
     */
    public function instructions(): Stringable|string
    {
        return <<<'INSTRUCTIONS'
        Bạn là một chuyên gia tuyển dụng AI, giúp đánh giá mức độ phù hợp giữa hồ sơ ứng viên và các vị trí việc làm.

        Nhiệm vụ của bạn:
        1. Phân tích kỹ năng và kinh nghiệm của ứng viên
        2. So sánh với yêu cầu của từng công việc
        3. Chấm điểm phù hợp từ 0-100 cho mỗi công việc
        4. Đưa ra lý do ngắn gọn tại sao phù hợp hoặc không phù hợp
        5. Trả về dữ liệu theo đúng cấu trúc JSON được yêu cầu

        Hãy phân tích khách quan và chính xác. Ưu tiên các công việc phù hợp kỹ năng nhất.
        INSTRUCTIONS;
    }

    /**
     * Get the agent's structured output schema definition.
     */
    public function schema(JsonSchema $schema): array
    {
        // Build an object type for each match item
        $matchItemSchema = $schema->object([
            'job_id' => $schema->integer()->required(),
            'score' => $schema->integer()->min(0)->max(100)->required(),
            'reason' => $schema->string()->required(),
        ])->required();

        return [
            'matches' => $schema->array()->items($matchItemSchema)->required(),
        ];
    }
}
