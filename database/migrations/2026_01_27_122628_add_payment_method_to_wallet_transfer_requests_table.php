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
        Schema::table('wallet_transfer_requests', function (Blueprint $table) {
            $table->string('payment_method')->nullable()->after('amount'); // 'whatsapp' or 'card'
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('wallet_transfer_requests', function (Blueprint $table) {
            $table->dropColumn('payment_method');
        });
    }
};
