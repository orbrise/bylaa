<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Check if tables need renaming (handle partial migration)
        if (Schema::hasTable('category_attributes') && !Schema::hasTable('custom_fields')) {
            Schema::rename('category_attributes', 'custom_fields');
        }
        
        if (Schema::hasTable('ad_attributes') && !Schema::hasTable('ad_custom_fields')) {
            Schema::rename('ad_attributes', 'ad_custom_fields');
        }
        
        // Get the actual foreign key constraint name dynamically
        $constraint = DB::selectOne("
            SELECT CONSTRAINT_NAME 
            FROM information_schema.KEY_COLUMN_USAGE 
            WHERE TABLE_SCHEMA = DATABASE() 
            AND TABLE_NAME = 'ad_custom_fields' 
            AND COLUMN_NAME = 'category_attribute_id' 
            AND CONSTRAINT_NAME != 'PRIMARY'
            AND REFERENCED_TABLE_NAME IS NOT NULL
        ");
        
        // Drop foreign key if it exists
        if ($constraint && isset($constraint->CONSTRAINT_NAME)) {
            DB::statement("ALTER TABLE ad_custom_fields DROP FOREIGN KEY `{$constraint->CONSTRAINT_NAME}`");
        }
        
        // Drop unique index if it exists
        $uniqueIndex = DB::selectOne("
            SELECT CONSTRAINT_NAME 
            FROM information_schema.TABLE_CONSTRAINTS 
            WHERE TABLE_SCHEMA = DATABASE() 
            AND TABLE_NAME = 'ad_custom_fields' 
            AND CONSTRAINT_TYPE = 'UNIQUE'
            AND CONSTRAINT_NAME LIKE '%ad_id%category_attribute_id%'
        ");
        
        if ($uniqueIndex && isset($uniqueIndex->CONSTRAINT_NAME)) {
            DB::statement("ALTER TABLE ad_custom_fields DROP INDEX `{$uniqueIndex->CONSTRAINT_NAME}`");
        }
        
        // Rename the column
        DB::statement('ALTER TABLE ad_custom_fields CHANGE category_attribute_id custom_field_id BIGINT UNSIGNED NOT NULL');
        
        // Re-add foreign key and unique constraint with new column name
        Schema::table('ad_custom_fields', function (Blueprint $table) {
            $table->foreign('custom_field_id')
                ->references('id')
                ->on('custom_fields')
                ->onDelete('cascade');
            $table->unique(['ad_id', 'custom_field_id']); // One value per custom field per ad
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop foreign key and unique constraint
        DB::statement('ALTER TABLE ad_custom_fields DROP FOREIGN KEY ad_custom_fields_custom_field_id_foreign');
        DB::statement('ALTER TABLE ad_custom_fields DROP INDEX ad_custom_fields_ad_id_custom_field_id_unique');
        DB::statement('ALTER TABLE ad_custom_fields CHANGE custom_field_id category_attribute_id BIGINT UNSIGNED NOT NULL');
        
        // Re-add foreign key and unique constraint with old column name
        Schema::table('ad_custom_fields', function (Blueprint $table) {
            $table->foreign('category_attribute_id')
                ->references('id')
                ->on('category_attributes')
                ->onDelete('cascade');
            $table->unique(['ad_id', 'category_attribute_id']); // One value per attribute per ad
        });
        
        // Rename tables back
        Schema::rename('ad_custom_fields', 'ad_attributes');
        Schema::rename('custom_fields', 'category_attributes');
    }
};
