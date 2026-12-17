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
            $table->index(['subscription_status', 'is_published'], 'sites_status_published_idx');
            $table->index('theme', 'sites_theme_idx');
            $table->index('business_type', 'sites_business_type_idx');
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->index(['site_id', 'status'], 'leads_site_status_idx');
            $table->index(['site_id', 'created_at'], 'leads_site_created_idx');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->index(['site_id', 'is_available', 'sort_order'], 'products_site_avail_sort_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sites', function (Blueprint $table) {
            $table->dropIndex('sites_status_published_idx');
            $table->dropIndex('sites_theme_idx');
            $table->dropIndex('sites_business_type_idx');
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->dropIndex('leads_site_status_idx');
            $table->dropIndex('leads_site_created_idx');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('products_site_avail_sort_idx');
        });
    }
};
