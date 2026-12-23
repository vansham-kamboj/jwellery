<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** A homepage slide can be hidden on phones (it still shows on computers and tablets). */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('hero_slides', 'hide_on_mobile')) {
            return;
        }
        Schema::table('hero_slides', fn (Blueprint $table) => $table->boolean('hide_on_mobile')->default(false)->after('is_active'));
    }

    public function down(): void
    {
        Schema::table('hero_slides', fn (Blueprint $table) => $table->dropColumn('hide_on_mobile'));
    }
};
