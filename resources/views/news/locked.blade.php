@extends('layout')
{{-- Гарчиг, товч агуулга, зургийг энд гаргахгүй: нууц үггүй хүнд юу ч харагдах ёсгүй --}}
@section('seo_title', 'Нууц үгтэй мэдээ')
@section('seo_description', 'Энэ мэдээг нууц үгээр үзнэ.')
@section('seo_robots', 'noindex, nofollow')
@section('content')
<div class="section_container">
    <div class="news_lock">
        <i class="fa fa-lock" aria-hidden="true"></i>
        <h1>Нууц үгээ оруулна уу</h1>
        <p>Энэ мэдээ зөвхөн нууц үг мэдэх хүмүүст нээлттэй.</p>
        <form method="POST" action="{{ route('news.unlock', $slug) }}">
            @csrf
            <label class="sr_only" for="newsPassword">Нууц үг</label>
            <div class="nl_field">
                <input type="password" name="access_password" id="newsPassword" class="form_input" required maxlength="100"
                    autocomplete="off" autofocus placeholder="Нууц үг" @error('access_password') aria-invalid="true" aria-describedby="newsPasswordError" @enderror>
                <button type="button" class="nl_show" aria-pressed="false">Харах</button>
            </div>
            @error('access_password')<p class="nl_error" id="newsPasswordError" role="alert">{{ $message }}</p>@enderror
            <button type="submit" class="__btn btn_primary">Мэдээг нээх</button>
        </form>
    </div>
</div>
<script>
document.querySelector('.nl_show').addEventListener('click', function () {
    const input = document.getElementById('newsPassword');
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    this.textContent = show ? 'Нуух' : 'Харах';
    this.setAttribute('aria-pressed', show);
    input.focus();
});
</script>
@endsection
