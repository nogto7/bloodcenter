{{-- Нүүр хуудасны QR булан. Админ код нэмээгүй бол харагдахгүй --}}
@if($qrCodes->isNotEmpty())
<section class="home_qr" aria-labelledby="home_qr_title">
    <div class="section_container">
        <h2 id="home_qr_title">QR код уншуулах</h2>
        <ul class="hq_list">
            @foreach($qrCodes as $qr)
            <li class="hq_item">
                <div class="hq_frame"><img src="{{ asset($qr->image) }}" alt="{{ $qr->title }} — QR код" loading="lazy"></div>
                <h3>{{ $qr->title }}</h3>
                @if($qr->description)<p>{{ $qr->description }}</p>@endif
                {{-- Утсаар үзэж буй хүн дэлгэц дээрх кодоо өөрөө уншуулж чадахгүй --}}
                @if($qr->url)<a href="{{ $qr->url }}" target="_blank" rel="noopener" aria-label="{{ $qr->title }} — холбоосоор нээх">Холбоосоор нээх</a>@endif
            </li>
            @endforeach
        </ul>
    </div>
</section>
@endif
