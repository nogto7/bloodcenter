@extends('admin.layout')
@section('content')
<div class="admin_root folder_header">
    <div class="dcsb">
        <div class="n_breadcrumb dfc">
            <ul>
                <li><a href="{{ route('admin.menus.index') }}"><span class="bread_home"></span>Эхлэл</a></li>
                <li><p>Шил ажиллагаа жагсаалт</p></li>
            </ul>
        </div>
        <div class="fline_header dfc">
            <div class="file_options dfc">
                <button class="f_f_button f_edit" id="btnRename" disabled><span></span>Солих</button>
                <button class="f_f_button f_delete" id="btnDelete" disabled><span></span>Устгах</button>
            </div>
            <div class="folder_file dfc">
                <button class="f_f_button f_folder" data-bs-toggle="modal" data-bs-target="#addGroup"><span></span>Бүлэг нэмэх</button>
                <button class="f_f_button f_file ml1" data-bs-toggle="modal" data-bs-target="#addItem"><span></span>Шил ажиллааны файл</button>
            </div>
        </div>
    </div>
</div>
<div class="admin_file_wrap">
    <div class="file_content">
        <h2>Шил ажиллагаа жагсаалт</h2>
        <div class="table_wrap">
            <table class="table_content">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Гарчиг</th>
                        <th style="width: 130px">Дараалал</th>
                        <th>Үйлдэл</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($groups as $key => $item)
                        <tr class="group_row">
                            <td style="width: 40px">{{ $key + 1 }}</td>
                            <td class="group_title">{{ $item->title }}</td>
                            <td style="width: 130px">
                                {{-- Бүлэг цэс бүрийнхээ дотор дугаарлагддаг
                                     тул энэ жагсаалтын ирмэг нь хүрээнийх биш --}}
                                @include('admin.partials.order_move', [
                                    'type' => 'group',
                                    'id' => $item->id,
                                    'first' => false,
                                    'last' => false,
                                ])
                            </td>
                            <td style="width: 192px">
                                <div class="dfc">
                                    <button type="button" class="f_f_button f_edit edit-group-btn" data-id="{{ $item->id }}"><span></span></button>
                                    <form action="{{ route('admin.groups.destroy', $item) }}" method="POST" style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="f_f_button f_delete ml1" onclick="return confirm('Та устгахдаа итгэлтэй байна уу?')"><span></span>Устгах</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @if($item->items->isNotEmpty())
                        <tr>
                            <td colspan="4" class="group_items_cell">
                                <ul class="shilen_file">
                                    @foreach($item->items as $i)
                                    <li>
                                        <p>{{ $i->title }}</p>
                                        @if(in_array($i->type, ['file', 'image']) && $i->file)
                                            <a href="{{ asset('storage/'.$i->file->path) }}" target="_blank">{{ $i->file->title }}</a>
                                        @endif
                                        @if($i->type == 'link' && $i->link)
                                            {{-- Гадаад холбоосын урд "/" тавибал эвдэрдэг байв --}}
                                            <a href="{{ \Illuminate\Support\Str::startsWith($i->link, ['http://', 'https://', '/']) ? $i->link : '/'.$i->link }}" target="_blank" rel="noopener">{{ $i->link }}</a>
                                        @endif
                                        <p>{{ $types[$i->type] ?? $i->type }}</p>
                                        <div class="dfc">
                                            <button type="button" class="f_f_button f_edit edit-items-btn" data-id="{{ $i->id }}"><span></span>
                                            </button>
                                            <form action="{{ route('admin.group-items.destroy', $i) }}" method="POST" style="display:inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="f_f_button f_delete ml1" onclick="return confirm('Та устгахдаа итгэлтэй байна уу?')">
                                                    <span></span>
                                                </button>
                                            </form>
                                        </div>
                                    </li>
                                    @endforeach
                                </ul>
                            </td>
                        </tr>
                        @else
                        <tr>
                            <td colspan="4" class="group_items_cell"><span>Энэ бүлэгт мэдээлэл оруулаагүй байна</span></td>
                        </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="addGroup" tabindex="-1" aria-labelledby="transfusionModal" aria-hidden="true" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="core_modal">
            <div class="modal_header">
                <h2>Бүлэг нэмэх</h2>
            </div>
            <form id="groupEditForm">
                @csrf
                <div class="modal_main">
                    <div class="">
                        <div class="form_item">
                            <label class="form_label">Гарчиг</label>
                            <input name="title" class="form_input" placeholder="8.4 Төсөв, санхүү..." required>
                            <small class="form_hint">Хуулийн заалтын дугаарыг гарчгийн эхэнд бичнэ — жишээ нь "8.4 Төсөв, санхүү...". Сайт дээр дугаар нь тусдаа багана болж харагдана.</small>
                        </div>
                        <div class="form_item">
                            <label class="form_label">Хамаарах цэс</label>
                            <select name="menu_id" class="form_select">
                                <option value="">— Menu-д холбох —</option>
                                @foreach($menus as $menu)
                                    <option value="{{ $menu->id }}">{{ $menu->title }}</option>
                                    @foreach($menu->children as $child)
                                        <option value="{{ $child->id }}">— {{ $child->title }}</option>
                                    @endforeach
                                @endforeach
                            </select>
                        </div>
                        <div class="form_item">
                            <label class="form_label">Дараалал /order/</label>
                            <input type="number" class="form_input" name="sort" value="{{ old('sort') }}" placeholder="Хоосон бол төгсгөлд">
                        </div>
                    </div>
                </div>
                <div class="modal_footer">
                    <div class="dfc jce">
                        <button type="button" class="__btn" data-bs-dismiss="modal"
                        aria-label="Close">Болих</button>
                        <button type="submit" class="__btn btn_primary ml2">Хадгалах</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editGroup" tabindex="-1" aria-labelledby="transfusionModal" aria-hidden="true" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="core_modal">
            <div class="modal_header">
                <h2>Бүлэг нэмэх</h2>
            </div>
            <form id="groupForm">
                @csrf
                <div class="modal_main">
                    <div class="">
                        <div class="form_item">
                            <label class="form_label">Гарчиг</label>
                            <input name="title" id="edit_title" class="form_input" placeholder="8.4 Төсөв, санхүү..." required>
                            <small class="form_hint">Хуулийн заалтын дугаарыг гарчгийн эхэнд бичнэ — жишээ нь "8.4 Төсөв, санхүү...". Сайт дээр дугаар нь тусдаа багана болж харагдана.</small>
                        </div>
                        <div class="form_item">
                            <label class="form_label">Хамаарах цэс</label>
                            <select name="menu_id" id="edit_menu_id" class="form_select">
                                <option value="">— Menu-д холбох —</option>
                                @foreach($menus as $menu)
                                    <option value="{{ $menu->id }}">{{ $menu->title }}</option>
                                    @foreach($menu->children as $child)
                                        <option value="{{ $child->id }}">— {{ $child->title }}</option>
                                    @endforeach
                                @endforeach
                            </select>
                        </div>
                        <div class="form_item">
                            <label class="form_label">Дараалал /order/</label>
                            <input type="number" class="form_input" name="sort" value="{{ old('sort') }}" placeholder="Хоосон бол төгсгөлд">
                        </div>
                    </div>
                </div>
                <div class="modal_footer">
                    <div class="dfc jce">
                        <button type="button" class="__btn" data-bs-dismiss="modal"
                        aria-label="Close">Болих</button>
                        <button type="submit" class="__btn btn_primary ml2">Хадгалах</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="addItem" tabindex="-1" aria-labelledby="transfusionModal" aria-hidden="true" role="dialog">
    <div class="modal-dialog other_modal" role="document">
        <div class="core_modal">
            <div class="modal_header">
                <h2>Шил ажиллаанд харуулах мэдээлэл</h2>
            </div>
            <form id="itemForm">
                @csrf
                <div class="modal_main">
                    <div class="dg g2 gap1_6">
                        <div class="form_item">
                            <label class="form_label">Бүлэг</label>
                            <select name="group_id" class="form_select">
                                @foreach($groupName as $gn)
                                    <option value="{{ $gn->id }}">
                                        {{ $gn->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form_item">
                            <label class="form_label">Төрөл</label>
                            <select name="type" class="form_select" id="type">
                                @foreach($types as $key => $label)
                                    <option value="{{ $key }}"
                                        {{ old('type', $menu->type ?? '') == $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form_item">
                        <label class="form_label">Гарчиг</label>
                        <input type="text" name="title" class="form_input" placeholder="8.4.10 Тендерт шалгарсан..." required>
                        <small class="form_hint">Заалтын дугаарыг эхэнд бичнэ — жишээ нь "8.4.10 Тендерт шалгарсан...". Дугаартай мөрүүд сайт дээр дугаараараа өөрөө эрэмбэлэгдэнэ.</small>
                    </div>
                    <div class="form_item" id="text-box-add">
                        <label class="form_label">Мэдээний агуулга</label>
                        <textarea name="content" id="content_add"></textarea>
                    </div>
                    <div class="form_item" id="link-box-add" style="display: none;">
                        <label class="form_label">Мэдээний холбоос</label>
                        <input type="text" name="link" class="form_input" placeholder="Мэдээний холбоос оруулна уу">
                    </div>
                    <div class="form_item" id="file-box-add" style="display: none;">
                        <label class="form_label">Сонгосон файл</label>
                        <input type="hidden" name="file_id" id="file_id_add" value="{{ old('file_id', $item->file_id ?? '') }}">
                        <span class="file_item mb1" id="selected_file_add">Сонгоогүй</span>
                        <input type="text" id="fileSearch_add" placeholder="Файл хайх..." class="form_input">
                        <div class="file-picker" id="filePicker_add"></div>
                    </div>
                </div>
                <div class="modal_footer">
                    <div class="dfc jce">
                        <button type="button" class="__btn" data-bs-dismiss="modal"
                        aria-label="Close">Болих</button>
                        <button type="submit" id="saveItemBtn" class="__btn btn_primary ml2" 
                        aria-label="Close">Хадгалах</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editItem" tabindex="-1" aria-labelledby="transfusionModal" aria-hidden="true" role="dialog">
    <div class="modal-dialog other_modal" role="document">
        <div class="core_modal">
            <div class="modal_header">
                <h2>Шил ажиллаанд харуулах мэдээлэл</h2>
            </div>
            <form id="itemEditForm">
                @csrf
                <div class="modal_main">
                    <div class="dg g2 gap1_6">
                        <div class="form_item">
                            <label class="form_label">Бүлэг</label>
                            <select name="group_id" id="edit_group_id" class="form_select">
                                @foreach($groupName as $gn)
                                    <option value="{{ $gn->id }}">
                                        {{ $gn->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form_item">
                            <label class="form_label">Төрөл</label>
                            <select name="type" class="form_select" id="edit_type">
                                @foreach($types as $key => $label)
                                    <option value="{{ $key }}"
                                        {{ old('type', $label->type ?? '') == $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form_item">
                        <label class="form_label">Гарчиг</label>
                        <input type="text" name="title" id="edit_item_title" class="form_input" placeholder="8.4.10 Тендерт шалгарсан...">
                        <small class="form_hint">Заалтын дугаарыг эхэнд бичнэ — жишээ нь "8.4.10 Тендерт шалгарсан...". Дугаартай мөрүүд сайт дээр дугаараараа өөрөө эрэмбэлэгдэнэ.</small>
                    </div>
                    <div class="form_item" id="text-box-edit">
                        <label class="form_label">Мэдээний агуулга</label>
                        <textarea name="content" id="content_edit"></textarea>
                    </div>
                    <div class="form_item" id="link-box-edit" style="display: none;">
                        <label class="form_label">Мэдээний холбоос</label>
                        <input type="text" name="link" id="edit_link" class="form_input" placeholder="Мэдээний холбоос оруулна уу">
                    </div>
                    <div class="form_item" id="file-box-edit" style="display: none;">
                        <label class="form_label">Сонгосон файл</label>
                        <input type="hidden" name="file_id" id="file_id_edit" value="{{ old('file_id', $item->file_id ?? '') }}">
                        <span class="file_item mb1" id="selected_file_edit">Сонгоогүй</span>
                        <input type="text" id="fileSearch_edit" placeholder="Файл хайх..." class="form_input">
                        <div class="file-picker" id="filePicker_edit"></div>
                    </div>
                </div>
                <div class="modal_footer">
                    <div class="dfc jce">
                        <button type="button" class="__btn" data-bs-dismiss="modal"
                        aria-label="Close">Болих</button>
                        <button type="submit" onclick="closeModal('departmentModal')" class="__btn btn_primary ml2" 
                        aria-label="Close">Хадгалах</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>


<script>
    /* ──────────────────────────────────────────────────────────
       Файл сонгогч: жагсаалтыг нэг удаа татаад санах ойноос шүүнэ.
       Өмнө нь товчлуур дарах бүрт бүх файлыг дахин татдаг байв.
       ────────────────────────────────────────────────────────── */
    // onclick атрибутаас хандах тул window дээр тодорхой тавина
    const FilePicker = window.FilePicker = (function () {
        const PAGE_SIZE = 24;
        let all = null, pending = null;
        const state = { add: { q: '', page: 1 }, edit: { q: '', page: 1 } };

        function esc(v) {
            return String(v ?? '').replace(/[&<>"']/g, c => (
                { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]
            ));
        }

        /** Нэг л удаа татна. Зэрэг дуудагдвал нэг хүсэлтийг хуваалцана. */
        function load() {
            if (all) return Promise.resolve(all);
            if (pending) return pending;

            pending = fetch('/admin/files', {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                })
                .then(res => res.json())
                .then(files => {
                    all = Array.isArray(files) ? files : [];
                    pending = null;
                    return all;
                })
                .catch(err => { pending = null; throw err; });

            return pending;
        }

        function matches(file, q) {
            if (!q) return true;
            return String(file.title || '').toLowerCase().includes(q)
                || String(file.number || '').toLowerCase().includes(q);
        }

        function pageNumbers(current, total) {
            if (total <= 7) return Array.from({ length: total }, (_, i) => i + 1);
            const set = new Set([1, total, current]);
            for (let d = 1; d <= 2; d++) {
                if (current - d > 1) set.add(current - d);
                if (current + d < total) set.add(current + d);
            }
            const list = [...set].sort((a, b) => a - b);
            const out = [];
            list.forEach((n, i) => {
                if (i > 0 && n - list[i - 1] > 1) out.push('…');
                out.push(n);
            });
            return out;
        }

        /** Хуудаслагчийг сеткийн дараа нэг удаа үүсгэж, дараа нь дахин ашиглана */
        function pagerBox(type) {
            let box = document.getElementById(`filePager_${type}`);
            if (!box) {
                const grid = document.getElementById(`filePicker_${type}`);
                box = document.createElement('div');
                box.id = `filePager_${type}`;
                box.className = 'file_pager';
                grid.parentNode.insertBefore(box, grid.nextSibling);
            }
            return box;
        }

        function render(type) {
            const grid = document.getElementById(`filePicker_${type}`);
            if (!grid) return;

            const st = state[type];
            const hits = (all || []).filter(f => matches(f, st.q));
            const pages = Math.max(1, Math.ceil(hits.length / PAGE_SIZE));
            st.page = Math.min(Math.max(1, st.page), pages);

            const chosen = document.getElementById(`file_id_${type}`);
            const chosenId = chosen ? String(chosen.value || '') : '';

            grid.innerHTML = '';

            if (!hits.length) {
                grid.innerHTML = `<p class="not_file">${st.q ? '"' + esc(st.q) + '" гэсэн утгаар файл олдсонгүй' : 'Файл алга'}</p>`;
                pagerBox(type).innerHTML = '';
                return;
            }

            // Дугаар хуудас бүрт 1-ээс эхлэхгүй, жагсаалтын дундуур үргэлжилнэ
            const offset = (st.page - 1) * PAGE_SIZE;

            hits.slice(offset, st.page * PAGE_SIZE).forEach((f, i) => {
                const div = document.createElement('div');
                div.className = 'file_item' + (String(f.id) === chosenId ? ' active' : '');

                const no = `<span class="fi_no">${offset + i + 1}</span>`;

                // mime_type хоосон байж болно — өмнө нь энд бүх сонгогч унадаг байв
                const isImage = String(f.mime_type || '').startsWith('image');
                div.innerHTML = isImage
                    ? `<img src="/storage/${esc(f.path)}" style="max-width:100px;" alt=""><p>${no}${esc(f.title)}</p>`
                    : `<p>${no}📄 ${esc(f.title)}</p>`;

                div.onclick = () => selectFile(f, div, type);
                grid.appendChild(div);
            });

            const box = pagerBox(type);
            if (pages <= 1) { box.innerHTML = ''; return; }

            const from = (st.page - 1) * PAGE_SIZE + 1;
            const to = Math.min(st.page * PAGE_SIZE, hits.length);
            const nums = pageNumbers(st.page, pages).map(n =>
                n === '…'
                    ? '<span class="fp_gap">…</span>'
                    : `<button type="button" onclick="FilePicker.goto('${type}', ${n})"${n === st.page ? ' aria-current="page"' : ''}>${n}</button>`
            ).join('');

            box.innerHTML = `<span>${hits.length} файлаас ${from}–${to}</span>
                <span class="fp_pages">
                    <button type="button" onclick="FilePicker.goto('${type}', ${st.page - 1})"${st.page === 1 ? ' disabled' : ''}>‹</button>
                    ${nums}
                    <button type="button" onclick="FilePicker.goto('${type}', ${st.page + 1})"${st.page === pages ? ' disabled' : ''}>›</button>
                </span>`;
        }

        return {
            open(type) {
                const grid = document.getElementById(`filePicker_${type}`);
                if (grid && !all) grid.innerHTML = '<p class="not_file">Ачаалж байна...</p>';

                load()
                    .then(() => render(type))
                    .catch(err => {
                        console.error('File list error:', err);
                        if (grid) grid.innerHTML = '<p class="not_file">Файлын жагсаалт ачаалж чадсангүй</p>';
                    });
            },
            search(type, q) {
                state[type].q = String(q || '').trim().toLowerCase();
                state[type].page = 1;
                if (all) render(type); else this.open(type);
            },
            goto(type, n) {
                state[type].page = n;
                render(type);
                const grid = document.getElementById(`filePicker_${type}`);
                if (grid) grid.scrollTop = 0;
            },
        };
    })();

    document.getElementById('fileSearch_add')
        ?.addEventListener('input', e => FilePicker.search('add', e.target.value));

    document.getElementById('fileSearch_edit')
        ?.addEventListener('input', e => FilePicker.search('edit', e.target.value));

    $('#addItem').on('shown.bs.modal', function () {
        FilePicker.open('add');

        const type = document.getElementById('type').value;
        toggleFields(type, 'add');
    });

    $('#editItem').on('shown.bs.modal', function () {
        FilePicker.open('edit');

        const type = document.getElementById('edit_type').value;
        toggleFields(type, 'edit');
    });

    function selectFile(file, el, type = 'add') {
        const fileInput = document.getElementById(`file_id_${type}`);
        const selected = document.getElementById(`selected_file_${type}`);

        document.querySelectorAll(`#filePicker_${type} .file_item`).forEach(item => {
            item.classList.remove('active');
        });

        el.classList.add('active');

        fileInput.value = file.id;

        selected.classList.add('selected');

        const esc = v => String(v ?? '').replace(/[&<>"']/g, c => (
            { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]
        ));

        if (String(file.mime_type || '').startsWith('image')) {
            selected.innerHTML = `
                <div class="selected-box">
                    <img src="/storage/${esc(file.path)}" style="max-width:100px;" alt="">
                    <span>${esc(file.title)}</span>
                </div>`;
        } else {
            selected.innerHTML = `<p>📄 ${esc(file.title)}</p><span></span>`;
        }
    }

    document.getElementById('type').addEventListener('change', function () {
        toggleFields(this.value, 'add');
    });

    document.querySelectorAll('.edit-group-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.dataset.id;

            fetch(`/admin/groups/${id}/json`)
                .then(res => {
                    if (!res.ok) throw new Error('Network response was not ok');
                    return res.json();
                })
                .then(data => {
                    const form = document.getElementById('groupForm');

                    form.dataset.id = id;
                    form.querySelector('#edit_title').value = data.title ?? '';
                    form.querySelector('#edit_menu_id').value = data.menu_id ?? '';
                    form.querySelector('[name="sort"]').value = data.sort ?? 0;

                    new bootstrap.Modal(document.getElementById('editGroup')).show();
                });
        });
    });

    document.getElementById('groupEditForm').addEventListener('submit', function(e){
        e.preventDefault();

        let formData = new FormData(this);

        fetch('/admin/groups', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: formData
        })
        .then(res => res.json())
        .then(() => location.reload());
    });

    document.getElementById('itemForm').addEventListener('submit', function(e){
        e.preventDefault();
        tinymce.triggerSave();

        let formData = new FormData(this);

        fetch('/admin/group-items', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(handleAjaxResponse)
        .then(() => location.reload())
        .catch(err => {
            console.error('Group item save error:', err);
            alert(err.message || 'Алдаа гарлаа');
        });
    });

    document.querySelectorAll('.edit-items-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.dataset.id;

            fetch(`/admin/group-items/${id}/json`)
                .then(res => res.json())
                .then(data => {

                    const form = document.getElementById('itemEditForm');

                    form.dataset.id = id;

                    const editType = document.getElementById('edit_type');

                    form.querySelector('#edit_group_id').value = data.group_id;
                    form.querySelector('#edit_type').value = data.type;
                    form.querySelector('[name="title"]').value = data.title ?? '';
                    form.querySelector('#edit_link').value = data.link ?? '';

                    toggleFields(data.type, 'edit');

                    tinymce.get('content_edit').setContent(data.content ?? '');

                    // 🔥 FILE SET
                    if (data.file_id && data.file) {
                        const selected = document.getElementById('selected_file_edit');
                        document.getElementById('file_id_edit').value = data.file_id;

                        if (data.file.mime_type.startsWith('image')) {
                            selected.innerHTML = `
                                <div class="selected-box">
                                    <img src="/storage/${data.file.path}" style="max-width:100px;">
                                    <span>${data.file.title}</span>
                                </div>`;
                        } else {
                            selected.innerHTML = `<p>📄 ${data.file.title}</p><span></span>`;
                        }

                        selected.classList.add('selected');
                    }

                    // toggleFields(data.type, document.getElementById('editItem'));

                    new bootstrap.Modal(document.getElementById('editItem')).show();
                });
        });
    });

    function toggleFields(type, mode = 'add') {
        document.getElementById(`text-box-${mode}`).style.display =
            (type === 'text') ? 'block' : 'none';

        document.getElementById(`link-box-${mode}`).style.display =
            (type === 'link') ? 'block' : 'none';

        document.getElementById(`file-box-${mode}`).style.display =
            (type === 'image' || type === 'file') ? 'block' : 'none';
    }

    document.getElementById('itemEditForm').addEventListener('submit', function(e){
        e.preventDefault();

        tinymce.triggerSave();

        let id = this.dataset.id;
        let formData = new FormData(this);

        let url = '/admin/group-items';

        if(id){
            url = `/admin/group-items/${id}`;
            formData.append('_method', 'PUT');
        }

        fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(handleAjaxResponse)
        .then(() => location.reload())
        .catch(err => {
            console.error('Group item update error:', err);
            alert(err.message || 'Алдаа гарлаа');
        });
    });

</script>
@include('admin.partials.tinymce', ['selector' => '#content_add, #content_edit'])
@endsection