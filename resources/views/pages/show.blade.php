@extends('layout')
@section('seo_title', $department->name ?? ($menu->title ?? ''))
@section('seo_description', $department->description ?? '')
@if(!empty($department->cover_image))
@section('seo_image', $department->cover_image)
@endif
@section('content')
<div class="page_wrapper">
    <div class="section_container">
        <div class="section_line">
            <div class="page_wrap department">
                @if(!empty($department) && !empty($department->cover_image))
                <div class="img_block"><img src="{{ asset($department->cover_image) }}" alt="{{ $department->name }}"></div>
                <div class="show_page_wrap">
                    <div class="accordion" id="accordionExample">
                    @foreach($menu->groups as $group)
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading{{ $group->id }}">
                                <button class="accordion-button collapsed" type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#collapse{{ $group->id }}">
                                    {{ $group->title }}
                                </button>
                            </h2>
                            <div id="collapse{{ $group->id }}"
                                    class="accordion-collapse collapse"
                                    data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    @foreach($group->items as $item)
                    
                                        {{-- TEXT --}}
                                        @if($item->type == 'text')
                                            <p>{!! $item->content !!}</p>
                                        @endif
                    
                                        {{-- IMAGE --}}
                                        @if($item->type == 'image')
                                            <img src="{{ asset('storage/'.$item->file_path) }}"
                                                    alt="{{ $item->title ?? $department->name }}"
                                                    style="max-width:100%;">
                                        @endif
                    
                                        {{-- FILE --}}
                                        @if($item->type == 'file')
                                            <a href="{{ asset('storage/'.$item->file_path) }}"
                                                target="_blank">
                                                📄 {{ $item->title }}
                                            </a>
                                        @endif
                    
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                    
                    </div>
                    <div class="show_content">
                        <h1>{{ $department->name }}</h1>
                        <div class="show_text">{!! $department->description !!}</div>
                        <div class="employees">
                            @if($department && $department->employees->count())
                                @php
                                    $isChief = fn ($e) => mb_stripos((string) $e->position, 'дарга') !== false;
                                    $chiefs = $department->employees->filter($isChief);
                                    $others = $department->employees->reject($isChief);
                                @endphp

                                <h2 class="emp_heading">Албаны бүрэлдэхүүн</h2>

                                @foreach($chiefs as $emp)
                                    <div class="emp_lead">
                                        <div class="emp_info">
                                            <h4>{{ $emp->fullname }}</h4>
                                            <p>{{ $emp->position }}</p>
                                            @if($emp->phone || $emp->email)
                                            <p class="emp_contact">
                                                @if($emp->phone)<a href="tel:{{ $emp->phone }}">{{ $emp->phone }}</a>@endif
                                                @if($emp->email)<a href="mailto:{{ $emp->email }}">{{ $emp->email }}</a>@endif
                                            </p>
                                            @endif
                                        </div>
                                        {{-- Албаны өнгийг бүтэн зураасаар биш, жижиг тэмдгээр --}}
                                        <span class="emp_mark" style="background-color: {{ $department->color }}"></span>
                                    </div>
                                @endforeach

                                @if($others->isNotEmpty())
                                    <div class="employee_list">
                                        @foreach($others as $emp)
                                            <div class="employee_item">
                                                <div class="emp_info">
                                                    <h4>{{ $emp->fullname }}</h4>
                                                    <p>{{ $emp->position }}</p>
                                                </div>
                                                <span class="emp_mark" style="background-color: {{ $department->color }}"></span>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            @else
                                <div class="empty_text">Ажилтан бүртгэгдээгүй байна</div>
                            @endif
                        </div>
                    </div>
                </div>
                @else
                <div class="empty_text">Алба оруулаагүй байна</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection