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
        Schema::table('articles', function (Blueprint $table) {
            $table->index(['status', 'published_at'], 'idx_articles_status_published');
            $table->index(['status', 'views'], 'idx_articles_status_views');
            $table->index(['status', 'category_id', 'published_at'], 'idx_articles_status_cat_pub');
            $table->index(['status', 'is_breaking', 'published_at'], 'idx_articles_status_breaking');
            $table->index(['status', 'is_featured', 'published_at'], 'idx_articles_status_featured');
            $table->index(['status', 'user_id', 'published_at'], 'idx_articles_status_user_pub');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropIndex('idx_articles_status_published');
            $table->dropIndex('idx_articles_status_views');
            $table->dropIndex('idx_articles_status_cat_pub');
            $table->dropIndex('idx_articles_status_breaking');
            $table->dropIndex('idx_articles_status_featured');
            $table->dropIndex('idx_articles_status_user_pub');
        });
    }
};
