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
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('plan_name');
            $table->string('plan_type')->default('monthly'); // monthly, yearly, lifetime
            $table->decimal('price', 10, 2);
            $table->string('status')->default('pending'); // active, cancelled, expired, pending, suspended
            $table->string('payment_status')->default('pending'); // paid, pending, failed, refunded
            $table->string('billing_cycle')->default('monthly'); // monthly, yearly
            $table->boolean('auto_renew')->default(true);
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
