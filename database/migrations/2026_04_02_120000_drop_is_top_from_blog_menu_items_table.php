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
        if (! Schema::hasTable('blog_menu_items')) {
            return;
        }

        if (Schema::hasColumn('blog_menu_items', 'is_top')) {
            Schema::table('blog_menu_items', function (Blueprint $table) {
                $table->dropColumn('is_top');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('blog_menu_items')) {
            return;
        }

        if (! Schema::hasColumn('blog_menu_items', 'is_top')) {
            Schema::table('blog_menu_items', function (Blueprint $table) {
                $table->boolean('is_top')->default(false)->after('sort_order');
            });
        }
    }
};
