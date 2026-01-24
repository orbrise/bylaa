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
        Schema::create('wallet_transfer_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wallet_id')->constrained('wallets')->onDelete('cascade');
            $table->tinyInteger('type')->default(1); // 1 for topup
            $table->decimal('amount', 10, 2);
            $table->string('slip_image')->nullable();
            $table->text('reference_text')->nullable();
            $table->tinyInteger('status')->default(0); // 0=pending, 1=accept, 2=reject
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wallet_transfer_requests');
    }
};
