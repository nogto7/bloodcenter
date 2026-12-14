@extends('admin.layout')
@section('content')
<div class="admin_root folder_header">
    <div class="dcsb">
        <div class="n_breadcrumb dfc">
            <ul>
                <li><a href="{{ route('admin.menus.index') }}"><span class="bread_home"></span>Эхлэл</a></li>
                <li><p>Донорын булан</p></li>
            </ul>
        </div>
        <div class="fline_header dfc">
            <div class="folder_file dfc">
                <a href="{{ route('donor') }}" target="_blank" class="f_f_button f_file"><span></span>Хуудсыг харах</a>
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

            <h1 class="title">Донорын булан</h1>
            <p class="mb2">Доорх мэдээлэл үүд хуудасны <b>Донор</b> хаалга буюу <b>/donor</b> хуудсанд харагдана.</p>

            <form action="{{ route('admin.donor.update') }}" method="POST">
                @csrf

                <div class="form_item">
                    <label class="form_label">Товч танилцуулга</label>
                    <textarea name="donor_lead" class="form_textarea"
                        placeholder="Хуудасны эхэнд харагдах 1-2 өгүүлбэр">{{ old('donor_lead', $settings['donor_lead']) }}</textarea>
                </div>

                <div class="dg g2 gap1">
                    <div class="form_item">
                        <label class="form_label">Холбоо барих утас</label>
                        <input type="text" name="donor_phone" class="form_input"
                            value="{{ old('donor_phone', $settings['donor_phone']) }}" placeholder="70112857">
                    </div>
                    <div class="form_item">
                        <label class="form_label">Ажиллах цаг</label>
                        <input type="text" name="donor_hours" class="form_input"
                            value="{{ old('donor_hours', $settings['donor_hours']) }}"
                            placeholder="Даваа – Баасан, 08:30 – 16:30">
                    </div>
                </div>

                <div class="form_item">
                    <label class="form_label">Хаяг</label>
                    <input type="text" name="donor_address" class="form_input"
                        value="{{ old('donor_address', $settings['donor_address']) }}"
                        placeholder="Хоосон бол хуудсанд харагдахгүй">
                </div>

                <div class="form_item">
                    <label class="form_label">Цус өгөх явц</label>
                    <textarea name="donor_steps" class="form_textarea" rows="5"
                        placeholder="Мөр бүрт нэг алхам бичнэ. Жишээ:&#10;Бүртгэл&#10;Эрүүл мэндийн үзлэг&#10;Цус өгөх&#10;Амралт">{{ old('donor_steps', $settings['donor_steps']) }}</textarea>
                    <small class="form_hint">Мөр бүр нэг алхам болж, дугаарлагдан харагдана.</small>
                </div>

                <div class="form_item">
                    <label class="form_label">Донор болох шаардлага</label>
                    <textarea name="donor_requirements" id="donor_requirements">{{ old('donor_requirements', $settings['donor_requirements']) }}</textarea>
                    <small class="form_hint is_warn">Нас, жин, цус өгөх хоорондын хугацаа зэрэг шаардлагыг төвийн эмнэлгийн мэргэжилтний баталсан эх сурвалжаас оруулна уу.</small>
                </div>

                <div class="dfc jce mt2">
                    <button type="submit" class="__btn btn_primary">Хадгалах</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@include('admin.partials.tinymce', [
    'selector' => '#donor_requirements',
    'uploadUrl' => route('admin.thanksgiving.upload'),
])
