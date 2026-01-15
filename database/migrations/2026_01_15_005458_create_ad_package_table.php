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
        Schema::create('ad_package', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ad_id')->constrained('ads')->onDelete('cascade');
            $table->foreignId('package_id')->constrained('packages')->onDelete('cascade');
            $table->timestamp('starts_at')->nullable()->comment('When the package promotion starts');
            $table->timestamp('expires_at')->nullable()->comment('When the package promotion expires');
            $table->timestamps();

            // Indexes
            $table->index('ad_id');
            $table->index('package_id');
            $table->index(['ad_id', 'package_id']);
            $table->index('expires_at');
            
            // Ensure one package per ad (or allow multiple - remove unique if multiple packages allowed)
            // $table->unique(['ad_id', 'package_id']); // Uncomment if one package per ad
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ad_package');
    }
};
