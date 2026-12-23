<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Нүүр хуудасны QR булан: QR зураг бүр өөрийн гарчиг, тайлбартай. */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('home_qr_codes')) {
            return;
        }

        Schema::create('home_qr_codes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('image');
            $table->string('url', 500)->nullable();
            $table->integer('sort')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_qr_codes');
    }
};
