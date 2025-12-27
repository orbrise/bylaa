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
        Schema::create('ads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('categories')->onDelete('restrict');
            $table->string('title');
            $table->string('slug')->unique()->nullable();
            $table->text('description');
            $table->decimal('price', 10, 2)->nullable();
            $table->enum('condition', ['new', 'used', 'for_parts'])->nullable();
            $table->string('phone_number')->nullable();
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('postal_code')->nullable();
            $table->boolean('can_ship')->default(false);
            $table->decimal('shipping_cost', 10, 2)->nullable();
            $table->enum('status', ['draft', 'active', 'sold', 'expired', 'deleted'])->default('draft');
            $table->integer('views')->default(0);
            $table->boolean('featured')->default(false);
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            // Indexes
            $table->index('user_id');
            $table->index('category_id');
            $table->index('status');
            $table->index('created_at');
            $table->index('featured');
            $table->index(['status', 'created_at']); // Composite index for listing queries
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ads');
    }
};
