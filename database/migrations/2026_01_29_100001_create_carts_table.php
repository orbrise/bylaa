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
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->uuid('ad_package_batch_id')->nullable()->comment('Batch of ad packages (one cart line per batch)');
            $table->foreignId('subscription_id')->nullable()->constrained('subscriptions')->onDelete('cascade')->comment('Upgrade subscription (account)');
            $table->decimal('price', 10, 2)->default(0);
            $table->string('currency', 10)->nullable();
            $table->timestamps();

            $table->index(['user_id', 'ad_package_batch_id']);
            $table->index(['user_id', 'subscription_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};
