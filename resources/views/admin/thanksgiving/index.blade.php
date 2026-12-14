@extends('admin.layout')
@section('content')
<div class="admin_root folder_header">
    <div class="dcsb">
        <div class="n_breadcrumb dfc">
            <ul>
                <li><a href="{{ route('admin.menus.index') }}"><span class="bread_home"></span>Эхлэл</a></li>
                <li><p>Талархлын өдөр</p></li>
            </ul>
        </div>
        <div class="fline_header dfc">
            <div class="folder_file dfc">
                <a href="{{ route('thanksgiving.show') }}" target="_blank" class="f_f_button f_file"><span></span>Хуудсыг харах</a>
                <button type="button" class="f_f_button f_file ml1" data-bs-toggle="modal" data-bs-target="#addEvent"><span></span>Арга хэмжээ нэмэх</button>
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

            <h1 class="title">Талархлын өдрийн арга хэмжээ</h1>
            <p class="mb2">Жил бүрийн арга хэмжээ тус тусдаа бүртгэгдэнэ. Нэг дээр нь дарж мэдээлэл, хөтөлбөр, талархал хүртэгчид, видеог нь оруулна.</p>

            @forelse($groups as $modeKey => $list)
            <div class="tp_admin_group">
                <h3 class="tp_admin_subtitle">{{ $modes[$modeKey] }}</h3>
                <div class="table_wrap">
                <table class="table_content">
                    <thead>
                        <tr>
                            <th style="width: 50px">#</th>
                            <th style="width: 90px">Он</th>
                            <th>Гарчиг</th>
                            <th style="width: 180px">Огноо</th>
                            <th style="width: 110px">Мэдээлэл</th>
                            <th style="width: 190px">Төлөв</th>
                            <th style="width: 180px">Үйлдэл</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($list as $key => $event)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td><b>{{ $event->year }}</b></td>
                            <td>
                                <a href="{{ route('admin.thanksgiving.edit', $event) }}">{{ $event->title ?: 'Гарчиг ороогүй' }}</a>
                            </td>
                            <td>{{ $event->event_date ? \App\Support\Thanksgiving::formatDate($event->event_date->format('Y-m-d')) : '—' }}</td>
                            <td>{{ $event->items_count }} зүйл</td>
                            <td>
                                @if($event->is_published)
                                    <span class="status status_success">Нийтэд харагдана</span>
                                @else
                                    <span class="status status_waiting">Нуугдсан</span>
                                @endif
                                @if($event->is_featured)
                                    <span class="status status_success">Нүүрэнд</span>
                                @endif
                            </td>
                            <td>
                                <div class="dfc">
                                    <a href="{{ route('admin.thanksgiving.edit', $event) }}" class="f_f_button f_edit"><span></span>Засах</a>
                                    <form action="{{ route('admin.thanksgiving.destroy', $event) }}" method="POST" style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="f_f_button f_delete ml1"
                                            onclick="return confirm('{{ $event->year }} оны арга хэмжээг доторх {{ $event->items_count }} зүйлтэй нь устгах уу? Үүнийг буцаах боломжгүй.')"><span></span>Устгах</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7">Энд арга хэмжээ алга</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                </div>
            </div>
            @empty
            <p>Арга хэмжээ бүртгэгдээгүй байна.</p>
            @endforelse
        </div>
    </div>
</div>

<div class="modal fade" id="addEvent" tabindex="-1" aria-labelledby="transfusionModal" aria-hidden="true" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="core_modal">
            <div class="modal_header">
                <h2>Арга хэмжээ нэмэх</h2>
            </div>
            <form action="{{ route('admin.thanksgiving.store') }}" method="POST">
                @csrf
                <div class="modal_main">
                    <div class="dg g2 gap1">
                        <div class="form_item">
                            <label class="form_label">Он</label>
                            <input type="number" name="year" class="form_input" min="2000" max="2100"
                                value="{{ old('year', $nextYear) }}">
                        </div>
                        <div class="form_item">
                            <label class="form_label">Төлөв</label>
                            <select name="mode" class="form_select">
                                @foreach($modes as $key => $label)
                                    <option value="{{ $key }}" {{ old('mode', 'upcoming') == $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form_item">
                        <label class="form_label">Гарчиг</label>
                        <input type="text" name="title" class="form_input" value="{{ old('title') }}"
                            placeholder="Жишээ: Донорын талархлын өдөр">
                    </div>
                    <div class="form_item">
                        <label class="form_label">Огноо</label>
                        <input type="date" name="event_date" class="form_input" value="{{ old('event_date') }}">
                    </div>
                    <div class="form_item">
                        <label class="form-checkbox-label">
                            <input type="checkbox" name="is_published" value="1" class="form-checkbox hidden" checked>
                            <span class="form-checkmark"></span>
                            <span class="label-text">Нийтэд харагдана</span>
                        </label>
                    </div>
                    <div class="__text_desc">
                        <small>Үүсгэсний дараа дэлгэрэнгүй мэдээлэл, хөтөлбөр, талархал хүртэгчид, видеог нь оруулна.</small>
                    </div>
                </div>
                <div class="modal_footer">
                    <div class="dfc jce">
                        <button type="button" class="__btn" data-bs-dismiss="modal" aria-label="Close">Болих</button>
                        <button type="submit" class="__btn btn_primary ml2">Үүсгэх</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
