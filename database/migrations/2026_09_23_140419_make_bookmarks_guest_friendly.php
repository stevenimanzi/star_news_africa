<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Allow anonymous (guest) bookmarks: user_id becomes optional,
        // and a guest_token identifies the visitor's browser instead.
        DB::statement('ALTER TABLE bookmarks MODIFY user_id BIGINT UNSIGNED NULL');

        Schema::table('bookmarks', function (Blueprint $table) {
            $table->string('guest_token', 64)->nullable()->after('user_id');
            $table->index('guest_token');
            $table->unique(['guest_token', 'article_id'], 'bookmarks_guest_article_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookmarks', function (Blueprint $table) {
            $table->dropUnique('bookmarks_guest_article_unique');
            $table->dropIndex(['guest_token']);
            $table->dropColumn('guest_token');
        });

        DB::statement('ALTER TABLE bookmarks MODIFY user_id BIGINT UNSIGNED NOT NULL');
    }
};
