@extends('admin/layout')
@section('content')
{{-- Засах хуудаснаас жагсаалт руу буцах зам: зүүн талд нь эрэмбэ,
     баруун талд нь шууд буцах товч. Хадгалах нь энэ хуудасны үндсэн
     үйлдэл тул буцах товчийг хоёрдогч хэлбэрээр үлдээв. --}}
<div class="admin_root folder_header">
    <div class="dcsb">
        <div class="n_breadcrumb dfc">
            <ul>
                <li><a href="{{ route('admin.menus.index') }}"><span class="bread_home"></span>Эхлэл</a></li>
                <li><a href="{{ route('admin.news.index') }}">Мэдээ мэдээллийн жагсаалт</a></li>
                <li><p>Засах</p></li>
            </ul>
        </div>
        <div class="fline_header dfc">
            <a href="{{ route('admin.news.index') }}" class="__btn">Жагсаалт руу буцах</a>
        </div>
    </div>
</div>
<div class="section_container">
    <div class="section_line">
        <div class="admin_form">
            <h1 class="title">Мэдээллийг засах</h1>
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li class="__error">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('admin.news.update', $news) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PATCH')
                <div class="dg g3 gap1">
                    <div class="form_item">
                        <label class="form_label">Гарчиг</label>
                        <input type="text" name="title" class="form_input" value="{{ old('title', $news->title) }}">
                        @error('title')<p>{{ $message }}</p>@enderror
                    </div>
                    <div class="form_item">
                        <label class="form_label">Хамаарах цэс</label>
                        <select name="menu_id" class="form_select">
                            <option value="">— Menu-д холбох —</option>
                            @foreach($menus as $menu)
                                <option value="{{ $menu->id }}" 
                                    {{ old('menu_id', $news->menu_id) == $menu->id ? 'selected' : '' }}>
                                    {{ $menu->title }}
                                </option>
                                @foreach($menu->children as $child)
                                    <option value="{{ $child->id }}" 
                                        {{ old('menu_id', $news->menu_id) == $child->id ? 'selected' : '' }}>
                                        — {{ $child->title }}
                                    </option>
                                @endforeach
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form_item">
                    <label class="form_label">Нийтлэх огноо</label>
                    <input type="datetime-local" name="publish_at" value="{{ old('publish_at', $news->publish_at?->format('Y-m-d\TH:i')) }}" class="form_input">
                </div>  
                <div class="form_item">
                    <label class="form_label">Товч агуулга</label>
                    <textarea name="excerpt" class="form_textarea">{{ old('excerpt', $news->excerpt) }}</textarea>
                    @error('excerpt')<p>{{ $message }}</p>@enderror
                </div>
                <div class="form_item">
                    <label class="form_label">Агуулга</label>
                    <textarea name="content" id="content" class="form_textarea">{{ old('content', $news->content) }}</textarea>
                    @error('content')<p>{{ $message }}</p>@enderror
                </div>
                <div class="form_item">
                    <label>Онцлох зураг</label>
                    <input type="file" name="highlight_image" accept="image/*">
                    @if($news->highlight_image)
                    <div class="thumbnail_img">
                        <div class="img_block"><img src="{{ asset($news->highlight_image) }}" alt="" width="100"></div>
                    </div>
                    @endif
                    @error('highlight_image')<p class="__error">{{ $message }}</p>@enderror
                </div>
                @if(auth()->user()->role === 'admin' || auth()->user()->role === 'publisher')
                <div class="form_item">
                    <div class="dfc">
                        <label class="form-checkbox-label">
                            <input type="checkbox" name="is_active" value="0" {{ old('is_active', $news->is_active) ? 'checked' : '' }} class="form-checkbox hidden">
                            <span class="form-checkmark"></span>
                            <span class="label-text">Нийтлэх</span>
                        </label>
                        <label class="form-checkbox-label ml2">
                            <input type="checkbox" name="unlisted" value="1" {{ old('unlisted', $news->unlisted) ? 'checked' : '' }} class="form-checkbox hidden">
                            <span class="form-checkmark"></span>
                            <span class="label-text">Жагсаалтад харуулахгүй</span>
                        </label>
                        @if(auth()->user()->role === 'admin')
                        <label class="form-checkbox-label ml2">
                            <input type="checkbox" name="highlight" value="0" {{ old('highlight', $news->highlight) ? 'checked' : '' }} class="form-checkbox hidden">
                            <span class="form-checkmark"></span>
                            <span class="label-text">Онцлох эсэх</span>
                        </label>
                        @endif
                    </div>
                    <small class="form_hint is_warn">«Жагсаалтад харуулахгүй» гэвэл мэдээ сайтын жагсаалт, хайлтын системд гарахгүй, зөвхөн холбоос буюу QR кодоор нээгдэнэ. «Нийтлэх»-ийг тэмдэглэх шаардлагагүй.</small>
                </div>
                @include('admin.news._password', ['password' => old('access_password', $news->access_password)])
                @endif
                <button type="submit" class="__btn btn_primary">Шинэчлэх</button>
            </form>
        </div>
    </div>
</div>
@include('admin.partials.tinymce')
@endsection
