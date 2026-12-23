@extends('layout')
@section('seo_title', $news->title)
@section('seo_description', $news->excerpt ?: $news->content)
@section('seo_type', 'article')
@if($news->highlight_image)
@section('seo_image', $news->highlight_image)
@endif
{{-- Жагсаалтад харуулахгүй мэдээ: QR уншуулсан хүнд нээгдэнэ, гэхдээ
     хайлтын системд өгөхгүй. Бүтэцчилсэн өгөгдөл нь өөрөө индексжүүлэх
     урилга тул түүнийг ч гаргахгүй. --}}
@if($news->unlisted)
@section('seo_robots', 'noindex, nofollow')
@else
@section('seo_schema')
<script type="application/ld+json">{!! \App\Support\Seo::articleJsonLd(
    $news->title,
    $news->excerpt ?: $news->content,
    $news->highlight_image,
    $news->publish_at,
    $news->updated_at
) !!}</script>
<script type="application/ld+json">{!! \App\Support\Seo::breadcrumbJsonLd([
    ['name' => 'Нүүр', 'url' => url('/home')],
    ['name' => 'Мэдээ', 'url' => url('/news')],
    ['name' => $news->title, 'url' => url()->current()],
]) !!}</script>
@endsection
@endif
@section('content')
<div class="page_header">
    <div class="section_container">
        <div class="dg page_h_grid">
            <a href="/news" class="back_btn"><span></span></a>
            <h1>{{ $news->title }}</h1>
        </div>
    </div>
</div>
<div class="section_container">
    <div class="page_wrap">
        <div class="dg">
            <div class="dg page_grid gap2">
                <div class="page_content">
                    <div class="news_detail">
                        {{-- <h1 class="title">{{ $news->title }}</h1> --}}
                        <div class="news_content">
                            @if($news->highlight_image)
                            <div class="hightlight_img">
                                <div class="img_block"><img src="{{ asset($news->highlight_image) }}" alt="{{ $news->title }}" /></div>
                            </div>
                            @endif
                            <em><i class="fa fa-calendar-alt"></i>{{ $news->publish_at->format('Y-m-d') }}</em>
                            {!! $news->content !!}
                        </div>
                    </div>
                </div>
                <div class="page_sidebar">
                    @include('components.latestNews')
                </div>
            </div>
        </div>
    </div>
</div>
@endsection