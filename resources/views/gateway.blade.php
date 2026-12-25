<!DOCTYPE html>
<html lang="mn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    @php use App\Support\Seo; $desc = Seo::siteDescription(); @endphp
    <title>{{ Seo::SITE }}</title>
    <meta name="description" content="{{ $desc }}">
    <link rel="canonical" href="{{ url('/') }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ Seo::SITE }}">
    <meta property="og:locale" content="mn_MN">
    <meta property="og:title" content="{{ Seo::SITE }}">
    <meta property="og:description" content="{{ $desc }}">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:image" content="{{ asset(Seo::siteImage()) }}">
    <meta name="twitter:card" content="summary_large_image">

    <script type="application/ld+json">{!! Seo::organizationJsonLd() !!}</script>

    <link href="{{ asset('images/favicon.png') }}" rel="shortcut icon" type="image/png">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="guide_wrap">
    <div class="guide_main">
        <div class="dg g2">
            <div class="guide_home">
                <div class="home_abs">
                    <h1>Таны өгсөн цус бусдад амьдрал бэлэглэнэ</h1>
                </div>
                <div class="img_block">
                    <img src="{{ asset('images/blood-donation.jpg') }}" alt="Цэргийн алба хаагчдаас донорын цус авч байгаа нь">
                </div>
            </div>
            <div class="guide_content">
                <div class="guide_header">
                    <div class="guide_logo"><span></span></div>
                    <div class="slogan"><p>Цус сэлбэлт судлалын <br>үндэсний төв</p></div>
                </div>
                @include('components.new_year_link')
                <div class="guide_items">
                    <a href="{{ route('home') }}" class="guide_item">
                        <div class="guide_icon home"><span></span></div>
                        <div class="desc">
                            <h2>Нүүр хуудас</h2>
                            <p>Цус сэлбэлт судлалын үндэсний төв</p>
                        </div>
                    </a>
                    <a href="{{ route('donor') }}" class="guide_item">
                        <div class="guide_icon donor"><span></span></div>
                        <div class="desc">
                            <h2>Донор</h2>
                            <p>Цусны донор</p>
                        </div>
                    </a>
                    <a href="{{ $shilenDans }}" class="guide_item" target="_blank" rel="noopener noreferrer">
                        <div class="guide_icon shilen"><span></span></div>
                        <div class="desc">
                            <h2>Шилэн данс</h2>
                            <p>Цахим ил тод байдал</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@include('partials.analytics')
</body>
</html>
