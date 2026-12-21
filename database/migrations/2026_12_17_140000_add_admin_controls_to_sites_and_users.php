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
            $table->text('admin_notes')->nullable()->after('suspension_reason');
            $table->boolean('allow_custom_css')->default(true)->after('admin_notes');
            $table->boolean('allow_custom_js')->default(false)->after('allow_custom_css');
            $table->boolean('hide_platform_branding')->default(false)->after('allow_custom_js');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sites', function (Blueprint $table) {
            $table->dropColumn([
                'admin_notes',
                'allow_custom_css',
                'allow_custom_js',
                'hide_platform_branding',
            ]);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });
    }
};
