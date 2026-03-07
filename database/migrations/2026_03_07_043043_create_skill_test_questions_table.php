<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('skill_test_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('skill_test_id')->constrained()->cascadeOnDelete();
            $table->text('question_text');
            $table->json('options'); // ['A' => '..', 'B' => '..', 'C' => '..', 'D' => '..']
            $table->string('correct_option'); // 'A', 'B', 'C', or 'D'
            $table->integer('points')->default(10);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('skill_test_questions');
    }
};
