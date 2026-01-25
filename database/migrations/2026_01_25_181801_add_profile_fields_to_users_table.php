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
        Schema::table('users', function (Blueprint $table) {
            $table->softDeletes();
            $table->string('username')->unique()->nullable()->after('email');
            $table->enum('form_of_address', ['Mr', 'Mrs', 'Ms'])->nullable()->after('username');
            $table->date('birthday')->nullable()->after('form_of_address');
            $table->string('company_name')->nullable()->after('birthday');
            $table->string('profile_image')->nullable()->after('company_name');
            $table->text('about')->nullable()->after('profile_image');
            $table->text('imprint')->nullable()->after('about');
            $table->boolean('display_european_dispute')->default(false)->after('imprint');
            $table->boolean('share_favorites')->default(false)->after('display_european_dispute');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropColumn([
                'username',
                'form_of_address',
                'birthday',
                'company_name',
                'profile_image',
                'about',
                'imprint',
                'display_european_dispute',
                'share_favorites',
            ]);
        });
    }
};
