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
        Schema::create('advertisements', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->enum('position', ['top-banner','sidebar-top','sidebar-bottom','mid-article','footer-banner']);
            $table->enum('ad_type', ['image','video','code'])->default('image');
            $table->string('image_path', 255)->nullable();
            $table->string('video_path', 255)->nullable();
            $table->string('link_url', 500)->nullable();
            $table->text('embed_code')->nullable();
            $table->string('alt_text', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('impressions')->default(0);
            $table->unsignedInteger('clicks')->default(0);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('advertisements');
    }
};
