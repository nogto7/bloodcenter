@if($items['program']->isNotEmpty())
<div class="tp_block">
    <h3 class="tp_block_title">Хөтөлбөр</h3>
    <ul class="tp_program">
        @foreach($items['program'] as $item)
        <li>
            @if($item->subtitle)<span class="tpp_time">{{ $item->subtitle }}</span>@endif
            <div class="tpp_body">
                <h4>{{ $item->title }}</h4>
                @if($item->organization)<em class="tpp_org">{{ $item->organization }}</em>@endif
                @if($item->description)<p>{{ $item->description }}</p>@endif
                @if($item->link)
                <a href="{{ $item->link }}" class="tpp_link" target="_blank" rel="noopener">Холбоос</a>
                @endif
            </div>
        </li>
        @endforeach
    </ul>
</div>
@endif
