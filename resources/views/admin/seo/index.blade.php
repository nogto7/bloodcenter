@extends('admin.layout')
@section('content')
<div class="admin_root folder_header">
    <div class="dcsb">
        <div class="n_breadcrumb dfc">
            <ul>
                <li><a href="{{ route('admin.menus.index') }}"><span class="bread_home"></span>Эхлэл</a></li>
                <li><p>Хайлтын систем</p></li>
            </ul>
        </div>
        <div class="fline_header dfc">
            <div class="folder_file dfc">
                <a href="{{ $sitemapUrl }}" target="_blank" class="f_f_button f_file"><span></span>sitemap.xml</a>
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

            <h1 class="title">Хайлтын системийн анхны утга</h1>
            <p class="mb2">
                Google болон бусад хайлтын систем, Facebook дээр хуваалцахад
                харагдах мэдээлэл. Хуудас бүр өөрийн гарчиг, тайлбартай —
                эдгээр нь зөвхөн хуудас өөрөө өгөөгүй үед хэрэглэгдэнэ.
            </p>

            <form action="{{ route('admin.seo.update') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form_item">
                    <label class="form_label">Сайтын тайлбар</label>
                    <textarea name="seo_description" class="form_textarea" rows="3"
                        maxlength="300">{{ old('seo_description', $settings['seo_description']) }}</textarea>
                    <small class="form_hint">
                        Хайлтын үр дүнд гарчгийн доор харагдана. 150–160 тэмдэгт тохиромжтой —
                        үүнээс урт бол таслагдана.
                    </small>
                </div>

                <div class="form_item">
                    <label class="form_label">Түлхүүр үг</label>
                    <input type="text" name="seo_keywords" class="form_input"
                        value="{{ old('seo_keywords', $settings['seo_keywords']) }}"
                        placeholder="цус, донор, цус сэлбэлт">
                    <small class="form_hint">
                        Google үүнийг тооцдоггүй. Зөвхөн дотоод бүртгэлд хэрэгтэй бол бөглөнө.
                    </small>
                </div>

                <div class="form_item">
                    <label class="form_label">Хуваалцах зураг</label>
                    @if($image)
                    <div class="admin_thumb mb1">
                        <div class="img_block"><img src="{{ asset($image) }}" alt=""></div>
                    </div>
                    @endif
                    <input type="file" name="image" class="form_input" accept="image/*">
                    <small class="form_hint">
                        Facebook, Messenger дээр холбоос хуваалцахад гарах зураг.
                        1200×630 орчим хэмжээтэй байвал тохиромжтой.
                    </small>
                </div>

                <button type="submit" class="__btn btn_primary mt3">Хадгалах</button>
            </form>

            <h1 class="title mt4">Одоогийн байдал</h1>
            <div class="tp_admin_group">
                <h3 class="tp_admin_subtitle">Хайлтын үр дүнд ойролцоогоор ингэж харагдана</h3>
                <p><strong>{{ \App\Support\Seo::SITE }}</strong></p>
                <p class="form_hint">{{ url('/') }}</p>
                <p class="form_hint">{{ $description }}</p>
            </div>

            <p class="form_hint mt2">
                Сайтын бүх хуудсын жагсаалт <a href="{{ $sitemapUrl }}" target="_blank" class="__link">sitemap.xml</a>-д
                автоматаар шинэчлэгдэнэ — шинэ мэдээ нэмэх бүрт гараар засах шаардлагагүй.
                Google Search Console-д нэг удаа бүртгүүлэхэд хангалттай.
            </p>
        </div>
    </div>
</div>
@endsection
