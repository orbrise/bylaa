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
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            
            // Package type: 0 = Simple, 1 = Promotion, 2 = Boost
            $table->smallInteger('type')->default(0)->comment('0: Simple, 1: Promotion, 2: Boost');
            
            // Basic information
            $table->string('slug')->nullable()->unique()->comment('Package slug (URL-friendly identifier)');
            $table->string('title')->nullable()->comment('Package title (display)');
            $table->text('icon')->nullable()->comment('SVG icon code for the package');
            $table->text('short_description')->nullable()->comment('Short description');
            $table->text('description')->nullable()->comment('Full description');
            
            // For promotion and boost packages: direct price
            $table->decimal('price', 10, 2)->nullable()->comment('Price for promotion/boost package');
            $table->string('currency', 3)->nullable()->default('AED')->comment('Currency code');
            
            // For simple packages: country association
            $table->foreignId('country_id')->nullable()->constrained('countries')->onDelete('set null')->comment('Country for simple package');

            // Ribbon settings
            $table->boolean('is_ribbon')->default(false)->comment('Show ribbon');
            $table->string('ribbon_color')->nullable()->comment('Ribbon color');

            // Status and ordering
            $table->smallInteger('status')->default(1)->comment('1: Active, 0: Inactive');
            $table->integer('sort_order')->default(0)->comment('Sort order');
            $table->boolean('recommended')->default(false)->comment('Mark as recommended');
            
            $table->timestamps();

            // Indexes
            $table->index('type');
            $table->index('status');
            $table->index('country_id');
            $table->index('sort_order');
            $table->index('recommended');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
