@extends('admin.layout')
@section('content')
<div class="admin_root folder_header">
    <div class="dcsb">
        <div class="n_breadcrumb dfc">
            <ul>
                <li><a href="/admin/menus"><span class="bread_home"></span>Эхлэл</a></li>
                <li><p>Нүүр хуудас</p></li>
            </ul>
        </div>
        <div class="fline_header dfc">
            <div class="folder_file dfc">
                <a href="{{ route('home') }}" target="_blank" class="f_f_button f_file"><span></span>Хуудсыг харах</a>
            </div>
        </div>
    </div>
</div>

<div class="section_container">
    <div class="section_line">
        <div class="admin_form">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li class="__error">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <h1 class="title">Нээлтийн хэсэг</h1>
            <p class="mb2">
                Гарчиг, тайлбар, зураг, холбоосыг
                <a href="/admin/slider" class="__link">Слайдер</a> хэсгээс удирдана —
                идэвхтэй эхний слайд нүүрэнд гарна.
            </p>

            <div class="tp_admin_group mb2">
                @if($slide)
                <div class="dg g2 gap2">
                    @if($hero['image'])
                    <div class="admin_thumb">
                        <div class="img_block"><img src="{{ asset($hero['image']) }}" alt=""></div>
                    </div>
                    @endif
                    <div>
                        <h3 class="tp_admin_subtitle">Одоо харагдаж байгаа</h3>
                        <p><strong>{{ $hero['title'] }}</strong></p>
                        <p class="form_hint">{{ $hero['lede'] }}</p>
                        <p class="form_hint">Холбоос: {{ $hero['cta_url'] }}</p>
                    </div>
                </div>
                @else
                <p class="form_hint">
                    Идэвхтэй слайд алга байна — нүүрэнд түр зуурын анхны бичиг, зураг харагдана.
                    <a href="/admin/slider" class="__link">Слайдер нэмэх</a>
                </p>
                @endif
            </div>

            <form action="{{ route('admin.home.update') }}" method="POST">
                @csrf

                <div class="form_item">
                    <label class="form_label">Товчны бичиг</label>
                    <input type="text" name="home_hero_cta" class="form_input"
                        value="{{ old('home_hero_cta', $settings['home_hero_cta']) }}" placeholder="Донор болох">
                    <small class="form_hint">Товч хаашаа очихыг слайдын холбоосоор тогтооно.</small>
                </div>

                <h1 class="title mt3">Хурдан холбоос</h1>
                <p class="mb2">Нээлтийн доор харагдах {{ $tileCount }} булан. Гарчгийг нь хоосон орхивол тухайн булан харагдахгүй.</p>

                @for($i = 1; $i <= $tileCount; $i++)
                <div class="tp_admin_group">
                    <h3 class="tp_admin_subtitle">{{ $i }}-р булан</h3>
                    <div class="dg g2 gap1">
                        <div class="form_item">
                            <label class="form_label">Гарчиг</label>
                            <input type="text" name="home_tile{{ $i }}_title" class="form_input"
                                value="{{ old('home_tile'.$i.'_title', $settings['home_tile'.$i.'_title']) }}">
                        </div>
                        <div class="form_item">
                            <label class="form_label">Холбоос</label>
                            <input type="text" name="home_tile{{ $i }}_url" class="form_input"
                                value="{{ old('home_tile'.$i.'_url', $settings['home_tile'.$i.'_url']) }}" placeholder="/donor">
                        </div>
                    </div>
                    <div class="dg g2 gap1">
                        <div class="form_item">
                            <label class="form_label">Тайлбар</label>
                            <input type="text" name="home_tile{{ $i }}_desc" class="form_input"
                                value="{{ old('home_tile'.$i.'_desc', $settings['home_tile'.$i.'_desc']) }}">
                        </div>
                        <div class="form_item">
                            <label class="form_label">Холбоосын бичиг</label>
                            <input type="text" name="home_tile{{ $i }}_label" class="form_input"
                                value="{{ old('home_tile'.$i.'_label', $settings['home_tile'.$i.'_label']) }}" placeholder="Эхлэх">
                        </div>
                    </div>
                </div>
                @endfor

                <div class="dfc jce mt2">
                    <button type="submit" class="__btn btn_primary">Хадгалах</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
