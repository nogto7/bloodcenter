@extends('layout')
@section('seo_title', $menu->title ?? 'Шил ажиллагаа')
@section('seo_description', 'Цус сэлбэлт судлалын үндэсний төвийн үйл ажиллагаа, төсөв, хүний нөөц, худалдан авалтын талаарх хуулиар нээлттэй байх мэдээлэл.')
@section('content')
@php
    $pageTitle = $menu->title ?? 'Шил ажиллагаа';
    $sections = [];
    $total = 0;

    foreach ($menuItems as $group) {
        [$clause, $label] = \App\Support\Transparency::splitClause((string) $group->title);
        $rows = \App\Support\Transparency::rows($items->where('group_id', $group->id));
        $total += count($rows);

        // Бүлэгт дугаартай мөр байвал бүх мөрөнд дугаарын багана гаргана.
        // Эс бөгөөс гарчгууд өөр өөр цэгээс эхэлж, багана эвдэрнэ.
        $sections[] = [
            'clause' => $clause,
            'label' => $label,
            'rows' => $rows,
            'numbered' => collect($rows)->contains(fn ($r) => $r['clause'] !== ''),
        ];
    }
@endphp
<div class="page_wrapper">
    <div class="section_container">
        <div class="section_line">
            <div class="page_wrap">
                <div class="dg">
                    <h1 class="title">{{ $pageTitle }}</h1>

                    <div class="dg page_grid gap3">
                        <div class="page_content">

                            @if($total > 0)
                            <div class="tr_bar">
                                <p class="tr_count">
                                    <strong>{{ $total }}</strong> мэдээлэл,
                                    <strong>{{ count($sections) }}</strong> бүлэгт
                                </p>
                                <div class="tr_search">
                                    <label class="sr_only" for="tr_filter">Мэдээлэл хайх</label>
                                    <input type="search" id="tr_filter" class="form_input"
                                           placeholder="Хайх — жишээ нь: тендер, цалин, тайлан"
                                           autocomplete="off">
                                </div>
                            </div>
                            <p class="tr_empty" hidden>Хайлтад тохирох мэдээлэл олдсонгүй.</p>
                            @endif

                            <div class="shilen_wrap tr_wrap">
                            @foreach($sections as $i => $section)
                                <div class="shilen_item tr_section @if($i === 0) show @endif">
                                    <div class="shilen_head">
                                        <h2>
                                            @if($section['clause'])<span class="tr_sec_no">{{ $section['clause'] }}</span>@endif
                                            <span class="tr_sec_label">{{ $section['label'] }}</span>
                                        </h2>
                                        <span class="tr_sec_count">{{ count($section['rows']) }}</span>
                                    </div>
                                    <div class="shilen_content" @if($i === 0) style="display:block" @endif>
                                        @forelse($section['rows'] as $row)
                                            @if($row['kind'] === 'text')
                                            <div class="tr_row tr_note">
                                                <i class="{{ $row['icon'] }}" aria-hidden="true"></i>
                                                @if($section['numbered'])<span class="tr_no">{{ $row['clause'] }}</span>@endif
                                                <span class="tr_label">
                                                    {{ $row['title'] }}
                                                    @if($row['note'])<small>{{ $row['note'] }}</small>@endif
                                                </span>
                                            </div>
                                            @else
                                            <a class="tr_row" href="{{ $row['url'] }}"
                                               @if($row['external']) target="_blank" rel="noopener" @endif>
                                                <i class="{{ $row['icon'] }}" aria-hidden="true"></i>
                                                @if($section['numbered'])<span class="tr_no">{{ $row['clause'] }}</span>@endif
                                                <span class="tr_label">
                                                    {{ $row['title'] }}
                                                    @if($row['note'])<small>{{ $row['note'] }}</small>@endif
                                                </span>
                                                @if($row['badge'])
                                                <span class="tr_badge">{{ $row['badge'] }}</span>
                                                @endif
                                                @if($row['external'])
                                                <span class="sr_only">(өөр сайт руу шилжинэ)</span>
                                                @endif
                                            </a>
                                            @endif
                                        @empty
                                            <p class="tr_blank">Энэ бүлэгт мэдээлэл оруулаагүй байна.</p>
                                        @endforelse
                                    </div>
                                </div>
                            @endforeach
                            </div>
                        </div>
                        <div class="page_sidebar">
                            @include('components.latestNews')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
