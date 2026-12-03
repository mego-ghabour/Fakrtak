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
        Schema::create('sites', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('theme')->default('corporate');
            $table->string('business_name');
            $table->string('tagline')->nullable();
            
            // Hero Section
            $table->string('hero_badge')->nullable(); // e.g. "الخيار الأول للشركات"
            $table->text('hero_description')->nullable();
            $table->string('hero_image')->nullable();
            $table->string('cta_text')->nullable(); // e.g. "تواصل معنا الآن"
            $table->string('cta_url')->nullable();

            // About Section
            $table->string('about_title')->nullable();
            $table->text('about_text')->nullable();
            $table->string('about_image')->nullable();

            // Branding & Design
            $table->string('logo')->nullable();
            $table->string('primary_color')->default('#2563eb');
            $table->string('secondary_color')->default('#1e293b');
            $table->string('font_family')->default('Cairo');

            // Contact Info
            $table->string('phone')->nullable();
            $table->string('whatsapp')->nullable();
            $table->string('email')->nullable();
            $table->string('address')->nullable();
            $table->text('map_iframe')->nullable();
            $table->string('working_hours')->nullable();

            // Structured Content (JSON)
            $table->json('social_links')->nullable();
            $table->json('features')->nullable();
            $table->json('services')->nullable();
            $table->json('testimonials')->nullable();
            $table->json('gallery')->nullable();
            $table->json('custom_fields')->nullable();

            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sites');
    }
};
