<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Слайдын зургаас сонгосон, баруун талд нь үргэлжлэх дэвсгэр өнгө. */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('slider') && ! Schema::hasColumn('slider', 'bg_color')) {
            Schema::table('slider', function (Blueprint $table) {
                $table->string('bg_color', 7)->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('slider', 'bg_color')) {
            Schema::table('slider', fn (Blueprint $table) => $table->dropColumn('bg_color'));
        }
    }
};
