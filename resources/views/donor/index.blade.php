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

            @if($page['lead'])
            <p class="dn_lead">{{ $page['lead'] }}</p>
            @endif

            <div class="dn_meta dg">
                <div class="dn_meta_item">
                    <span class="dnm_icon"><i class="fa fa-phone"></i></span>
                    <div>
                        <em>Холбоо барих</em>
                        <a href="tel:{{ preg_replace('/\s+/', '', $page['phone']) }}">{{ $page['phone'] }}</a>
                    </div>
                </div>
                <div class="dn_meta_item">
                    <span class="dnm_icon"><i class="fa fa-clock"></i></span>
                    <div>
                        <em>Ажиллах цаг</em>
                        <p>{{ $page['hours'] }}</p>
                    </div>
                </div>
                @if($page['address'])
                <div class="dn_meta_item">
                    <span class="dnm_icon"><i class="fa fa-location-dot"></i></span>
                    <div>
                        <em>Хаяг</em>
                        <p>{{ $page['address'] }}</p>
                    </div>
                </div>
                @endif
            </div>

            @if($page['requirements'])
            <div class="dn_block">
                <h3 class="dn_block_title">Донор болох шаардлага</h3>
                <div class="dn_rich">{!! $page['requirements'] !!}</div>
            </div>
            @endif

            @if(count($page['steps']))
            <div class="dn_block">
                <h3 class="dn_block_title">Цус өгөх явц</h3>
                <ol class="dn_steps dg">
                    @foreach($page['steps'] as $i => $step)
                    <li>
                        <span class="dns_no">{{ $i + 1 }}</span>
                        <p>{{ $step }}</p>
                    </li>
                    @endforeach
                </ol>
            </div>
            @endif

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
                        <p class="dnp_date">{{ \App\Support\MnDate::long($point['scheduled_date']) }}</p>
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
                {{-- Үндсэн систем холбогдох хүртэл: цэгүүд ирэхэд ямар байхыг бүдгээр сануулна --}}
                <div class="dn_soon">
                    <div class="dn_ghosts dg" aria-hidden="true">
                        <span></span><span></span><span></span>
                    </div>
                    <div class="dn_soon_note">
                        <strong>Тун удахгүй</strong>
                        <p>Үндсэн систем ашиглалтад орсны дараа цус авах цэгүүд энд харагдана.</p>
                    </div>
                </div>
                @endif
            </div>

            @if($donorNews->count())
            <div class="dn_block">
                <h3 class="dn_block_title">Донорын мэдээ</h3>
                <ul class="dn_news">
                    @foreach($donorNews as $item)
                    <li>
                        <a href="{{ url('news/'.$item->slug) }}">{{ $item->title }}</a>
                        <span>{{ $item->created_at?->format('Y-m-d') }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif

        </div>
    </div>
</div>
@endsection
