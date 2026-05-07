<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('order_items') || ! Schema::hasColumn('order_items', 'ad_package_batch_id')) {
            return;
        }

        Schema::table('order_items', function (Blueprint $table) {
            $table->index('ad_package_batch_id', 'order_items_ad_package_batch_id_idx');
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('order_items')) {
            return;
        }

        Schema::table('order_items', function (Blueprint $table) {
            $table->dropIndex('order_items_ad_package_batch_id_idx');
        });
    }
};
