<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Optional SVG markup for each custom field icon (e.g. three-dots default).
     */
    public function up(): void
    {
        Schema::table('custom_fields', function (Blueprint $table) {
            $table->text('icon')->nullable()->after('slug');
            $table->boolean('is_highlighted')->default(false)->after('is_filterable');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('custom_fields', function (Blueprint $table) {
            $table->dropColumn('icon');
            $table->dropColumn('is_highlighted');

        });
    }
};
