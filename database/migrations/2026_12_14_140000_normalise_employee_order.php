<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Ажилчдын дараалал бүгд 0 байсан: нэмэхдээ order-ыг 0 гэж тавьдаг
 * байв. Алба тус бүрт 1..N болгож жигдрүүлнэ.
 *
 * Одоогийн харагдах дарааллыг хэвээр хадгална: жагсаалт (order, id)-гаар
 * эрэмбэлэгддэг тул яг тэр дарааллаар дугаарлана. Дахин ажиллуулахад
 * ижил үр дүн гарна.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('employees') || ! Schema::hasColumn('employees', 'order')) {
            return;
        }

        $departments = DB::table('employees')
            ->select('department_id')
            ->distinct()
            ->pluck('department_id');

        foreach ($departments as $departmentId) {
            $query = DB::table('employees');

            $departmentId === null
                ? $query->whereNull('department_id')
                : $query->where('department_id', $departmentId);

            $ids = $query->orderBy('order')->orderBy('id')->pluck('id');

            foreach ($ids as $position => $id) {
                DB::table('employees')
                    ->where('id', $id)
                    ->update(['order' => $position + 1]);
            }
        }
    }

    public function down(): void
    {
        // Хуучин утга нь бүгд 0 байсан тул буцаах зүйлгүй
    }
};
