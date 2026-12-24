{{--
    Жагсаалтад харуулахгүй мэдээний нууц үг. Зөвхөн «Жагсаалтад харуулахгүй»
    тэмдэглэсэн үед харагдана. Админ эргүүлж харах тул ил бичвэрээр.
    Хүлээж авах: $password
--}}
<div class="form_item news_password" data-news-password>
    <label class="form_label" for="accessPassword">Нууц үг (заавал биш)</label>
    <input type="text" name="access_password" id="accessPassword" class="form_input" value="{{ $password }}"
        minlength="6" maxlength="100" autocomplete="off" autocapitalize="off" spellcheck="false" placeholder="Доод тал нь 6 тэмдэгт">
    <small class="form_hint">Бичвэл QR уншуулсан хүн нууц үгээ оруулж байж мэдээг харна. Хоосон бол холбоостой хүн бүр шууд харна. Солиход өмнө нь орсон хүмүүсээс дахин асууна.</small>
    @error('access_password')<small class="form_hint is_warn">{{ $message }}</small>@enderror
</div>
<script>
document.querySelectorAll('[data-news-password]').forEach(function (box) {
    const unlisted = box.closest('form').querySelector('[name="unlisted"]');
    const input = box.querySelector('input');
    function sync() {
        box.hidden = !unlisted.checked;
        // Нуугдсан талбарын уртын шалгалт маягтыг гацаахгүй
        input.disabled = !unlisted.checked;
    }
    unlisted.addEventListener('change', sync);
    sync();
});
</script>
