<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Жагсаалтад харуулахгүй мэдээний нууц үг.
 *
 * Админ дараа нь эргүүлж харах ёстой тул hash биш, шифрлэж хадгална —
 * шифрлэсэн бичвэр урт тул text.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('news') && ! Schema::hasColumn('news', 'access_password')) {
            Schema::table('news', function (Blueprint $table) {
                $table->text('access_password')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('news', 'access_password')) {
            Schema::table('news', fn (Blueprint $table) => $table->dropColumn('access_password'));
        }
    }
};
