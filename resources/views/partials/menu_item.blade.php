{{--
    Рекурсив цэсний элемент.
    Параметрүүд:
      $item  - Menu загвар
      $depth - 0 = дээд цэс, 1 = дэд цэс, 2+ = дэдийн дэд цэс
--}}
@php
    $children    = $item->children;
    $hasChildren = $children->isNotEmpty();

    if ($depth === 0) {
        $liClass   = $hasChildren ? 'is_sub' : '';
        $wrapClass = 'sub_menu';
    } else {
        $liClass   = $hasChildren ? 'is_sub_sub' : '';
        $wrapClass = 'sub_sub_menu';
    }

    // Холбоосгүй цэс хуудас дуудахгүй. Өмнө нь хоосон url нь гадаад
    // цэсэнд '#', дотоод цэсэнд '/' болж нүүр хуудас руу үсэрдэг байв.
    $slug = trim((string) ($item->url ?? ''));
    // Агуулга холбоогүй цэс ч мөн адил: хоосон хуудас, 404 руу явуулахгүй.
    $href = ! app(\App\Support\MenuContent::class)->has($item)
        ? null
        : ($item->type === 'url' ? $slug : '/'.ltrim($slug, '/'));

    // Идэвхтэй цэс: тухайн цэс өөрөө эсвэл доорх дэд цэсийн аль нэг нь
    // одоогийн нээлттэй хуудас бол идэвхтэй гэж үзнэ (эцэг цэс хүртэл ялгарна).
    $currentPath = trim(request()->path(), '/');
    $isActive = function ($node) use (&$isActive, $currentPath) {
        if ($node->type !== 'url') {
            $slug = trim($node->url ?? '', '/');
            if ($slug !== '' && $slug === $currentPath) {
                return true;
            }
        }
        foreach ($node->children as $child) {
            if ($isActive($child)) {
                return true;
            }
        }
        return false;
    };
    $active = $isActive($item);
@endphp
<li class="{{ $liClass }}">
    @if($href)
    <a href="{{ $href }}" class="{{ $active ? 'active' : '' }}" {{ $item->target_blank ? 'target=_blank' : '' }}>{{ $item->title }}</a>
    @else
        {{-- Холбоосгүй: href огт байхгүй тул дарахад юу ч болохгүй.
             Дэд цэстэй бол гарнаас хүрэхийн тулд tabindex өгнө. --}}
        <a class="no_link{{ $active ? ' active' : '' }}{{ $hasChildren ? '' : ' is_off' }}" @if($hasChildren) tabindex="0" aria-haspopup="true" @else aria-disabled="true" @endif>{{ $item->title }}</a>
    @endif
    @if($hasChildren)
        <div class="{{ $wrapClass }}">
            <ul class="{{ $wrapClass }}">
                @foreach($children as $child)
                    @include('partials.menu_item', ['item' => $child, 'depth' => $depth + 1])
                @endforeach
            </ul>
        </div>
    @endif
</li>
