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
        Schema::create('visitor_logs', function (Blueprint $table) {
            $table->id();
            $table->string('ip_address', 45)->index();
            $table->string('session_id', 100)->nullable()->index();
            $table->string('country', 100)->nullable()->index();
            $table->string('country_code', 10)->nullable()->index();
            $table->string('city', 100)->nullable();
            $table->string('region', 100)->nullable();
            $table->string('url', 500)->nullable();
            $table->string('route_name', 100)->nullable();
            $table->foreignId('article_id')->nullable()->constrained('articles')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('device', 50)->nullable(); // Desktop, Mobile, Tablet
            $table->text('user_agent')->nullable();
            $table->string('referer', 500)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visitor_logs');
    }
};
