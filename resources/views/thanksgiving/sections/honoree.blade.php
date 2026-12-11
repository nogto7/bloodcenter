@if($items['honoree']->isNotEmpty())
<div class="tp_block">
    <h3 class="tp_block_title">Талархал хүртэгчид</h3>
    <div class="tp_honorees dg">
        @foreach($items['honoree'] as $item)
        <div class="tp_honoree">
            @if($item->image)
            <div class="tph_img"><div class="img_block"><img src="{{ asset($item->image) }}" alt="{{ $item->title }}"></div></div>
            @endif
            <div class="tph_body">
                <h4>{{ $item->title }}</h4>
                @if($item->subtitle)<em>{{ $item->subtitle }}</em>@endif
                {{-- Байгууллагын нэр гарчигтайгаа давхардсан бол дахин харуулахгүй --}}
                @if($item->organization && $item->organization !== $item->title)
                <span class="tph_org">{{ $item->organization }}</span>
                @endif
                @if($item->description)<p>{{ $item->description }}</p>@endif
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif
