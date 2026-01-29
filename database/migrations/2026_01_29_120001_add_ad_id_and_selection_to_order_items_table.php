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
        Schema::table('order_items', function (Blueprint $table) {
            $table->foreignId('ad_id')->nullable()->after('type')->constrained('ads')->onDelete('set null');
            $table->json('selection')->nullable()->after('ad_id')
                ->comment('JSON selection for ad packages (persisted after payment)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropForeign(['ad_id']);
            $table->dropColumn(['ad_id', 'selection']);
        });
    }
};
