<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('candidate_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title')->nullable(); // "Junior Developer", etc.
            $table->text('summary')->nullable();
            $table->text('skills')->nullable(); // comma-separated or JSON
            $table->string('education')->nullable();
            $table->string('experience_years')->nullable();
            $table->string('expected_salary')->nullable();
            $table->string('location')->nullable();
            $table->string('cv_file')->nullable(); // uploaded CV file
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('candidate_profiles');
    }
};
