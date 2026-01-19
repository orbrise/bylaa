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
        Schema::create('package_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained('packages')->onDelete('cascade');
            $table->integer('duration_value')->comment('Duration number (e.g., 1, 2, 3)');
            $table->enum('duration_type', ['day', 'week', 'month', 'year'])->comment('Duration type');
            $table->decimal('price', 10, 2)->comment('Price for this duration');
            $table->string('currency', 3)->default('AED')->comment('Currency code');
            $table->integer('sort_order')->default(0)->comment('Sort order for display');
            $table->timestamps();

            // Indexes
            $table->index('package_id');
            $table->index('sort_order');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('package_options');
    }
};

