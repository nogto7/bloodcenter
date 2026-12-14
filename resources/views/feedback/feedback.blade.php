@extends('layout')
@section('seo_title', 'Холбоо барих')
@section('seo_description', 'Цус сэлбэлт судлалын үндэсний төвтэй холбогдох хаяг, утас, санал хүсэлт илгээх маягт.')
@section('content')
<div class="page_header">
    <div class="section_container">
        <div class="dg page_h_grid">
            <a href="{{ route('home') }}" class="back_btn"><span></span></a>
            <h2>Холбоо барих</h2>
        </div>
    </div>
</div>
<div class="section_container contact_page">
    @include('feedback.index')
</div>
@endsection
