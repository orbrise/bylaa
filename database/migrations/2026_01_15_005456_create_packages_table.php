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
            $table->string('name');
            $table->string('short_name')->nullable()->comment('Short name for ribbon label');
            $table->string('ribbon')->nullable()->comment('Ribbon type to show on listings');
            $table->boolean('show_badge')->default(false)->comment('Show listings with a badge in addition to ribbon');
            $table->decimal('price', 10, 2)->default(0.00);
            $table->string('currency', 3)->default('PKR')->comment('Currency code (PKR, USD, etc.)');
            $table->integer('promotion_time')->default(0)->comment('Duration to promote listings (in days)');
            $table->integer('pictures_limit')->default(5)->comment('Maximum number of pictures allowed per listing');
            $table->integer('publication_duration')->default(30)->comment('Duration to show listings (in days)');
            $table->integer('facebook_ads_duration')->nullable()->default(0)->comment('Facebook ads duration in days (0 to disable)');
            $table->integer('google_ads_duration')->nullable()->default(0)->comment('Google ads duration in days (0 to disable)');
            $table->integer('twitter_ads_duration')->nullable()->default(0)->comment('Twitter ads duration in days (0 to disable)');
            $table->integer('linkedin_ads_duration')->nullable()->default(0)->comment('LinkedIn ads duration in days (0 to disable)');
            $table->text('description')->nullable()->comment('Description for pricing page');
            $table->integer('position')->default(0)->comment('Position for ordering (higher = top, lower = bottom)');
            $table->boolean('recommended')->default(false)->comment('Mark as recommended package');
            $table->boolean('active')->default(true)->comment('Package is active');
            $table->timestamps();

            // Indexes
            $table->index('active');
            $table->index('position');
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
