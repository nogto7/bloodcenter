<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Нийтийн хуудас өмнө нь албан тушаалд "дарга" гэсэн үг байгаа эсэхээр
 * хүнийг таслан урагш гаргадаг байсан. Одоо дараалал нь сумаар
 * тогтоогддог тул тэр эвристикийг хасна.
 *
 * Хасахын өмнө одоо харагдаж буй байдлыг өгөгдөлд буулгана: алба тус
 * бүрийн дарга нарыг урд талд нь авчраад 1..N болгож дугаарлана. Ингэснээр
 * сайт дээр хэн ч байрнаасаа хөдлөхгүй, цаашид админы дараалал шийднэ.
 *
 * Дарга нар нь аль хэдийн урд байвал юу ч өөрчлөгдөхгүй тул дахин
 * ажиллуулахад аюулгүй.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('employees') || ! Schema::hasColumn('employees', 'order')) {
            return;
        }

        $departments = DB::table('employees')->distinct()->pluck('department_id');

        foreach ($departments as $departmentId) {
            $query = DB::table('employees');

            $departmentId === null
                ? $query->whereNull('department_id')
                : $query->where('department_id', $departmentId);

            $rows = $query->orderBy('order')->orderBy('id')->get(['id', 'position']);

            $isHead = static fn ($row) => $row->position !== null
                && mb_stripos((string) $row->position, 'дарга') !== false;

            $heads = $rows->filter($isHead);
            $rest = $rows->reject($isHead);

            foreach ($heads->concat($rest)->values() as $position => $row) {
                DB::table('employees')
                    ->where('id', $row->id)
                    ->update(['order' => $position + 1]);
            }
        }
    }

    public function down(): void
    {
        // Дарааллыг буцаах шаардлагагүй: хуучин утга нь бүгд 0 байсан
    }
};
