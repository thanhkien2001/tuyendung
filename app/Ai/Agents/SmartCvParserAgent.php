<?php

namespace App\Ai\Agents;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\Conversational;
use Laravel\Ai\Contracts\HasStructuredOutput;
use Laravel\Ai\Contracts\HasTools;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Messages\Message;
use Laravel\Ai\Promptable;
use Stringable;
use Laravel\Ai\Attributes\Provider;
use Laravel\Ai\Attributes\Model;
use Laravel\Ai\Enums\Lab;

#[Provider(Lab::Groq)]
#[Model('llama-3.3-70b-versatile')]
class SmartCvParserAgent implements Agent, HasStructuredOutput
{
    use Promptable;

    /**
     * Get the instructions that the agent should follow.
     */
    public function instructions(): Stringable|string
    {
        return 'Bạn là một chuyên gia phân tích CV. Nhiệm vụ của bạn là bóc tách các thông tin chính xác từ văn bản CV của ứng viên. Nếu không tìm thấy thông tin phù hợp, hãy để trống hoặc null.';
    }

    /**
     * Get the agent's structured output schema definition.
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'name' => $schema->string('Họ và tên ứng viên')->nullable()->required(),
            'title' => $schema->string('Chức danh chuyên môn hoặc vị trí mong muốn (VD: Backend Developer, PHP Dev)')->nullable()->required(),
            'years_of_experience' => $schema->integer('Tổng số năm kinh nghiệm (số nguyên)')->nullable()->required(),
            'skills' => $schema->array()->items(
                $schema->string('Tên công nghệ (Laravel, React, Git, v.v.)')->required()
            )->description('Danh sách kỹ năng công nghệ cốt lõi')->nullable()->required(),
        ];
    }
}
