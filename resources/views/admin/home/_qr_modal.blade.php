{{-- Нэмэх, засах хоёр нэг цонх: "Засах" товч data-qr-аараа талбаруудыг бөглөнө --}}
<div class="modal fade" id="qrModal" tabindex="-1" aria-labelledby="qrModalTitle" aria-hidden="true" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="core_modal">
            <div class="modal_header">
                <h2 id="qrModalTitle">QR нэмэх</h2>
            </div>
            <form id="qrForm" action="{{ route('admin.home-qr.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="_method" value="PUT" disabled>
                <input type="hidden" name="qr_id" value="">
                <div class="modal_main">
                    <div class="form_item">
                        <label class="form_label" for="qr_title">Гарчиг</label>
                        <input id="qr_title" name="title" class="form_input" maxlength="120" placeholder="Юуны тухай QR вэ" required>
                    </div>
                    <div class="form_item">
                        <label class="form_label" for="qr_description">Тайлбар</label>
                        <textarea id="qr_description" name="description" class="form_textarea" maxlength="300" placeholder="Уншуулбал юу нээгдэхийг товч бичнэ"></textarea>
                    </div>
                    <div class="form_item">
                        <label class="form_label" for="qr_image">QR зураг</label>
                        <input id="qr_image" type="file" name="image" class="form_input" accept=".png,.jpg,.jpeg,.webp">
                        <small class="form_hint" data-qr-hint>PNG, JPG эсвэл WebP, 4 MB хүртэл.</small>
                    </div>
                    <div class="form_item">
                        <label class="form_label" for="qr_url">Холбоос (заавал биш)</label>
                        <input id="qr_url" type="url" name="url" class="form_input" maxlength="500" placeholder="https://">
                        <small class="form_hint">Утсаар үзэж буй хүн дэлгэц дээрх кодоо уншуулж чадахгүй тул энэ холбоосоор орно.</small>
                    </div>
                </div>
                <div class="modal_footer">
                    <div class="dfc jce">
                        <button type="button" class="__btn" data-bs-dismiss="modal">Болих</button>
                        <button type="submit" class="__btn btn_primary ml2">Хадгалах</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('qrModal');
    const form = document.getElementById('qrForm');
    const storeUrl = form.action;

    function fill(qr) {
        form.reset();
        const editing = !!qr.id;
        form.action = editing ? storeUrl + '/' + qr.id : storeUrl;
        form.elements._method.disabled = !editing;
        form.elements.qr_id.value = qr.id || '';
        form.elements.title.value = qr.title || '';
        form.elements.description.value = qr.description || '';
        form.elements.url.value = qr.url || '';
        form.elements.image.required = !editing;
        document.getElementById('qrModalTitle').textContent = editing ? 'QR засах' : 'QR нэмэх';
        form.querySelector('[data-qr-hint]').textContent = (editing ? 'Солихгүй бол хоосон орхино. ' : '')
            + 'PNG, JPG эсвэл WebP, 4 MB хүртэл.';
    }

    modal.addEventListener('show.bs.modal', function (e) {
        if (e.relatedTarget) fill(JSON.parse(e.relatedTarget.dataset.qr || '{}'));
    });

    // Алдаатай буцаж ирвэл бичсэнийг нь алдалгүй цонхыг дахин нээнэ
    @if($errors->any() && session()->hasOldInput('qr_id'))
    fill({{ Js::from(['id' => old('qr_id'), 'title' => old('title'), 'description' => old('description'), 'url' => old('url')]) }});
    bootstrap.Modal.getOrCreateInstance(modal).show();
    @endif
});
</script>
