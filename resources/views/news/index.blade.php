@extends('layout')
@section('seo_title', $menu->title ?? 'Мэдээ')
@section('seo_description', 'Цус сэлбэлт судлалын үндэсний төвийн үйл ажиллагаа, донорын аян, арга хэмжээний мэдээ.')
@section('content')
<div class="page_wrapper">
    <div class="section_container">
        <div class="section_line">
            <div class="page_wrap">
                <div class="dg">
                    <h1 class="title">
                        @if(isset($menu->title))
                        {{ $menu->title }}
                        @endif
                    </h1>
                    <div class="dg page_grid gap3">
                        <div class="page_content">
                            <div class="news_content">
                                @foreach($news as $item)
                                    {{-- Зураггүй мөр зургийн баганаа огт нэхэхгүй:
                                         хоосон src хуудсыг дахин татуулдаг. --}}
                                    <a href="news/{{ $item->slug }}" class="news_item dg gap2{{ $item->highlight_image ? '' : ' no_img' }}">
                                        @if($item->highlight_image)
                                        <div class="item_img">
                                            <div class="img_block"><img src="{{ asset($item->highlight_image) }}" alt="{{ $item->title }}" /></div>
                                        </div>
                                        @endif
                                        <div class="">
                                            <h3>{{ $item->title }}</h3>
                                            {{ strip_tags(Str::limit($item->content, 240)) }}
                                            <em>{{ $item->publish_at->format('Y-m-d') }}</em>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                            {{ $news->links() }}
                        </div>
                        <div class="page_sidebar">
                            @include('components.latestNews')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection