@extends('admin/layout')
@section('content')
<div class="section_container">
    <div class="section_line">
        <div class="admin_form">
            <h1 class="title">Слайд засах</h1>
            <form action="{{ route('admin.slider.update', $slider) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PATCH')
                <div class="form_item">
                    <label class="form_label">Гарчиг</label>
                    <input type="text" name="title" class="form_input" value="{{ old('title', $slider->title) }}">
                    <small class="form_hint">Гарчиг, тайлбар хоёуланг нь хоосон орхивол зөвхөн зураг бүтэн өргөнөөрөө харагдана.</small>
                    @error('title')<p>{{ $message }}</p>@enderror
                </div>
                <div class="form_item">
                    <label class="form_label">Дэс дараалал</label>
                    <input type="number" name="sort" value="{{ old('sort', $slider->sort) }}" class="form_input">
                </div>  
                <div class="form_item">
                    <label class="form_label">Дэлгэрэнгүй орох мэдээний URL</label>
                    <input name="url" value="{{ old('url', $slider->url) }}" class="form_input" placeholder="Дэлгэрэнгүй орох мэдээний URL">
                </div>
                <div class="form_item">
                    <label class="form_label">Тайлбар</label>
                    <textarea name="desc" id="" class="form_textarea">{{ old('desc', $slider->desc) }}</textarea>
                </div>
                <div class="form_item">
                    <label>Зураг</label>
                    <input type="file" name="highlight_image">
                    @if($slider->highlight_image)
                    <div class="thumbnail_img">
                        <div class="img_block">
                            <img src="{{ asset($slider->highlight_image) }}" alt="" width="100">
                        </div>
                    </div>
                    @endif
                    @error('highlight_image')<small class="form_hint is_warn">{{ $message }}</small>@enderror
                </div>
                @include('admin.slider._color', ['image' => $slider->highlight_image, 'color' => old('bg_color', $slider->bg_color)])
                <div class="form_item">
                    <label class="form-checkbox-label">
                        {{-- Тэмдэглэгээг авахад 0 очиж, слайд идэвхгүй болно --}}
                        <input type="hidden" name="active" value="0">
                        <input type="checkbox" name="active" value="1" {{ old('active', $slider->active) ? 'checked' : '' }} class="form-checkbox hidden">
                        <span class="form-checkmark"></span>
                        <span class="label-text">Идэвхтэй эсэх</span>
                    </label>
                    <small class="form_hint">Идэвхгүй слайд нүүрэнд харагдахгүй.</small>
                </div>
                <div class="dfc jce mt2">
                    <a href="{{ route('admin.home.index') }}" class="__btn">Болих</a>
                    <button type="submit" class="__btn btn_primary ml2">Шинэчлэх</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
