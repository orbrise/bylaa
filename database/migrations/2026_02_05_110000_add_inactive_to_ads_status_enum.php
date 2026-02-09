<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Add 'inactive' to ads status enum so users can deactivate ads.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE ads MODIFY COLUMN status ENUM('draft', 'active', 'inactive', 'sold', 'expired', 'deleted') DEFAULT 'draft'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Optionally set any 'inactive' ads back to 'active' before reverting enum
        DB::table('ads')->where('status', 'inactive')->update(['status' => 'active']);
        DB::statement("ALTER TABLE ads MODIFY COLUMN status ENUM('draft', 'active', 'sold', 'expired', 'deleted') DEFAULT 'draft'");
    }
};
