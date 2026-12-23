{{--
    Зургийн баруун талд үргэлжлэх дэвсгэр өнгө. Зураг дээр дарж тухайн
    цэгийн өнгийг авна. Хоосон бол нүүрэнд хөх цэнхэр дэвсгэр хэвээр.
    Хүлээж авах: $image (одоо байгаа зургийн зам, эсвэл null), $color
--}}
<div class="form_item color_pick" data-color-pick>
    <label class="form_label" for="bgColorSwatch">Зургийн баруун талын дэвсгэр өнгө</label>
    <input type="hidden" name="bg_color" value="{{ $color }}">
    <div class="cp_row">
        <input type="color" id="bgColorSwatch" class="cp_swatch" value="{{ $color ?: '#0188fd' }}">
        <span class="cp_value"></span>
        <button type="button" class="__btn cp_clear">Өнгийг арилгах</button>
    </div>
    <div class="cp_image" @if(!$image) hidden @endif>
        <canvas data-src="{{ $image ? asset($image) : '' }}" aria-label="Өнгө авах зураг"></canvas>
    </div>
    <small class="form_hint">Зураг дээр дарж өнгө авна. Баруун захаас нь авбал дэвсгэр зурагтай залгаатай харагдана.</small>
    @error('bg_color')<small class="form_hint is_warn">{{ $message }}</small>@enderror
</div>
<script>
document.querySelectorAll('[data-color-pick]').forEach(function (box) {
    const field = box.querySelector('[name="bg_color"]');
    const swatch = box.querySelector('.cp_swatch');
    const value = box.querySelector('.cp_value');
    const clear = box.querySelector('.cp_clear');
    const frame = box.querySelector('.cp_image');
    const canvas = frame.querySelector('canvas');
    const ctx = canvas.getContext('2d', { willReadFrequently: true });
    const file = box.closest('form').querySelector('[name="highlight_image"]');

    function set(color) {
        field.value = color;
        if (color) swatch.value = color;
        swatch.classList.toggle('is_empty', !color);
        value.textContent = color || 'Сонгоогүй (хөх цэнхэр)';
        clear.hidden = !color;
    }

    function draw(src) {
        const img = new Image();
        img.onload = function () {
            const scale = Math.min(1, 1200 / img.naturalWidth);
            canvas.width = Math.round(img.naturalWidth * scale);
            canvas.height = Math.round(img.naturalHeight * scale);
            ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
            frame.hidden = false;
        };
        img.src = src;
    }

    // Ганц цэг шуугиантай байж болох тул 5×5 цэгийн дунджийг авна
    function pick(e) {
        const r = canvas.getBoundingClientRect();
        const x = Math.floor((e.clientX - r.left) / r.width * canvas.width);
        const y = Math.floor((e.clientY - r.top) / r.height * canvas.height);
        const left = Math.max(0, Math.min(canvas.width - 5, x - 2));
        const top = Math.max(0, Math.min(canvas.height - 5, y - 2));
        const data = ctx.getImageData(left, top, 5, 5).data;
        const sum = [0, 0, 0];
        for (let i = 0; i < data.length; i += 4) {
            for (let c = 0; c < 3; c++) sum[c] += data[i + c];
        }
        set('#' + sum.map(v => Math.round(v / 25).toString(16).padStart(2, '0')).join(''));
    }

    canvas.addEventListener('click', pick);
    swatch.addEventListener('input', () => set(swatch.value));
    clear.addEventListener('click', () => set(''));
    // Шинэ зурагт хуучин зургийн өнгө тохирохгүй
    file.addEventListener('change', function () {
        if (!file.files[0]) return;
        set('');
        draw(URL.createObjectURL(file.files[0]));
    });

    set(field.value);
    if (canvas.dataset.src) draw(new URL(canvas.dataset.src, location.href).pathname);
});
</script>
