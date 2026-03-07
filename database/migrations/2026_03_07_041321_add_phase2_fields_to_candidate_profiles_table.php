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
        Schema::table('candidate_profiles', function (Blueprint $table) {
            $table->boolean('is_seeking')->default(true)->after('cv_file'); // Allows toggling active seeking status
            $table->json('blocked_companies')->nullable()->after('is_seeking'); // Companies blocked from viewing profile
            $table->string('github_link')->nullable()->after('blocked_companies');
            $table->string('behance_link')->nullable()->after('github_link');
            $table->json('portfolio_links')->nullable()->after('behance_link');
            $table->json('parsed_cv_data')->nullable()->after('portfolio_links'); // Stores extracted data from PDF
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('candidate_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'is_seeking',
                'blocked_companies',
                'github_link',
                'behance_link',
                'portfolio_links',
                'parsed_cv_data'
            ]);
        });
    }
};
