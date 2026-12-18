<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** A homepage slide can be "photo only": the picture alone, with no dark tint, text, buttons or zoom on top. */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('hero_slides', 'photo_only')) {
            return;
        }
        Schema::table('hero_slides', fn (Blueprint $table) => $table->boolean('photo_only')->default(false)->after('is_active'));
    }

    public function down(): void
    {
        Schema::table('hero_slides', fn (Blueprint $table) => $table->dropColumn('photo_only'));
    }
};
