<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;

/**
 * Админы жагсаалтуудын дараалал.
 *
 * Эрэмбийн багана нь ихэвчлэн "sort", хэлтсийнх "order". Бүх жагсаалт
 * өсөхөөр эрэмблэгддэг тул дугаар бага нь түрүүлж харагдана.
 *
 * Зарим жагсаалт бүхэлдээ нэг эгнээ биш: цэс эцэг цэсийнхээ дотор,
 * бүлэг цэсийнхээ дотор дугаарлагдана. Тийм тохиолдолд хүрээлэх
 * баганыг ($scope) өгнө — дугаар зөвхөн тэр хүрээнд давтагдахгүй.
 */
class Ordering
{
    /**
     * Шинэ мөрийг жагсаалтын төгсгөлд тавих дугаар.
     *
     * @param  class-string<Model>  $model
     * @param  array<string,mixed>  $scope  хүрээлэх баганын утгууд
     */
    public static function next(string $model, string $column = 'sort', array $scope = []): int
    {
        $query = $model::query();

        foreach ($scope as $field => $value) {
            $value === null ? $query->whereNull($field) : $query->where($field, $value);
        }

        return ((int) $query->max($column)) + 1;
    }

    /**
     * Мөрийг нэг байраар дээш ("up") эсвэл доош ("down") зөөнө.
     *
     * Эхлээд бүх хүрээг 1..N болгож дахин дугаарлана: олон мөр ижил
     * дугаартай (ихэвчлэн бүгд 0) байвал зэргэлдээ мөр аль нь болох нь
     * тодорхойгүй тул энгийн солилт найдваргүй болдог.
     *
     * @param  array<string>  $scope  хүрээлэх баганын нэрс
     * @return bool  зөөгдсөн эсэх (ирмэг дээр байвал false)
     */
    public static function move(Model $row, string $direction, string $column = 'sort', array $scope = []): bool
    {
        $query = $row->newQuery();

        foreach ($scope as $field) {
            $value = $row->getAttribute($field);
            $value === null ? $query->whereNull($field) : $query->where($field, $value);
        }

        $list = $query->orderBy($column)->orderBy('id')->get();

        $index = $list->search(fn ($item) => $item->getKey() === $row->getKey());

        if ($index === false) {
            return false;
        }

        $target = $direction === 'up' ? $index - 1 : $index + 1;

        if ($target < 0 || $target >= $list->count()) {
            return false;
        }

        // Байрыг нь солиод бүхэл жагсаалтыг 1-ээс эхлэн дахин дугаарлана
        $ordered = $list->values()->all();
        [$ordered[$index], $ordered[$target]] = [$ordered[$target], $ordered[$index]];

        foreach ($ordered as $position => $item) {
            $item->setAttribute($column, $position + 1);
            $item->save();
        }

        return true;
    }
}
