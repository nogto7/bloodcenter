@extends('admin.layout')
@section('content')
<div class="admin_root folder_header">
    <div class="dcsb">
        <div class="n_breadcrumb dfc">
            <ul>
                <li><a href="{{ route('admin.thanksgiving.index') }}"><span class="bread_home"></span>Талархлын өдөр</a></li>
                @if($event)
                <li><a href="{{ route('admin.thanksgiving.edit', $event) }}">{{ $event->year }} он</a></li>
                @endif
                <li><p>Дэд мэдээлэл засах</p></li>
            </ul>
        </div>
    </div>
</div>
<div class="section_container">
    <div class="section_line">
        <div class="admin_form">
            <h1 class="title">Дэд мэдээлэл засах</h1>
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li class="__error">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('admin.thanksgiving.items.update', $item) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="dg g2 gap1">
                    <div class="form_item">
                        <label class="form_label">Хэсэг</label>
                        <select name="type" class="form_select">
                            @foreach($types as $key => $label)
                                <option value="{{ $key }}" {{ old('type', $item->type) == $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form_item">
                        <label class="form_label">Гарчиг / Нэр</label>
                        <input type="text" name="title" class="form_input" value="{{ old('title', $item->title) }}">
                    </div>
                </div>
                <div class="dg g3 gap1">
                    <div class="form_item">
                        <label class="form_label">Дэд гарчиг (цаг / албан тушаал)</label>
                        <input type="text" name="subtitle" class="form_input" value="{{ old('subtitle', $item->subtitle) }}">
                    </div>
                    <div class="form_item">
                        <label class="form_label">Холбоос / YouTube линк</label>
                        <input type="text" name="link" class="form_input" value="{{ old('link', $item->link) }}"
                            placeholder="https://www.youtube.com/watch?v=...">
                    </div>
                    <div class="form_item">
                        <label class="form_label">Дараалал</label>
                        <input type="number" name="sort" class="form_input" value="{{ old('sort', $item->sort) }}" min="0">
                    </div>
                </div>
                <div class="form_item">
                    <label class="form_label">Байгууллага</label>
                    <input type="text" name="organization" class="form_input"
                        value="{{ old('organization', $item->organization) }}"
                        placeholder="Жишээ: Эрүүл мэндийн яам">
                    <div class="__text_desc">
                        <small>Видеог байгууллагаар нь бүлэглэхэд ашиглана</small>
                    </div>
                </div>
                <div class="form_item">
                    <label class="form_label">Тайлбар</label>
                    <textarea name="description" class="form_textarea">{{ old('description', $item->description) }}</textarea>
                </div>
                <div class="form_item">
                    <label class="form_label">Зураг</label>
                    @if($item->image)
                        <div class="admin_thumb">
                            <div class="img_block"><img src="{{ asset($item->image) }}" alt=""></div>
                        </div>
                        <label class="form-checkbox-label">
                            <input type="checkbox" name="remove_image" value="1" class="form-checkbox hidden">
                            <span class="form-checkmark"></span>
                            <span class="label-text">Одоогийн зургийг устгах</span>
                        </label>
                    @endif
                    <input type="file" name="image" class="form_input" accept="image/*">
                </div>
                <div class="form_item">
                    <label class="form-checkbox-label">
                        <input type="checkbox" name="is_active" value="1" class="form-checkbox hidden"
                            {{ old('is_active', $item->is_active) ? 'checked' : '' }}>
                        <span class="form-checkmark"></span>
                        <span class="label-text">Идэвхтэй</span>
                    </label>
                </div>
                <div class="dfc">
                    <a href="{{ $event ? route('admin.thanksgiving.edit', $event) : route('admin.thanksgiving.index') }}" class="__btn">Болих</a>
                    <button type="submit" class="__btn btn_primary ml2">Хадгалах</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
