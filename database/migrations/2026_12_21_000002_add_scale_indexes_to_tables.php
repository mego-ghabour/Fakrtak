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
            $table->index(['site_id', 'is_published'], 'pages_site_published_idx');
        });

        Schema::table('sites', function (Blueprint $table) {
            $table->index(['subscription_status', 'expires_at'], 'sites_status_expires_idx');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->index('role', 'users_role_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->dropIndex('pages_site_published_idx');
        });

        Schema::table('sites', function (Blueprint $table) {
            $table->dropIndex('sites_status_expires_idx');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('users_role_idx');
        });
    }
};
