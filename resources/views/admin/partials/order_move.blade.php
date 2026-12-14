{{--
    Жагсаалтын мөрийг дээш/доош зөөх товч.

    Хүлээж авах хувьсагчид:
      $type  — admin.order.move-ийн зөвшөөрөгдсөн төрөл (slider, menu, …)
      $id    — мөрийн дугаар
      $first — жагсаалтын эхний мөр мөн эсэх (дээш товч идэвхгүй болно)
      $last  — сүүлийн мөр мөн эсэх (доош товч идэвхгүй болно)
--}}
<div class="order_move">
    <form action="{{ route('admin.order.move', [$type, $id, 'up']) }}" method="POST">
        @csrf
        @method('PATCH')
        <button type="submit" title="Дээш зөөх" aria-label="Дээш зөөх" @disabled($first)>
            <svg viewBox="0 0 16 16" width="13" height="13" aria-hidden="true">
                <path d="M3.5 10L8 5.5L12.5 10" fill="none" stroke="currentColor" stroke-width="1.6"
                      stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </button>
    </form>
    <form action="{{ route('admin.order.move', [$type, $id, 'down']) }}" method="POST">
        @csrf
        @method('PATCH')
        <button type="submit" title="Доош зөөх" aria-label="Доош зөөх" @disabled($last)>
            <svg viewBox="0 0 16 16" width="13" height="13" aria-hidden="true">
                <path d="M3.5 6L8 10.5L12.5 6" fill="none" stroke="currentColor" stroke-width="1.6"
                      stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </button>
    </form>
</div>
