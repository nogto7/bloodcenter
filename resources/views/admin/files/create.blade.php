@extends('admin.layout')

@section('content')
<div class="section_container">
    <div class="section_line">
        <div class="admin_form">
            <div class="ad_main_head dcsb">
                <h3>Файл оруулах</h3>
            </div>
            <form method="POST" action="{{ route('admin.files.store') }}" enctype="multipart/form-data">
            @csrf
                <div class="dg g2 gap2">
                    <div class="form_item">
                        <input type="text" name="title" class="form_input" placeholder="Файлын нэр" required>
                    </div>
                    <div class="form_item">
                        <input type="date" name="date" class="form_input">
                    </div>
                    <div class="form_item">
                        <input type="text" name="number" class="form_input" placeholder="Дугаар">
                    </div>
                    <div class="form_item">
                        <select name="folder_id" class="form_select">
                            <option value="">— Folder сонгох —</option>
                            @foreach($folders as $folder)
                                <option value="{{ $folder->id }}">{{ $folder->name }}</option>
                                @foreach ($folder->children as $child)
                                    <option value="{{ $child->id }}">- {{ $child->name }}</option>
                                @endforeach
                            @endforeach
                        </select>
                    </div>
                    <div class="form_item">
                        <select name="menu_id" class="form_select">
                            <option value="">— Menu-д холбох —</option>
                            @include('admin.partials.menu_options', ['items' => $menus])
                        </select>
                    </div>
                    <div class="form_item">
                    <input type="file" class="form_input" name="file" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png,.webp,.gif" required>
                    <small class="form_hint">PDF, Word, Excel, PowerPoint, зураг. Хэт том файл серверийн хязгаараас хэтэрч болно.</small>
                    </div>
                </div>
                <button type="submit" class="__btn btn_primary">Upload</button>
            </form>
        </div>
    </div>
</div>
@endsection
