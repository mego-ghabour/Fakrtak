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
        Schema::table('sites', function (Blueprint $table) {
            $table->string('meta_pixel_id')->nullable()->after('custom_header_scripts');
            $table->string('snapchat_pixel_id')->nullable()->after('meta_pixel_id');
            $table->string('tiktok_pixel_id')->nullable()->after('snapchat_pixel_id');
            $table->string('google_analytics_id')->nullable()->after('tiktok_pixel_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sites', function (Blueprint $table) {
            $table->dropColumn([
                'meta_pixel_id',
                'snapchat_pixel_id',
                'tiktok_pixel_id',
                'google_analytics_id',
            ]);
        });
    }
};
