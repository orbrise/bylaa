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
        Schema::create('promotion_package', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained('packages')->onDelete('cascade')->comment('The promotion package');
            $table->foreignId('simple_package_id')->constrained('packages')->onDelete('cascade')->comment('The simple package included in promotion');
            $table->foreignId('package_option_id')->nullable()->constrained('package_options')->onDelete('cascade')->comment('The specific option selected from simple package');
            
            // Legacy columns for backward compatibility (deprecated, use package_option_id instead)
            $table->integer('duration_value')->nullable()->comment('Override duration value for this simple package in promotion (deprecated)');
            $table->enum('duration_type', ['day', 'week', 'month', 'year'])->nullable()->comment('Override duration type for this simple package in promotion (deprecated)');
            
            $table->integer('sort_order')->default(0)->comment('Order of packages in promotion');
            $table->timestamps();

            // Indexes
            $table->index('package_id');
            $table->index('simple_package_id');
            $table->index('package_option_id');
            $table->index(['package_id', 'simple_package_id']);
            $table->index('sort_order');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promotion_package');
    }
};

