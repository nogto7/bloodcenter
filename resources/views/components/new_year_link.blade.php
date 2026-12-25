{{-- Шинэ жилийн мэндчилгээний холбоос. 2027-01-16-наас өөрөө алга болно. --}}
{{-- Мэндчилгээ эцсийн хувилбар болтол түр нуусан: буцааж гаргахдаа $show-г true болгоно. --}}
@php $show = false; @endphp
@if($show && now('Asia/Ulaanbaatar')->lt(\Illuminate\Support\Carbon::parse('2027-01-16', 'Asia/Ulaanbaatar')))
<a href="/shine-jil-2027/" style="display:flex;flex-wrap:wrap;align-items:center;justify-content:center;gap:6px 18px;padding:14px 20px;margin:{{ $margin ?? '16px 0' }};background:#a50d20;border-top:3px solid #f0c668;border-bottom:3px solid #f0c668;color:#fff4dc;text-decoration:none;text-align:center;line-height:1.35">
    <strong style="font-size:20px;color:#ffe9ac">Шинэ жилийн мэнд хүргэе</strong>
    <span style="font-size:16px;text-decoration:underline;color:#fff4dc">Захирлын мэндчилгээг үзэх</span>
</a>
@endif
