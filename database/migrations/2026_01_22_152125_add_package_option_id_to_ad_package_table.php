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
        Schema::table('ad_package', function (Blueprint $table) {
            $table->foreignId('package_option_id')->nullable()->after('package_id')
                ->constrained('package_options')->onDelete('set null')
                ->comment('The specific option selected from simple package (for type 0 packages)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ad_package', function (Blueprint $table) {
            $table->dropForeign(['package_option_id']);
            $table->dropColumn('package_option_id');
        });
    }
};
