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
        Schema::create('category_attributes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->string('name'); // Attribute name (e.g., "Make", "Model", "Year")
            $table->string('slug'); // URL-friendly identifier
            $table->string('type'); // text, number, select, boolean, date, etc.
            $table->text('options')->nullable(); // JSON array for select/radio options
            $table->text('validation_rules')->nullable(); // JSON for validation rules
            $table->text('help_text')->nullable(); // Help text for users
            $table->boolean('is_required')->default(false);
            $table->boolean('is_searchable')->default(true); // Can be used in search/filter
            $table->boolean('is_filterable')->default(false); // Can be used as filter
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // Indexes
            $table->index('category_id');
            $table->index('is_active');
            $table->index('sort_order');
            $table->unique(['category_id', 'slug']); // Unique slug per category
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('category_attributes');
    }
};
