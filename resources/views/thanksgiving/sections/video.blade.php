@if($items['video']->isNotEmpty())
<div class="tp_block">
    <h3 class="tp_block_title">Видео</h3>
    @foreach(\App\Support\Thanksgiving::videosByOrganization($items['video']) as $organization => $videos)
    <div class="tp_vid_group">
        <h4 class="tp_org_title">{{ $organization }}</h4>
        <div class="tp_videos dg">
            @foreach($videos as $item)
            @php
                $youtubeId = \App\Support\Thanksgiving::youtubeId($item->link);
                $thumb = $youtubeId
                    ? 'https://img.youtube.com/vi/'.$youtubeId.'/hqdefault.jpg'
                    : ($item->image ? asset($item->image) : null);
            @endphp
            <a href="{{ $item->link }}" class="tp_video" target="_blank" rel="noopener">
                <div class="tpv_img">
                    @if($thumb)
                    <div class="img_block"><img src="{{ $thumb }}" alt="{{ $item->title }}"></div>
                    @endif
                    <span class="tpv_play"><i class="fa fa-play"></i></span>
                </div>
                <div class="tpv_body">
                    <h5>{{ $item->title }}</h5>
                    @if($item->subtitle)<em>{{ $item->subtitle }}</em>@endif
                    @if($item->description)<p>{{ $item->description }}</p>@endif
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endforeach
</div>
@endif
