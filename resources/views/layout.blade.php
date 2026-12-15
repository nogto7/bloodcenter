<!DOCTYPE html>
<html lang="mn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,maximum-scale=1" />

    @include('partials.seo')

    <link href="/images/favicon.png" rel="shortcut icon" type="image/png" />
    <link rel="stylesheet" type="text/css" href="{{ \App\Support\Asset::v('css/swiper.min.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ \App\Support\Asset::v('css/style.css') }}" />
    {{-- Шинэ дүр төрх. Буцаахдаа энэ мөрийг хасна. --}}
    <link rel="stylesheet" type="text/css" href="{{ \App\Support\Asset::v('css/redesign.css') }}" />
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />
    <script type="text/javascript" src="{{ \App\Support\Asset::v('js/jquery.min.js') }}"></script>
</head>
<body>
    <header class="header_wrap">
        <div class="header_topbar">
            <div class="section_container dcsb">
                <div class="dfc">
                    <div class="ht_item">Холбогдох: 70112857</div>
                    <div class="ht_item">Бямба, Ням гарагт амарна.</div>
                </div>
                <div class="dfc">
                    <div class="socials">
                        <a href="https://www.facebook.com/profile.php?id=100064388001679" target="_blank"><i class="fa-brands fa-facebook"></i></a>
                        <a href="https://www.youtube.com/@BloodcenterMongolia-le5ti" target="_blank"><i class="fa-brands fa-youtube"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="header_main">
            <div class="section_container">
                <div class="dcsb">
                    <div class="dfc header_lm">
                        <div class="logo">
                            <a href="/home" class="dg grid_logo"><span></span><div class="slogan"><p>Цус сэлбэлт судлалын <br>үндэсний төв</p></div></a>
                        </div>
                    </div>
                    <div class="menu_navigation dcsb">
                        <div class="menu_wrap">
                            <ul>
                                @foreach($menus as $menu)
                                    @include('partials.menu_item', ['item' => $menu, 'depth' => 0])
                                @endforeach
                            </ul>
                        </div>
                        <a href="https://iaac.mn/" target="_blank" rel="noopener noreferrer" class="header_banner" title="Авлигыг мэдээлэх дугаар 11-10">
                            <img src="{{ asset('images/avliga_banner.png') }}" alt="Авлигыг мэдээлэх дугаар 11-10">
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <div class="main_wrap">
        @yield('content')
    </div>
    <footer class="footer_wrap">
        <div class="section_container">
            @php $v = \App\Support\Visits::stats(); @endphp
            @if($v['total'] > 0)
            <div class="footer_visits">
                <h4 class="fv_title">Сайтын хандалт</h4>
                <ul class="fv_list">
                    <li>
                        <span class="fv_label">Өнөөдөр</span>
                        <b>{{ number_format($v['today']) }}</b>
                        @include('partials.visit_trend', ['t' => $v['today_trend'], 'against' => 'өчигдөртэй харьцуулахад'])
                    </li>
                    <li>
                        <span class="fv_label">7 хоног</span>
                        <b>{{ number_format($v['week']) }}</b>
                    </li>
                    <li>
                        <span class="fv_label">Сар</span>
                        <b>{{ number_format($v['month']) }}</b>
                        @include('partials.visit_trend', ['t' => $v['month_trend'], 'against' => 'өмнөх 30 хоногтой харьцуулахад'])
                    </li>
                    <li>
                        <span class="fv_label">Жил</span>
                        <b>{{ number_format($v['year']) }}</b>
                    </li>
                    <li class="fv_total">
                        <span class="fv_label">Нийт</span>
                        <b>{{ number_format($v['total']) }}</b>
                    </li>
                </ul>
            </div>
            @endif

            <div class="footer_bottom dcsb">
                <p>© 1963{{ date('Y') != 1963 ? ' - ' . date('Y') : '' }}. Цус сэлбэлт судлалын үндэсний төв</p>
                <p>Зохиогчийн эрх хуулиар хамгаалагдсан. Мэдээлэл хуулбарлах хориотой.</p>
            </div>
        </div>
    </footer>

    @include('partials.analytics')
    <script type="text/javascript" src="{{ \App\Support\Asset::v('js/bootstrap.min.js') }}"></script>
    <script type="text/javascript" src="{{ \App\Support\Asset::v('js/main.js') }}"></script>
</body>
</html>
