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
        Schema::table('blog_posts', function (Blueprint $table) {
            $table->foreignId('blog_category_id')->nullable()->after('slug')->constrained('blog_categories')->nullOnDelete();
            $table->boolean('is_featured')->default(false)->after('is_published');

            $table->index(['blog_category_id', 'is_published']);
            $table->index(['is_featured', 'is_published']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('blog_posts', function (Blueprint $table) {
            $table->dropIndex(['blog_category_id', 'is_published']);
            $table->dropIndex(['is_featured', 'is_published']);
            $table->dropConstrainedForeignId('blog_category_id');
            $table->dropColumn('is_featured');
        });
    }
};
