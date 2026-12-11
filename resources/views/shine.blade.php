<!DOCTYPE html>
<html lang="mn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Нүүр хуудасны шинэ загвар | Цус сэлбэлт судлалын үндэсний төв</title>
    <meta name="robots" content="noindex">
    <link rel="stylesheet" href="{{ asset('css/shine.css') }}?v={{ filemtime(public_path('css/shine.css')) }}">
</head>
<body>

<div class="sh_topbar">
    <div class="shell">
        <div><b>70112857</b><span class="sep">·</span>Даваа – Баасан<span class="sep">·</span>Бямба, Ням гарагт амарна</div>
        <div>Монгол</div>
    </div>
</div>

<header class="sh_head">
    <div class="shell">
        <a href="#" class="sh_brand">
            <img src="{{ asset('images/transfusion-logo.png') }}" alt="">
            <span>Цус сэлбэлт судлалын үндэсний төв</span>
        </a>
        <nav class="sh_nav">
            <a href="#" class="on">Донор болох</a>
            <a href="#">Цус хэрэгтэй бол</a>
            <a href="#">Бидний тухай</a>
            <a href="#">Мэдээ</a>
            <a href="#">Ил тод байдал</a>
        </nav>
    </div>
</header>

<section class="sh_hero">
    <div class="shell">
        <div>
            <h1>Цус бол үйлдвэрлэдэг зүйл биш</h1>
            <p class="lede">Эмнэлэгт хэрэглэгдэж буй цус бүр хэн нэгний сайн дураараа өгсөн цус юм. Өнөөдөр хэрэгтэй байгаа хүн хүлээж байна.</p>
            <div class="sh_cta">
                <a href="{{ route('donor') }}" class="sh_btn">Донор болох</a>
                <a href="#" class="sh_btn_ghost">Цус хэрэгтэй бол</a>
            </div>
            <p class="reach">Утас <b>70112857</b> · Даваа – Баасан</p>
        </div>

        <aside class="sh_stock">
            <header>
                <h2>Цусны нөөц</h2>
                <time>{{ now()->format('m/d H:i') }}</time>
            </header>
            <div class="sh_rows">
                @foreach($stock as $row)
                <div class="sh_row {{ $row['level'] === 'low' ? 'low' : '' }}">
                    <span class="sh_grp">{{ $row['group'] }}</span>
                    <span class="sh_bar"><i style="width: {{ $row['pct'] }}%"></i></span>
                    <span class="sh_lvl">{{ $row['label'] }}</span>
                </div>
                @endforeach
            </div>
            <footer>Нөөц багасмагц тухайн бүлгийн донорт мэдэгдэнэ.</footer>
        </aside>
    </div>
</section>

<section class="sh_tasks">
    <div class="shell">
        <div class="sh_task">
            <h3>Донор болох</h3>
            <p>Шаардлага, цус өгөх явц, ойролцоох цэгүүд.</p>
            <a href="{{ route('donor') }}">Эхлэх</a>
        </div>
        <div class="sh_task">
            <h3>Цус хэрэгтэй бол</h3>
            <p>Өвчтөний төлөө цус хүсэх журам, бүрдүүлэх бичиг.</p>
            <a href="#">Журам харах</a>
        </div>
        <div class="sh_task">
            <h3>Явуулын цэг</h3>
            <p>Энэ долоо хоногт цус авах баг хаана ажиллах вэ.</p>
            <a href="{{ route('donor') }}">Хуваарь харах</a>
        </div>
    </div>
</section>

<section class="sh_news">
    <div class="shell">
        <div class="top">
            <h2>Мэдээ</h2>
            <a href="{{ url('news') }}" class="all">Бүх мэдээ</a>
        </div>
        <ul>
            @foreach($news as $item)
            <li>
                <a href="{{ url('news/'.$item->slug) }}">
                    <h3>{{ $item->title }}</h3>
                    <time>{{ $item->created_at?->format('Y-m-d') }}</time>
                </a>
            </li>
            @endforeach
        </ul>
    </div>
</section>

<section class="sh_open">
    <div class="shell">
        <h2>Ил тод байдал</h2>
        <ul>
            <li><a href="https://shilendans.gov.mn/organization/12784" target="_blank" rel="noopener noreferrer">Шилэн данс</a></li>
            <li><a href="#">Төсөв, гүйцэтгэл</a></li>
            <li><a href="#">Худалдан авах ажиллагаа</a></li>
            <li><a href="#">Хууль, эрх зүй</a></li>
            <li><a href="#">Авлигын эсрэг</a></li>
        </ul>
    </div>
</section>

<footer class="sh_foot">
    <div class="shell">
        <span>© 1963 – {{ now()->year }}. Цус сэлбэлт судлалын үндэсний төв</span>
        <span>Загварын туршилт — үндсэн сайтад нөлөөлөхгүй</span>
    </div>
</footer>

</body>
</html>
