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

            <div class="dcsb mb2">
                <h1 class="title">Нээлтийн слайдер</h1>
                <button type="button" class="f_f_button f_file" data-bs-toggle="modal" data-bs-target="#addSlider"><span></span>Слайд нэмэх</button>
            </div>
            <p class="mb2">
                Нүүрний дээд хэсэгт эргэлдэх слайдууд. Гарчиг, тайлбар, зураг, холбоос бүр
                өөрийн слайдынх. Дарааллын дугаар багатай нь эхэлнэ.
            </p>

            <div class="table_wrap mb3">
                <table class="table_content">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Зураг</th>
                            <th>Гарчиг</th>
                            <th>Холбоос</th>
                            <th>Дараалал</th>
                            <th>Төлөв</th>
                            <th>Үйлдэл</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($sliderList as $key => $item)
                        <tr>
                            <td style="width: 40px">{{ $key + 1 }}</td>
                            <td style="width: 120px">
                                @if($item->highlight_image)
                                <div class="img_block"><img src="{{ asset($item->highlight_image) }}" alt=""></div>
                                @endif
                            </td>
                            <td>{{ $item->title ?: '—' }}</td>
                            <td>{{ $item->url ?: '—' }}</td>
                            <td style="width: 90px">{{ $item->sort }}</td>
                            <td style="width: 110px">
                                @if($item->active)
                                <span class="status status_success">Идэвхтэй</span>
                                @else
                                <span class="status status_waiting">Идэвхгүй</span>
                                @endif
                            </td>
                            <td style="width: 180px">
                                <div class="dfc">
                                    <a href="{{ route('admin.slider.edit', $item->id) }}" class="f_f_button f_edit"><span></span>Засах</a>
                                    <form action="{{ route('admin.slider.destroy', $item) }}" method="POST" style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="f_f_button f_delete ml1" onclick="return confirm('Энэ слайдыг устгах уу? Буцаах боломжгүй.')"><span></span>Устгах</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7">Слайд алга — нүүрэнд түр зуурын анхны бичиг, зураг харагдана.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <form action="{{ route('admin.home.update') }}" method="POST">
                @csrf

                <h1 class="title">Слайдын товч</h1>

                <div class="form_item">
                    <label class="form_label">Товчны бичиг</label>
                    <input type="text" name="home_hero_cta" class="form_input"
                        value="{{ old('home_hero_cta', $settings['home_hero_cta']) }}" placeholder="Донор болох">
                    <small class="form_hint">Бүх слайдад нэг бичиг. Товч хаашаа очихыг слайд бүрийн холбоосоор тогтооно; холбоосгүй слайдад товч гарахгүй.</small>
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
<div class="modal fade" id="addSlider" tabindex="-1" aria-labelledby="transfusionModal" aria-hidden="true" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="core_modal">
            <div class="modal_header">
                <h2>Слайдер нэмэх</h2>
            </div>
            <form id="sliderForm">
                @csrf
                <div class="modal_main">
                    <div class="dg g4 gap1">
                        <div class="form_item gc3">
                            <label class="form_label">Гарчиг</label>
                            <input name="title" class="form_input" placeholder="Гарчиг">
                        </div>
                        <div class="form_item">
                            <label class="form_label">Дараалал</label>
                            <input type="number" name="sort" class="form_input" placeholder="Дугаарлалт">
                        </div>
                    </div>
                    <div class="form_item">
                        <label class="form_label">Дэлгэрэнгүй орох мэдээний URL</label>
                        <input name="url" class="form_input" placeholder="Дэлгэрэнгүй орох мэдээний URL">
                    </div>
                    <div class="form_item">
                        <label class="form_label">Мэдээний товч агуулга</label>
                        <textarea name="desc" id="" class="form_textarea" placeholder="Мэдээний товч агуулга"></textarea>
                    </div>
                    <div class="form_item">
                        <label class="form_label">Зураг</label>
                        <input type="file" name="highlight_image" id="highlight_image" class="form_input hidden" hidden>

                        <div class="upload_box" onclick="document.getElementById('highlight_image').click()">
                            <img id="imagePreview" src="/images/icon_upload_file.png" alt="">
                            <p>Зураг сонгох</p>
                        </div>
                    </div>
                    <div class="form_item">
                        <div class="dfc">
                            <label class="form-radiobox-label">
                                <input type="radio" name="active" value="1" class="form-radiobox hidden" checked>
                                <span class="form-radiomark"></span>
                                <span class="label-text">Нийтлэх</span>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal_footer">
                    <div class="dfc jce">
                        <button type="button" class="__btn" data-bs-dismiss="modal"
                        aria-label="Close">Болих</button>
                        <button type="submit" onclick="closeModal('sliderModal')" class="__btn btn_primary ml2" data-bs-dismiss="modal"
                        aria-label="Close">Хадгалах</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
