<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Admin configures boost packages: which scopes (city, nationwide, category) and items_in_list.
     * At purchase, we snapshot package config into ad_package.boost_options.
     */
    public function up(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            if (! Schema::hasColumn('packages', 'boost_options')) {
                $table->json('boost_options')->nullable()->after('sort_order')
                    ->comment('Boost packages: ["city","nationwide","category"] - admin selected');
            }
            if (! Schema::hasColumn('packages', 'items_in_list')) {
                $table->unsignedInteger('items_in_list')->nullable()->after('boost_options')
                    ->comment('How many ads from this package to display in list');
            }
        });

        Schema::table('ad_package', function (Blueprint $table) {
            if (! Schema::hasColumn('ad_package', 'boost_options')) {
                $table->json('boost_options')->nullable()->after('currency')
                    ->comment('Snapshot at purchase: ["city","nationwide","category"] from package');
            }
            if (! Schema::hasColumn('ad_package', 'items_in_list')) {
                $table->unsignedInteger('items_in_list')->nullable()->after('boost_options')
                    ->comment('Snapshot at purchase: how many ads from this package in list');
            }
        });
    }

    public function down(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            if (Schema::hasColumn('packages', 'items_in_list')) {
                $table->dropColumn('items_in_list');
            }
            if (Schema::hasColumn('packages', 'boost_options')) {
                $table->dropColumn('boost_options');
            }
        });

        Schema::table('ad_package', function (Blueprint $table) {
            if (Schema::hasColumn('ad_package', 'items_in_list')) {
                $table->dropColumn('items_in_list');
            }
            if (Schema::hasColumn('ad_package', 'boost_options')) {
                $table->dropColumn('boost_options');
            }
        });
    }
};
