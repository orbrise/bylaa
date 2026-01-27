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
        // Only add foreign key if subscriptions table exists
        if (Schema::hasTable('user_subscriptions') && Schema::hasTable('subscriptions')) {
            Schema::table('user_subscriptions', function (Blueprint $table) {
                // First, check if column exists, if not add it
                if (!Schema::hasColumn('user_subscriptions', 'subscription_id')) {
                    $table->unsignedBigInteger('subscription_id')->nullable()->after('user_id');
                }
                
                // Then check if foreign key doesn't exist and add it
                if (!$this->foreignKeyExists('user_subscriptions', 'user_subscriptions_subscription_id_foreign')) {
                    $table->foreign('subscription_id')
                        ->references('id')
                        ->on('subscriptions')
                        ->onDelete('cascade');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('user_subscriptions')) {
            Schema::table('user_subscriptions', function (Blueprint $table) {
                $table->dropForeign(['subscription_id']);
            });
        }
    }

    /**
     * Check if foreign key exists
     */
    private function foreignKeyExists(string $table, string $foreignKey): bool
    {
        $connection = Schema::getConnection();
        $databaseName = $connection->getDatabaseName();
        
        $result = $connection->select(
            "SELECT CONSTRAINT_NAME 
             FROM information_schema.KEY_COLUMN_USAGE 
             WHERE TABLE_SCHEMA = ? 
             AND TABLE_NAME = ? 
             AND CONSTRAINT_NAME = ?",
            [$databaseName, $table, $foreignKey]
        );
        
        return count($result) > 0;
    }
};
