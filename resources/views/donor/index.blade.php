@extends('layout')
@section('page_title', 'Донор | Цус сэлбэлт судлалын үндэсний төв')
@section('content')
<div class="page_header">
    <div class="section_container">
        <div class="dg page_h_grid">
            <a href="{{ route('home') }}" class="back_btn"><span></span></a>
            <h2>Донор</h2>
        </div>
    </div>
</div>

<div class="section_container">
    <div class="page_wrap">
        <div class="donor_page">

            <div class="dn_block">
                <h3 class="dn_block_title">Цус авах цэг</h3>
                @if(count($collectionPoints))
                <div class="dn_points dg">
                    @foreach($collectionPoints as $point)
                    <div class="dn_point">
                        <h4>{{ $point['name'] }}</h4>
                        @if(!empty($point['location']))
                        <p class="dnp_location">{{ $point['location'] }}</p>
                        @endif
                        @if(!empty($point['scheduled_date']))
                        <p class="dnp_date">{{ $point['scheduled_date'] }}</p>
                        @endif
                        @if(!empty($point['latitude']) && !empty($point['longitude']))
                        <a class="dnp_map"
                           href="https://www.google.com/maps/search/?api=1&query={{ $point['latitude'] }},{{ $point['longitude'] }}"
                           target="_blank" rel="noopener noreferrer">Газрын зураг дээр харах</a>
                        @endif
                    </div>
                    @endforeach
                </div>
                @else
                <p class="dn_empty">Цус авах цэгийн мэдээлэл бэлтгэгдэж байна.</p>
                @endif
            </div>

            <div class="dn_block">
                <h3 class="dn_block_title">Донорт зориулсан мэдээлэл</h3>
                @if($donorNews->count())
                <ul class="dn_news">
                    @foreach($donorNews as $item)
                    <li>
                        <a href="{{ url('news/'.$item->slug) }}">{{ $item->title }}</a>
                        <span>{{ $item->created_at?->format('Y-m-d') }}</span>
                    </li>
                    @endforeach
                </ul>
                @else
                <p class="dn_empty">Мэдээлэл бэлтгэгдэж байна.</p>
                @endif
            </div>

        </div>
    </div>
</div>
@endsection
