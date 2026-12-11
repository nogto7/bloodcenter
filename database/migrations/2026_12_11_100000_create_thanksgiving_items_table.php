<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Production DB-д гараар үүсгэсэн хүснэгт байж болзошгүй тул idempotent байна
        if (!Schema::hasTable('thanksgiving_items')) {
            Schema::create('thanksgiving_items', function (Blueprint $table) {
                $table->id();
                $table->string('type')->default('program')->index();
                $table->string('title');
                $table->string('subtitle')->nullable();
                $table->string('organization')->nullable();
                $table->text('description')->nullable();
                $table->string('image')->nullable();
                $table->string('link')->nullable();
                $table->integer('sort')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });

            return;
        }

        // Хүснэгт аль хэдийн байвал дутуу баганыг нь нэмнэ
        Schema::table('thanksgiving_items', function (Blueprint $table) {
            if (!Schema::hasColumn('thanksgiving_items', 'type')) {
                $table->string('type')->default('program')->index();
            }
            if (!Schema::hasColumn('thanksgiving_items', 'title')) {
                $table->string('title')->nullable();
            }
            if (!Schema::hasColumn('thanksgiving_items', 'subtitle')) {
                $table->string('subtitle')->nullable();
            }
            if (!Schema::hasColumn('thanksgiving_items', 'organization')) {
                $table->string('organization')->nullable();
            }
            if (!Schema::hasColumn('thanksgiving_items', 'description')) {
                $table->text('description')->nullable();
            }
            if (!Schema::hasColumn('thanksgiving_items', 'image')) {
                $table->string('image')->nullable();
            }
            if (!Schema::hasColumn('thanksgiving_items', 'link')) {
                $table->string('link')->nullable();
            }
            if (!Schema::hasColumn('thanksgiving_items', 'sort')) {
                $table->integer('sort')->default(0);
            }
            if (!Schema::hasColumn('thanksgiving_items', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
            if (!Schema::hasColumn('thanksgiving_items', 'created_at')) {
                $table->timestamps();
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('thanksgiving_items');
    }
};
