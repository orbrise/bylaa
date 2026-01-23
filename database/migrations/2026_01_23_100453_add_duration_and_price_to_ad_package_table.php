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
            $table->foreignId('parent_package_id')->nullable()->after('package_id')
                ->constrained('packages')->onDelete('cascade')
                ->comment('Parent promotion package ID if this simple package is part of a promotion');
            $table->integer('duration_value')->nullable()->after('package_option_id')
                ->comment('Duration value (e.g., 30 for 30 days)');
            $table->string('duration_type', 20)->nullable()->after('duration_value')
                ->comment('Duration type (e.g., days, weeks, months)');
            $table->decimal('price', 10, 2)->nullable()->after('duration_type')
                ->comment('Price at the time of purchase');
            $table->string('currency', 10)->nullable()->after('price')
                ->comment('Currency at the time of purchase');
                
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ad_package', function (Blueprint $table) {
            $table->dropColumn(['duration_value', 'duration_type', 'price', 'currency']);
            $table->dropForeign(['parent_package_id']);
            $table->dropColumn('parent_package_id');
        });
    }
};
