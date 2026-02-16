<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * When true: content applies only to this exact page (category/area).
     * When false: content is dynamic and can be used for this page and sub-pages.
     */
    public function up(): void
    {
        Schema::table('category_contents', function (Blueprint $table) {
            $table->boolean('is_specific_to_page')->default(false)->after('is_default');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('category_contents', function (Blueprint $table) {
            $table->dropColumn('is_specific_to_page');
        });
    }
};
