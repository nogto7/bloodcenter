<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Нийт дүнг ганц мөрөнд биш, өдрөөр хадгална: нэмэх зардал нь
        // ижил (мөр бүрт нэг л бичилт) атлаа өдөр бүрийн чиг хандлага
        // үлдэж, дараа нь график гаргах боломжтой болно.
        if (Schema::hasTable('site_visit_days')) {
            return;
        }

        Schema::create('site_visit_days', function (Blueprint $table) {
            $table->id();
            $table->date('day')->unique();
            $table->unsignedBigInteger('views')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_visit_days');
    }
};
