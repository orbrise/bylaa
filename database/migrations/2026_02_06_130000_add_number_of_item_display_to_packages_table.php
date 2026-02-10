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
        Schema::table('packages', function (Blueprint $table) {
            if (! Schema::hasColumn('packages', 'number_of_item_display')) {
                $table->unsignedInteger('number_of_item_display')->nullable()->after('items_in_list')
                    ->comment('Number of items to display for this package');

            }
            if (! Schema::hasColumn('packages', 'is_spotlight')) {
                $table->boolean('is_spotlight')->default(false)->after('number_of_item_display')
                    ->comment('If true, ads with this package show in SpotlightSpace (simple packages only)');
            }

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            if (Schema::hasColumn('packages', 'number_of_item_display')) {
                $table->dropColumn('number_of_item_display');
            }
            if (Schema::hasColumn('packages', 'is_spotlight')) {
                $table->dropColumn('is_spotlight');
            }
        });
    }
};
