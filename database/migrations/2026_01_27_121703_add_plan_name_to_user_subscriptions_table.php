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
        Schema::table('user_subscriptions', function (Blueprint $table) {
            // Check if column doesn't exist, then add it
            if (!Schema::hasColumn('user_subscriptions', 'plan_name')) {
                $table->string('plan_name')->nullable()->after('subscription_id');
            } else {
                // If it exists, make sure it's nullable
                $table->string('plan_name')->nullable()->change();
            }
        });
        
        // Use DB facade to alter column if change() doesn't work
        if (Schema::hasColumn('user_subscriptions', 'plan_name')) {
            \Illuminate\Support\Facades\DB::statement('ALTER TABLE `user_subscriptions` MODIFY COLUMN `plan_name` VARCHAR(255) NULL');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_subscriptions', function (Blueprint $table) {
            if (Schema::hasColumn('user_subscriptions', 'plan_name')) {
                $table->dropColumn('plan_name');
            }
        });
    }
};
