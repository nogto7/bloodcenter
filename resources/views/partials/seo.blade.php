{{--
    Хайлтын системд зориулсан мета мэдээлэл.

    Хуудас бүр дараахыг өгч болно:
      @section('seo_title')       — гарчиг (сайтын нэр автоматаар залгагдана)
      @section('seo_description') — тайлбар (HTML байж болно, цэвэрлэгдэнэ)
      @section('seo_image')       — хуваалцах зураг (public доторх зам)
      @section('seo_type')        — article эсвэл website
      @section('seo_robots')      — жишээ нь noindex
      @section('seo_schema')      — нэмэлт JSON-LD
--}}
@php
    use App\Support\Seo;

    $seoTitle = trim($__env->yieldContent('seo_title'));
    $seoDesc = Seo::description($__env->yieldContent('seo_description'));
    $seoImage = trim($__env->yieldContent('seo_image')) ?: Seo::siteImage();
    $seoType = trim($__env->yieldContent('seo_type')) ?: 'website';
    $seoRobots = trim($__env->yieldContent('seo_robots'));
    $seoUrl = url()->current();
    $seoFullTitle = Seo::title($seoTitle);
@endphp
<title>{{ $seoFullTitle }}</title>
<meta name="description" content="{{ $seoDesc }}">
<link rel="canonical" href="{{ $seoUrl }}">
@if($seoRobots)
<meta name="robots" content="{{ $seoRobots }}">
@endif

<meta property="og:type" content="{{ $seoType }}">
<meta property="og:site_name" content="{{ Seo::SITE }}">
<meta property="og:locale" content="mn_MN">
<meta property="og:title" content="{{ $seoTitle ?: Seo::SITE }}">
<meta property="og:description" content="{{ $seoDesc }}">
<meta property="og:url" content="{{ $seoUrl }}">
<meta property="og:image" content="{{ asset($seoImage) }}">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seoTitle ?: Seo::SITE }}">
<meta name="twitter:description" content="{{ $seoDesc }}">
<meta name="twitter:image" content="{{ asset($seoImage) }}">

@hasSection('seo_schema')
@yield('seo_schema')
@else
<script type="application/ld+json">{!! Seo::organizationJsonLd() !!}</script>
@endif
