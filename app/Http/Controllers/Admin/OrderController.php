<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Faq;
use App\Models\Folder;
use App\Models\Group;
use App\Models\GroupItem;
use App\Models\HomeQrCode;
use App\Models\Menu;
use App\Models\Slider;
use App\Models\ThanksgivingItem;
use App\Support\Ordering;
use Illuminate\Http\Request;

/**
 * Админы жагсаалтуудын дараалал өөрчлөх ганц цэг.
 *
 * Загварын нэрийг хаягаас шууд авч болохгүй: тэгвэл дурын хүснэгтийн
 * дурын мөрийг энэ замаар засах боломж нээгдэнэ. Иймд зөвшөөрөгдсөн
 * жагсаалтыг доор тодорхой бичсэн.
 */
class OrderController extends Controller
{
    /** төрөл => [загвар, эрэмбийн багана, хүрээлэх багана] */
    private const TYPES = [
        'slider' => [Slider::class, 'sort', []],
        'home_qr' => [HomeQrCode::class, 'sort', []],
        'menu' => [Menu::class, 'sort', ['parent_id']],
        'group' => [Group::class, 'sort', ['menu_id']],
        'group_item' => [GroupItem::class, 'sort', ['group_id']],
        // Алба бүр өөрийн цэстэй тул menu_id-гаар хүрээлэхэд тус бүр нь
        // ганцаараа үлдэж, хөрш олдохгүйгээс сум товч ажилладаггүй байв.
        // Админы жагсаалт нэг урсгал тул хүрээлэхгүй.
        'department' => [Department::class, 'order', []],
        'employee' => [Employee::class, 'order', ['department_id']],
        'thanksgiving' => [ThanksgivingItem::class, 'sort', ['event_id', 'type']],
        'faq' => [Faq::class, 'sort', []],
        'folder' => [Folder::class, 'sort', ['parent_id']],
    ];

    public function move(Request $request, string $type, int $id, string $direction)
    {
        abort_unless(isset(self::TYPES[$type]), 404);
        abort_unless(in_array($direction, ['up', 'down'], true), 404);

        [$model, $column, $scope] = self::TYPES[$type];

        $row = $model::findOrFail($id);
        $moved = Ordering::move($row, $direction, $column, $scope);

        if ($request->expectsJson()) {
            return response()->json(['moved' => $moved]);
        }

        return back()->with(
            $moved ? 'success' : 'info',
            $moved ? 'Дараалал өөрчлөгдлөө' : 'Энэ мөр аль хэдийн ирмэг дээр байна'
        );
    }
}
