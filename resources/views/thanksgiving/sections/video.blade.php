@if($items['video']->isNotEmpty())
<div class="tp_block">
    <h3 class="tp_block_title">Видео</h3>
    {{-- Бүлэглэхгүй, бүгдийг нэг дор. Байгууллагын нэрийн урд жижиг лого --}}
    <div class="tp_videos dg">
        @foreach($items['video'] as $item)
        @php
            $youtubeId = \App\Support\Youtube::id($item->link);
            $thumb = $youtubeId ? \App\Support\Youtube::thumbnail($youtubeId) : null;
            $org = trim((string) $item->organization);
        @endphp
        <a href="{{ $item->link }}" class="tp_video" target="_blank" rel="noopener">
            <div class="tpv_img">
                @if($thumb)
                <div class="img_block"><img src="{{ $thumb }}" alt="{{ $item->title }}"></div>
                @endif
                <span class="tpv_play"><i class="fa fa-play"></i></span>
            </div>
            <div class="tpv_body">
                @if($org !== '')
                <span class="tpv_org">
                    @if($item->image)
                    <img class="tpv_logo" src="{{ asset($item->image) }}" alt="{{ $org }}">
                    @else
                    <span class="tpv_logo tpv_logo_text">{{ mb_substr($org, 0, 1) }}</span>
                    @endif
                    <span class="tpv_org_name">{{ $org }}</span>
                </span>
                @endif
                <h5>{{ $item->title }}</h5>
                @if($item->subtitle)<em>{{ $item->subtitle }}</em>@endif
                @if($item->description)<p>{{ $item->description }}</p>@endif
            </div>
        </a>
        @endforeach
    </div>
</div>
@endif
