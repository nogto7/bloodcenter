@extends('layout')
@section('seo_title', $hero['title'])
@section('seo_description', $hero['lede'])
@section('seo_image', $hero['image'])
@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<section class="home_hero">
    <div class="section_container">
        <div class="hh_grid dg">
            <div class="hh_text">
                <h1>{{ $hero['title'] }}</h1>
                @if($hero['lede'])<p class="hh_lede">{{ $hero['lede'] }}</p>@endif
                @if($hero['cta'] && $hero['cta_url'])
                <div class="hh_cta">
                    <a href="{{ $hero['cta_url'] }}" class="__btn btn_primary">{{ $hero['cta'] }}</a>
                </div>
                @endif
            </div>
            @if($hero['image'])
            <figure class="hh_shot" role="img" aria-label="{{ $hero['title'] }}"
                style="background-image:url('{{ asset($hero['image']) }}')"></figure>
            @endif
        </div>
    </div>
</section>

@if(count($tiles))
<section class="home_tasks">
    <div class="section_container">
        <div class="ht_grid dg">
            @foreach($tiles as $tile)
            <div class="ht_card">
                <h3>{{ $tile['title'] }}</h3>
                @if($tile['desc'])<p>{{ $tile['desc'] }}</p>@endif
                @if($tile['label'] && $tile['url'])
                <a href="{{ $tile['url'] }}">{{ $tile['label'] }}</a>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="pb6">
    <div class="section_container">
        <h2 class="title">Мэдээ</h2>
        <div class="home_news dg gap3">
            @if($highlightNews)
            <a href="{{ url('news/'.$highlightNews->slug) }}" class="popular_news">
                <div class="item_img">
                    <div class="img_block"><img src="{{ $highlightNews->highlight_image }}" alt="{{ $highlightNews->title }}"></div>
                </div>
                <div class="item_desc">
                    <h3>{{ $highlightNews->title }}</h3>
                    <p>{{ strip_tags(Str::limit($highlightNews->content, 300)) }}</p>
                    <em><i class="fa fa-calendar-alt"></i>{{ $highlightNews->publish_at->format('Y-m-d') }}</em>
                </div>
            </a>
            @endif
            <div class="other_news">
                <ul>
                    @foreach ($homeNews as $news)
                    <li>
                        <a href="{{ url('news/'.$news->slug) }}" class="o_news_item">
                            <div class="o_item_img">
                                <div class="item_img"><div class="img_block"><img src="{{ $news->highlight_image }}" alt="{{ $news->title }}"></div></div>
                            </div>
                            <div class="item_desc">
                                <h3>{{ strip_tags(Str::limit($news->title, 80)) }}</h3>
                                <p>{{ strip_tags(Str::limit($news->content, 250)) }}</p>
                                <em>{{ $news->publish_at->format('Y-m-d') }}</em>
                            </div>
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>
@include('components.thanksgiving_home')
<!-- <section class="">
    <div class="section_container">
        <h2>Статистик</h2>
        <div class="dg g3 gap3">
            <div class="stat_item">
                <h1>28113</h1>
            </div>
        </div>
    </div>
</section> -->
<section class="black_bg">
    <div class="section_container video_container">
        <h2>Видео</h2>
        <div class="swiper-container" id="youtubeIds">
            <div class="swiper-wrapper">
                @forelse($slideVideo ?? [] as $item)
                    {{-- Админ бүтэн линк эсвэл зөвхөн ID оруулсан ч ажиллана --}}
                    <a href="{{ $item->youtube_watch_url ?? $item->url }}" class="swiper-slide slide_item" target="_blank" rel="noopener">
                        <div class="img_block">
                            @if($item->youtube_thumbnail)
                            <img src="{{ $item->youtube_thumbnail }}" alt="{{ $item->title }}">
                            @endif
                        </div>
                        <div class="y_item_title">{{ $item->title }}</div>
                    </a>
                @empty
                    Видео ороогүй байна
                @endforelse
            </div>
        </div>
    </div>
</section>
@if($faqs->count())
<section class="bg_gray pb6 bb1">
    <div class="section_container">
        <h2 class="title">Түгээмэл асуулт хариулт</h2>
        <div class="faq_wrap">
            @foreach($faqs as $faq)
            <div class="faq_item">
                <div class="faq_question">
                    {{ $faq->question }}
                </div>
                <div class="faq_answer">
                    {!! $faq->answer !!}
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif
<section class="pb6">
    <div class="section_container">
        @include('feedback.index')
    </div>
</section>
<script type="text/javascript" src="{{ \App\Support\Asset::v('js/swiper.min.js') }}"></script>
<script type="text/javascript">
    var swiper = new Swiper('#sps', {
        slidesPerView: 1,
        watchSlidesProgress: true,
        paginationClickable: true,
        // autoplay: {
        //     delay:3e3,
        //     disableOnInteraction:false
        // },
        // speed: 1000,
        // loop: true,
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        }
    });
    var videoCount = {{ isset($slideVideo) ? $slideVideo->count() : 0 }};
    var youtubeSwiper = new Swiper('#youtubeIds', {
        slidesPerView: 1,
        spaceBetween: 12,
        slidesPerGroup: 1,
        loop: videoCount > 4,
        loopedSlides: videoCount,
        autoplay: videoCount > 1 ? {
            delay: 3000,
            disableOnInteraction: false
        } : false,
        speed: 1000,
        direction: 'horizontal',
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        breakpoints: {
            767: {
                slidesPerView: Math.min(2, videoCount),
                spaceBetween: 12,
                slidesPerGroup: 1
            },
            991: {
                slidesPerView: Math.min(3, videoCount),
                spaceBetween: 16,
                slidesPerGroup: 1
            },
            1131: {
                slidesPerView: Math.min(4, videoCount),
                spaceBetween: 20,
                slidesPerGroup: 1
            }
        }
    });
    var swiper = new Swiper('#testimonial', {
        slidesPerView: 1,
        spaceBetween: 12,
        slidesPerGroup: 1,
        loop: true,
        autoplay: {
            delay: 3000,
            disableOnInteraction:false
        },
        speed: 1000,
        direction: 'horizontal',
        loopFillGroupWithBlank: true,
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        breakpoints: {
            767: {
                slidesPerView: 1,
                spaceBetween: 12,
                slidesPerGroup: 1,
                pagination: {
                    dynamicBullets: false
                }
            },
            991: {
                slidesPerView: 2,
                spaceBetween: 16,
                slidesPerGroup: 2
            },
            1131: {
                slidesPerView: 3,
                spaceBetween: 20,
                slidesPerGroup: 3
            }
        }
    });
</script>
@endsection
