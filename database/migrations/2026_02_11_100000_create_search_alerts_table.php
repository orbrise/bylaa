<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('search_alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('category_slug')->nullable();
            $table->string('location_slug')->nullable();
            $table->boolean('email_enabled')->default(true);
            $table->boolean('push_enabled')->default(false);
            $table->string('frequency', 20)->default('daily'); // daily, weekly, instant
            $table->timestamps();

            $table->index(['user_id', 'category_slug', 'location_slug']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('search_alerts');
    }
};
