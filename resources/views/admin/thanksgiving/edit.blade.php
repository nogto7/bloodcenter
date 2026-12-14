@extends('admin.layout')
@section('content')
<div class="admin_root folder_header">
    <div class="dcsb">
        <div class="n_breadcrumb dfc">
            <ul>
                <li><a href="{{ route('admin.menus.index') }}"><span class="bread_home"></span>Эхлэл</a></li>
                <li><a href="{{ route('admin.thanksgiving.index') }}">Талархлын өдөр</a></li>
                <li><p>{{ $event->year }} он</p></li>
            </ul>
        </div>
        <div class="fline_header dfc">
            <div class="folder_file dfc">
                <a href="{{ route('thanksgiving.year', $event->year) }}" target="_blank" class="f_f_button f_file"><span></span>Хуудсыг харах</a>
            </div>
        </div>
    </div>
</div>

<div class="section_container section_container_wide">
    <div class="section_line">
        <div class="admin_form admin_form_wide">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li class="__error">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <h1 class="title">{{ $event->year }} оны арга хэмжээ</h1>
            <p class="mb2">Энэ арга хэмжээ <b>/talarkhal/{{ $event->year }}</b> хаягаар нээгдэнэ. "Нүүр хуудсанд харуулах"-ыг тэмдэглэвэл нүүрний булан болон <b>/talarkhal</b> дээр энэ гарна.</p>

            <form action="{{ route('admin.thanksgiving.update', $event) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="dg g2 gap1">
                    <div class="form_item">
                        <label class="form_label">Он</label>
                        <input type="number" name="year" class="form_input" min="2000" max="2100"
                            value="{{ old('year', $event->year) }}">
                        <div class="__text_desc">
                            <small>Хаяг энэ оноор үүснэ: /talarkhal/{{ $event->year }}</small>
                        </div>
                    </div>
                    <div class="form_item">
                        <label class="form-checkbox-label">
                            <input type="checkbox" name="is_published" value="1" class="form-checkbox hidden"
                                {{ old('is_published', $event->is_published) ? 'checked' : '' }}>
                            <span class="form-checkmark"></span>
                            <span class="label-text">Нийтэд харагдана</span>
                        </label>
                        <label class="form-checkbox-label">
                            <input type="checkbox" name="is_featured" value="1" class="form-checkbox hidden"
                                {{ old('is_featured', $event->is_featured) ? 'checked' : '' }}>
                            <span class="form-checkmark"></span>
                            <span class="label-text">Нүүр хуудсанд харуулах</span>
                        </label>
                        <div class="__text_desc">
                            <small>Нүүр хуудсанд ганц арга хэмжээ гарна. Үүнийг тэмдэглэвэл өмнөхийнх нь тэмдэглэгээ арилна.</small>
                        </div>
                    </div>
                </div>

                <div class="form_item">
                    <label class="form_label">Арга хэмжээний төлөв</label>
                    <select name="mode" class="form_select">
                        @foreach($modes as $key => $label)
                            <option value="{{ $key }}" {{ old('mode', $event->mode) == $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    <div class="__text_desc">
                        <small>"Болж өнгөрсөн" үед видео, зураг нь эхэнд харагдаж, "Тоймыг үзэх" товч гарна. "Удахгүй болох" үед хөтөлбөр эхэнд харагдана.</small>
                    </div>
                </div>

                <div class="dg g2 gap1">
                    <div class="form_item">
                        <label class="form_label">Гарчиг</label>
                        <input type="text" name="title" class="form_input"
                            value="{{ old('title', $event->title) }}"
                            placeholder="Жишээ: Донорын талархлын өдөр">
                    </div>
                    <div class="form_item">
                        <label class="form_label">Жижиг хаяг /badge/</label>
                        <input type="text" name="badge" class="form_input"
                            value="{{ old('badge', $event->badge) }}"
                            placeholder="Жишээ: Тойм, Арга хэмжээ">
                    </div>
                </div>

                <div class="form_item">
                    <label class="form_label">Товч тайлбар</label>
                    <textarea name="short_desc" class="form_textarea"
                        placeholder="Нүүр хуудасны буланд харагдах 1-2 мөр тайлбар">{{ old('short_desc', $event->short_desc) }}</textarea>
                </div>

                <div class="dg g3 gap1">
                    <div class="form_item">
                        <label class="form_label">Огноо</label>
                        <input type="date" name="event_date" class="form_input"
                            value="{{ old('event_date', $event->event_date?->format('Y-m-d')) }}">
                    </div>
                    <div class="form_item">
                        <label class="form_label">Цаг</label>
                        <input type="text" name="event_time" class="form_input"
                            value="{{ old('event_time', $event->event_time) }}"
                            placeholder="Жишээ: 10:00 - 13:00">
                    </div>
                    <div class="form_item">
                        <label class="form_label">Байршил</label>
                        <input type="text" name="location" class="form_input"
                            value="{{ old('location', $event->location) }}"
                            placeholder="Жишээ: Төвийн хурлын танхим">
                    </div>
                </div>

                <div class="form_item">
                    <label class="form_label">Холбоо барих</label>
                    <input type="text" name="contact" class="form_input"
                        value="{{ old('contact', $event->contact) }}"
                        placeholder="Жишээ: 7011-2857 (Цус донор зохион байгуулалтын алба)">
                </div>

                <div class="form_item">
                    <label class="form_label">Үндсэн зураг</label>
                    @if($event->image)
                        <div class="admin_thumb">
                            <div class="img_block"><img src="{{ asset($event->image) }}" alt=""></div>
                        </div>
                        <label class="form-checkbox-label">
                            <input type="checkbox" name="remove_image" value="1" class="form-checkbox hidden">
                            <span class="form-checkmark"></span>
                            <span class="label-text">Одоогийн зургийг устгах</span>
                        </label>
                    @endif
                    <input type="file" name="image" class="form_input" accept="image/*">
                    <div class="__text_desc">
                        <small>jpg, png, webp. Хамгийн багадаа 1200px өргөнтэй зураг сонговол тод харагдана.</small>
                    </div>
                </div>

                <div class="form_item">
                    <label class="form_label">Дэлгэрэнгүй агуулга</label>
                    <textarea name="content" id="thanksgiving_content">{{ old('content', $event->content) }}</textarea>
                </div>

                <button type="submit" class="__btn btn_primary">Хадгалах</button>
            </form>
        </div>
    </div>
</div>

<div class="section_container section_container_wide">
    <div class="section_line">
        <div class="admin_form admin_form_wide">
            <h1 class="title">Дэд мэдээлэл нэмэх</h1>
            <p class="mb2">Хөтөлбөрийн хуваарь, талархал хүртэгчид, зургийн цомгийг нэг нэгээр нэмнэ.</p>

            <form action="{{ route('admin.thanksgiving.items.store', $event) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="dg g2 gap1">
                    <div class="form_item">
                        <label class="form_label">Хэсэг</label>
                        <select name="type" class="form_select">
                            @foreach($types as $key => $label)
                                <option value="{{ $key }}" {{ old('type') == $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form_item">
                        <label class="form_label">Гарчиг / Нэр</label>
                        <input type="text" name="title" class="form_input" value="{{ old('title') }}"
                            placeholder="Жишээ: Нээлтийн үг">
                    </div>
                </div>
                <div class="dg g3 gap1">
                    <div class="form_item">
                        <label class="form_label">Дэд гарчиг (цаг / албан тушаал)</label>
                        <input type="text" name="subtitle" class="form_input" value="{{ old('subtitle') }}"
                            placeholder="Жишээ: 10:00">
                    </div>
                    <div class="form_item">
                        <label class="form_label">Холбоос / YouTube линк</label>
                        <input type="text" name="link" class="form_input" value="{{ old('link') }}"
                            placeholder="https://www.youtube.com/watch?v=...">
                    </div>
                    <div class="form_item">
                        <label class="form_label">Дараалал</label>
                        <input type="number" name="sort" class="form_input" value="{{ old('sort') }}" min="0" placeholder="Хоосон бол төгсгөлд">
                    </div>
                </div>
                <div class="form_item">
                    <label class="form_label">Байгууллага</label>
                    <input type="text" name="organization" class="form_input" value="{{ old('organization') }}"
                        placeholder="Жишээ: Эрүүл мэндийн яам">
                    <div class="__text_desc">
                        <small>Видеог байгууллага тус бүрээр нь бүлэглэж харуулахад ашиглана. Ижил нэрээр бичсэн видеонууд нэг бүлэгт орно.</small>
                    </div>
                </div>
                <div class="form_item">
                    <label class="form_label">Тайлбар</label>
                    <textarea name="description" class="form_textarea" placeholder="Нэмэлт тайлбар">{{ old('description') }}</textarea>
                </div>
                <div class="dg g2 gap1">
                    <div class="form_item">
                        <label class="form_label">Зураг</label>
                        <input type="file" name="image" class="form_input" accept="image/*">
                        <div class="__text_desc">
                            <small>Зургийн цомогт зураг шаардлагатай. Видеонд оруулбал гарчгийн дээр байгууллагын лого болж харагдана</small>
                        </div>
                    </div>
                    <div class="form_item">
                        <label class="form-checkbox-label">
                            <input type="checkbox" name="is_active" value="1" class="form-checkbox hidden" checked>
                            <span class="form-checkmark"></span>
                            <span class="label-text">Идэвхтэй</span>
                        </label>
                    </div>
                </div>
                <button type="submit" class="__btn btn_primary">Нэмэх</button>
            </form>
        </div>
    </div>
</div>

<div class="section_container section_container_wide">
    <div class="section_line">
        <div class="admin_form admin_form_wide">
            <h1 class="title">Оруулсан дэд мэдээлэл</h1>
        @foreach($types as $typeKey => $typeLabel)
        <div class="tp_admin_group">
            <h3 class="tp_admin_subtitle">{{ $typeLabel }}</h3>
            <div class="table_wrap">
            <table class="table_content">
                <thead>
                    <tr>
                        <th style="width: 50px">#</th>
                        <th style="width: 100px">Зураг</th>
                        <th>Гарчиг</th>
                        <th>Дэд гарчиг</th>
                        <th>Байгууллага</th>
                        <th style="width: 130px">Дараалал</th>
                        <th style="width: 100px">Төлөв</th>
                        <th style="width: 180px">Үйлдэл</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items[$typeKey] as $key => $item)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>
                            @if($item->image)
                            <div class="img_block"><img src="{{ asset($item->image) }}" alt=""></div>
                            @endif
                        </td>
                        <td>{{ $item->title }}</td>
                        <td>{{ $item->subtitle }}</td>
                        <td>{{ $item->organization }}</td>
                        <td style="width: 130px">
                            @include('admin.partials.order_move', [
                                'type' => 'thanksgiving',
                                'id' => $item->id,
                                'first' => $key === 0,
                                'last' => $key === count($items[$typeKey]) - 1,
                            ])
                        </td>
                        <td>
                            @if($item->is_active)
                                <span class="status status_success">Идэвхтэй</span>
                            @else
                                <span class="status status_waiting">Идэвхгүй</span>
                            @endif
                        </td>
                        <td>
                            <div class="dfc">
                                <a href="{{ route('admin.thanksgiving.items.edit', $item) }}" class="f_f_button f_edit"><span></span>Засах</a>
                                <form action="{{ route('admin.thanksgiving.items.destroy', $item) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="f_f_button f_delete ml1" onclick="return confirm('Та устгахдаа итгэлтэй байна уу?')"><span></span>Устгах</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8">Мэдээлэл ороогүй байна</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            </div>
        </div>
        @endforeach
        </div>
    </div>
</div>

@include('admin.partials.tinymce', [
    'selector' => '#thanksgiving_content',
    'uploadUrl' => route('admin.thanksgiving.upload'),
])
@endsection
