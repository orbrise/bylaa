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
        Schema::create('ad_attributes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ad_id')->constrained('ads')->onDelete('cascade');
            $table->foreignId('category_attribute_id')->constrained('category_attributes')->onDelete('cascade');
            $table->text('value')->nullable(); // Store value as text (can be JSON for complex types)
            $table->string('value_text')->nullable(); // For text search indexing
            $table->decimal('value_number', 15, 2)->nullable(); // For numeric values
            $table->date('value_date')->nullable(); // For date values
            $table->boolean('value_boolean')->nullable(); // For boolean values
            $table->timestamps();

            // Indexes
            $table->index('ad_id');
            $table->index('category_attribute_id');
            $table->index('value_text'); // For text search
            $table->index('value_number'); // For numeric filtering
            $table->index('value_date'); // For date filtering
            $table->index('value_boolean'); // For boolean filtering
            $table->unique(['ad_id', 'category_attribute_id']); // One value per attribute per ad
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ad_attributes');
    }
};
