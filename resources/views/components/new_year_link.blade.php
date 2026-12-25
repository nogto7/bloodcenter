{{-- Шинэ жилийн мэндчилгээний холбоос. 2027-01-01-нээс өөрөө алга болно. --}}
@if(now('Asia/Ulaanbaatar')->lt(\Illuminate\Support\Carbon::parse('2027-01-01', 'Asia/Ulaanbaatar')))
<style>
/* Мэндчилгээний цастай хот, цөцгий, хөх, алтан өнгө: зураг хоёр захаасаа голын цайвар руу уусна */
.greet_link{display:flex;align-items:center;justify-content:center;gap:10px 16px;min-height:58px;padding:8px 20px;border-top:1px solid #d9b46a;border-bottom:1px solid #d9b46a;text-decoration:none;
    background:linear-gradient(90deg,rgba(251,244,228,.1),rgba(251,244,228,.45) 14%,#fbf4e4 34%,#fbf4e4 66%,rgba(251,244,228,.45) 86%,rgba(251,244,228,.1)),
    url(/shine-jil-2027/banner.jpg) left center/max(36%,300px) auto no-repeat,
    url(/shine-jil-2027/banner.jpg) right center/max(36%,300px) auto no-repeat,#fbf4e4}
.greet_link strong{font-size:18px;line-height:1.2;color:#14224a}
.greet_link span{padding:5px 16px;border:1px solid #b98a3c;border-radius:16px;background:#14224a;color:#fff6df;font-size:14px;font-weight:600;line-height:1.3;transition:background .2s}
.greet_link:hover span{background:#20336a}
.greet_link:focus-visible{outline:3px solid #14224a;outline-offset:-5px}
@media(max-width:600px){.greet_link{min-height:54px;gap:12px;background:linear-gradient(90deg,rgba(251,244,228,.2),#fbf4e4 27%,#fbf4e4 73%,rgba(251,244,228,.2)),url(/shine-jil-2027/banner.jpg) left center/280px auto no-repeat,url(/shine-jil-2027/banner.jpg) right center/280px auto no-repeat,#fbf4e4}}
</style>
<a class="greet_link" href="/shine-jil-2027/">
    <strong>Мэндчилгээ</strong>
    <span>Үзэх</span>
</a>
@endif
