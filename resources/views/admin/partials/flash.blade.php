{{-- Админы бүх хуудсанд нэгдсэн мэдэгдэл (хадгалсан/устгасан үр дүн) --}}
@if(session('success') || session('error'))
<div class="admin_flash">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
</div>
@endif

<script>
// Мэдэгдлийг 6 секундын дараа аяндаа нуух
setTimeout(function () {
    document.querySelectorAll('.admin_flash').forEach(function (el) {
        el.style.transition = 'opacity .4s';
        el.style.opacity = '0';
        setTimeout(function () { el.remove(); }, 400);
    });
}, 6000);
</script>
