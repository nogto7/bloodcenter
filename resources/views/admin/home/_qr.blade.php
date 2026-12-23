@php($qrMax = \App\Models\HomeQrCode::MAX)
<div class="dcsb mb2 mt4" id="qr">
    <h1 class="title">QR булан</h1>
    @if($qrCodes->count() < $qrMax)
    <button type="button" class="f_f_button f_file" data-bs-toggle="modal" data-bs-target="#qrModal"><span></span>QR нэмэх</button>
    @endif
</div>
<p class="mb2">
    Нүүр хуудасны хөх дэвсгэртэй хэсэгт гарна. Хамгийн ихдээ {{ $qrMax }} код
    ({{ $qrCodes->count() }}/{{ $qrMax }}). Код байхгүй бол булан харагдахгүй.
</p>
<div class="table_wrap mb3">
    <table class="table_content">
        <thead>
            <tr>
                <th>#</th>
                <th>QR</th>
                <th>Гарчиг</th>
                <th>Тайлбар</th>
                <th>Холбоос</th>
                <th>Дараалал</th>
                <th>Үйлдэл</th>
            </tr>
        </thead>
        <tbody>
            @forelse($qrCodes as $qr)
            <tr>
                <td style="width: 40px">{{ $loop->iteration }}</td>
                <td style="width: 90px"><img src="{{ asset($qr->image) }}" alt="" width="64" height="64" style="object-fit: contain"></td>
                <td>{{ $qr->title }}</td>
                <td>{{ $qr->description ?: '—' }}</td>
                <td>{{ $qr->url ?: '—' }}</td>
                <td style="width: 130px">
                    @include('admin.partials.order_move', [
                        'type' => 'home_qr',
                        'id' => $qr->id,
                        'first' => $loop->first,
                        'last' => $loop->last,
                    ])
                </td>
                <td style="width: 180px">
                    <div class="dfc">
                        <button type="button" class="f_f_button f_edit" data-bs-toggle="modal" data-bs-target="#qrModal"
                            data-qr="{{ json_encode($qr->only(['id', 'title', 'description', 'url'])) }}"><span></span>Засах</button>
                        <form action="{{ route('admin.home-qr.destroy', $qr) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="f_f_button f_delete ml1"
                                data-confirm="«{{ $qr->title }}» QR кодыг устгах уу? Буцаах боломжгүй."
                                onclick="return confirm(this.dataset.confirm)"><span></span>Устгах</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7">QR код алга.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
