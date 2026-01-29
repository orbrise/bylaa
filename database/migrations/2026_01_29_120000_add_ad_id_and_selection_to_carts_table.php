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
        Schema::table('carts', function (Blueprint $table) {
            $table->foreignId('ad_id')->nullable()->after('user_id')->constrained('ads')->onDelete('cascade')
                ->comment('Ad for pending package selection (before payment)');
            $table->json('selection')->nullable()->after('ad_id')
                ->comment('JSON: simple_packages, promotion_packages, boost_packages');
            $table->index('ad_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            $table->dropForeign(['ad_id']);
            $table->dropColumn(['ad_id', 'selection']);
        });
    }
};
