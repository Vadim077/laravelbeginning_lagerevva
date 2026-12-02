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
        // Добавляем поле даты запланированной публикации в posts
        Schema::table('posts', function (Blueprint $table) {
            $table->timestamp('published_at')->nullable()->after('is_published');
        });
        // Добавляем статус модерации в comments
        Schema::table('comments', function (Blueprint $table) {
            $table->boolean('is_approved')->default(false)->after('body');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn('published_at');
        });
        Schema::table('comments', function (Blueprint $table) {
            $table->dropColumn('is_approved');
        });
    }
};
