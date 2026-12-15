{{-- Өсөлт, бууралтын заалт. Өнгө дангаараа утга дамжуулахгүй:
     сум нь өөрөө чиглэлийг хэлж байгаа тул өнгө ялгахгүй хүн ч уншина. --}}
@if(!empty($t) && $t['dir'] !== 'flat')
<span class="fv_trend is_{{ $t['dir'] }}"
      title="{{ $against }}{{ $t['percent'] !== null ? ' '.($t['dir'] === 'up' ? '+' : '−').$t['percent'].'%' : '' }}">
    <i class="fa fa-caret-{{ $t['dir'] }}" aria-hidden="true"></i>
    @if($t['percent'] !== null)<span class="fv_pct">{{ $t['percent'] }}%</span>@endif
    <span class="sr_only">{{ $t['dir'] === 'up' ? 'өссөн' : 'буурсан' }}</span>
</span>
@endif
