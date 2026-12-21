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
        Schema::table('pages', function (Blueprint $table) {
            $table->string('meta_title')->nullable()->after('slug');
            $table->string('seo_keywords')->nullable()->after('meta_description');
            $table->boolean('show_in_nav')->default(true)->after('is_published');
            $table->boolean('show_in_footer')->default(true)->after('show_in_nav');
        });

        Schema::table('sites', function (Blueprint $table) {
            $table->string('seo_keywords')->nullable()->after('og_description');
            $table->string('google_site_verification')->nullable()->after('google_analytics_id');
            $table->boolean('seo_indexable')->default(true)->after('seo_keywords');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn(['meta_title', 'seo_keywords', 'show_in_nav', 'show_in_footer']);
        });

        Schema::table('sites', function (Blueprint $table) {
            $table->dropColumn(['seo_keywords', 'google_site_verification', 'seo_indexable']);
        });
    }
};
