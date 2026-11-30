<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Videos shown on the home page only, added in Admin → Homepage videos. The files live in uploads/videos. */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('home_videos')) {
            return;
        }
        Schema::create('home_videos', function (Blueprint $table) {
            $table->id();
            $table->string('path');                  // 'videos/….mp4' inside the uploads folder
            $table->string('title', 120)->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_videos');
    }
};
