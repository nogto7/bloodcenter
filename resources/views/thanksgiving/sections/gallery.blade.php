@if($items['gallery']->isNotEmpty())
<div class="tp_block">
    <h3 class="tp_block_title">Зургийн цомог</h3>
    <div class="tp_gallery dg">
        @foreach($items['gallery'] as $item)
        @if($item->image)
        <a href="{{ $item->link ?: asset($item->image) }}" class="tp_photo" target="_blank" rel="noopener">
            <div class="img_block"><img src="{{ asset($item->image) }}" alt="{{ $item->title }}"></div>
            @if($item->title)<span>{{ $item->title }}</span>@endif
        </a>
        @endif
        @endforeach
    </div>
</div>
@endif
