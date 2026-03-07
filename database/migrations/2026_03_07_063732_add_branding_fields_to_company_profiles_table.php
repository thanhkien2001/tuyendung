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
        Schema::table('company_profiles', function (Blueprint $table) {
            $table->string('banner')->nullable()->after('logo');
            $table->string('video_link')->nullable()->after('website');
            $table->json('gallery')->nullable()->after('video_link');
            $table->text('culture_description')->nullable()->after('description');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('company_profiles', function (Blueprint $table) {
            $table->dropColumn(['banner', 'video_link', 'gallery', 'culture_description']);
        });
    }
};
