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
            $table->string('subscription_status')->default('active')->after('expires_at'); // active, suspended, expired
            $table->string('suspension_reason')->nullable()->after('subscription_status');
            $table->json('section_toggles')->nullable()->after('custom_fields');
            $table->string('og_title')->nullable()->after('google_analytics_id');
            $table->text('og_description')->nullable()->after('og_title');
            $table->string('og_image')->nullable()->after('og_description');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sites', function (Blueprint $table) {
            $table->dropColumn([
                'subscription_status',
                'suspension_reason',
                'section_toggles',
                'og_title',
                'og_description',
                'og_image',
            ]);
        });
    }
};
