{{-- Нүүр хуудасны "Талархлын өдөр" булан. Админ идэвхжүүлээгүй бол харагдахгүй --}}
@if(!empty($thanksgiving))
<section class="pb6 thanks_section">
    <div class="section_container">
        <a href="{{ route('thanksgiving.show') }}" class="thanks_corner dg">
            @if($thanksgiving['image'])
            <div class="tc_img">
                <div class="img_block"><img src="{{ asset($thanksgiving['image']) }}" alt="{{ $thanksgiving['title'] }}"></div>
            </div>
            @endif
            <div class="tc_body">
                <span class="tc_badge">{{ $thanksgiving['badge'] }}</span>
                <h2>{{ $thanksgiving['title'] }}</h2>
                @if($thanksgiving['short_desc'])
                <p>{{ $thanksgiving['short_desc'] }}</p>
                @endif
                @if($thanksgiving['event_date_label'] || $thanksgiving['event_time'] || $thanksgiving['location'])
                <ul class="tc_meta">
                    @if($thanksgiving['event_date_label'])
                    <li><i class="fa fa-calendar-alt"></i>{{ $thanksgiving['event_date_label'] }}</li>
                    @endif
                    @if($thanksgiving['event_time'])
                    <li><i class="fa fa-clock"></i>{{ $thanksgiving['event_time'] }}</li>
                    @endif
                    @if($thanksgiving['location'])
                    <li><i class="fa fa-location-dot"></i>{{ $thanksgiving['location'] }}</li>
                    @endif
                </ul>
                @endif
                <span class="tc_more">{{ $thanksgiving['cta'] }}</span>
            </div>
        </a>
    </div>
</section>
@endif
