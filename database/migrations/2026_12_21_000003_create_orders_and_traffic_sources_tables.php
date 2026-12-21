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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('site_id')->constrained('sites')->cascadeOnDelete();
            $table->string('order_number', 32);
            $table->string('customer_name', 150)->nullable();
            $table->string('customer_phone', 50)->nullable();
            $table->string('customer_address', 500)->nullable();
            $table->json('items');
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->decimal('delivery_fee', 10, 2)->default(0);
            $table->decimal('total', 10, 2)->default(0);
            $table->string('currency', 20)->default('ر.س');
            $table->string('coupon_code', 50)->nullable();
            $table->string('utm_source', 80)->nullable();
            $table->string('utm_campaign', 120)->nullable();
            $table->string('status', 30)->default('new');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['site_id', 'status', 'created_at'], 'orders_site_status_created_idx');
            $table->index(['site_id', 'created_at'], 'orders_site_created_idx');
            $table->index(['site_id', 'order_number'], 'orders_site_number_idx');
        });

        Schema::create('site_traffic_sources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('site_id')->constrained('sites')->cascadeOnDelete();
            $table->date('date');
            $table->string('source', 60);
            $table->string('medium', 50)->nullable();
            $table->string('campaign', 80)->default('');
            $table->unsignedInteger('visits')->default(0);
            $table->unsignedInteger('orders_count')->default(0);
            $table->unsignedInteger('leads_count')->default(0);
            $table->decimal('revenue', 12, 2)->default(0);
            $table->timestamps();

            $table->unique(['site_id', 'date', 'source', 'campaign'], 'site_traffic_sources_unique');
            $table->index(['site_id', 'date'], 'site_traffic_sources_site_date_idx');
        });

        Schema::table('leads', function (Blueprint $table) {
            if (!Schema::hasColumn('leads', 'utm_source')) {
                $table->string('utm_source', 80)->nullable()->after('status');
            }
            if (!Schema::hasColumn('leads', 'utm_campaign')) {
                $table->string('utm_campaign', 120)->nullable()->after('utm_source');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $cols = array_values(array_filter(['utm_source', 'utm_campaign'], fn ($c) => Schema::hasColumn('leads', $c)));
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });

        Schema::dropIfExists('site_traffic_sources');
        Schema::dropIfExists('orders');
    }
};
