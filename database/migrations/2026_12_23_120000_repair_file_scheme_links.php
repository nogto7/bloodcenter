<?php

use App\Support\Html;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Word-оос буцаж ирсэн file:/// холбоосыг засна.
 *
 * Админаас агуулгыг хуулж аваад Word дээр засаад буцааж наахад Word
 * харьцангуй холбоосыг өөрийн компьютерын зам болгон дахин бичсэн:
 * /storage/files/x.pdf → file:///storage/files/x.pdf. Файлууд нь
 * байрандаа байгаа — зөвхөн угтвар нь илүүц байсан тул дарахад юу ч
 * нээгддэггүй болсон.
 *
 * Бичвэр хадгалдаг бүх баганыг шалгана: редактор хэд хэдэн хүснэгт
 * рүү бичдэг тул аль нэгийг нь нэрлээд үлдээвэл хоцорно.
 *
 * Дахин ажиллуулахад аюулгүй: засагдсаны дараа тохирох мөр үлдэхгүй.
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach ($this->textColumns() as [$table, $column]) {
            $rows = DB::table($table)
                ->select('id', $column)
                ->where($column, 'like', '%file:///%')
                ->get();

            foreach ($rows as $row) {
                $before = $row->{$column};
                $after = Html::stripFileScheme($before);

                if ($after !== $before) {
                    DB::table($table)->where('id', $row->id)->update([$column => $after]);
                }
            }
        }
    }

    /**
     * Буцаахгүй: file:/// хаяг нь эвдэрсэн төлөв байсан тул
     * сэргээх нь алдааг эргүүлэн оруулна.
     */
    public function down(): void
    {
        //
    }

    /** Бичвэр хадгалдаг, id-тай баганууд */
    private function textColumns(): array
    {
        $out = [];

        foreach (DB::select('SHOW TABLES') as $row) {
            $table = array_values((array) $row)[0];

            if (! Schema::hasColumn($table, 'id')) {
                continue;
            }

            foreach (DB::select("SHOW COLUMNS FROM `{$table}`") as $col) {
                if (preg_match('/text|varchar/i', $col->Type)) {
                    $out[] = [$table, $col->Field];
                }
            }
        }

        return $out;
    }
};
