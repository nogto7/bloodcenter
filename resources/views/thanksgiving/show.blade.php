@extends('layout')
@section('seo_title', $page['title'])
@section('seo_description', $page['short_desc'] ?: $page['content'])
@if(!empty($page['image']))
@section('seo_image', $page['image'])
@endif
@section('content')
<div class="page_header">
    <div class="section_container">
        <div class="dg page_h_grid">
            <a href="/home" class="back_btn"><span></span></a>
            <h1>{{ $page['title'] }}</h1>
        </div>
    </div>
</div>
<div class="section_container">
    <div class="page_wrap">
        <div class="thanks_page">
            @if($page['image'])
            <div class="tp_banner">
                <div class="img_block"><img src="{{ asset($page['image']) }}" alt="{{ $page['title'] }}"></div>
            </div>
            @endif

            {{-- Баннераас доош мэдээлэл 800px өргөнтэй, голлосон --}}
            <div class="tp_body">

            @if($page['event_date_label'] || $page['event_time'] || $page['location'] || $page['contact'])
            <div class="tp_meta dg">
                @if($page['event_date_label'])
                <div class="tp_meta_item">
                    <span><i class="fa fa-calendar-alt"></i></span>
                    <div><em>{{ $page['date_caption'] }}</em><p>{{ $page['event_date_label'] }}</p></div>
                </div>
                @endif
                @if($page['event_time'])
                <div class="tp_meta_item">
                    <span><i class="fa fa-clock"></i></span>
                    <div><em>Цаг</em><p>{{ $page['event_time'] }}</p></div>
                </div>
                @endif
                @if($page['location'])
                <div class="tp_meta_item">
                    <span><i class="fa fa-location-dot"></i></span>
                    <div><em>Байршил</em><p>{{ $page['location'] }}</p></div>
                </div>
                @endif
                @if($page['contact'])
                <div class="tp_meta_item">
                    <span><i class="fa fa-phone"></i></span>
                    <div><em>Холбоо барих</em><p>{{ $page['contact'] }}</p></div>
                </div>
                @endif
            </div>
            @endif

            @if($page['short_desc'])
            <div class="tp_lead">{{ $page['short_desc'] }}</div>
            @endif

            @if(trim(strip_tags($page['content'])) !== '' || str_contains($page['content'], '<img'))
            <div class="news_content tp_content">
                {!! $page['content'] !!}
            </div>
            @endif

            {{-- Хэсгүүдийн дараалал арга хэмжээ өнгөрсөн эсэхээс хамаарна --}}
            @foreach($page['section_order'] as $section)
                @include('thanksgiving.sections.'.$section)
            @endforeach

            @if(trim(strip_tags($page['content'])) === ''
                && !$page['image']
                && $items['program']->isEmpty()
                && $items['honoree']->isEmpty()
                && $items['video']->isEmpty()
                && $items['gallery']->isEmpty())
            <div class="tp_empty">Мэдээлэл шинэчлэгдэж байна.</div>
            @endif

            {{-- Бусад жилүүдийн арга хэмжээ --}}
            @if(isset($others) && $others->isNotEmpty())
            <div class="tp_block tp_years">
                <h3 class="tp_block_title">Бусад жил</h3>
                <ul class="tp_year_list">
                    @foreach($others as $other)
                    <li>
                        <a href="{{ route('thanksgiving.year', $other->year) }}">
                            <strong>{{ $other->year }}</strong>
                            <span>{{ $other->title ?: 'Талархлын өдөр' }}</span>
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif

            </div>
        </div>
    </div>
</div>
@endsection
