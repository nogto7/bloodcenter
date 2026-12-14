@extends('admin.layout')
@section('content')
<div class="admin_root folder_header">
    <div class="dcsb">
        <div class="n_breadcrumb dfc">
            <ul>
                <li><a href="{{ route('admin.menus.index') }}"><span class="bread_home"></span>Эхлэл</a></li>
                <li><p>Албадын жагсаалт</p></li>
            </ul>
        </div>
        <div class="fline_header dfc">
            <div class="file_options dfc">
                <button class="f_f_button f_delete" id="btnDelete" disabled><span></span>Устгах</button>
            </div>
            <div class="folder_file dfc">
                <button class="f_f_button f_file" data-bs-toggle="modal" data-bs-target="#addDepartment"><span></span>Алба нэмэх</button>
                <button class="f_f_button f_file ml1" data-bs-toggle="modal" data-bs-target="#addEmployee"><span></span>Ажилчид нэмэх</button>
            </div>
        </div>
    </div>
</div>
<div class="admin_file_wrap">
    <div class="file_content">
        <h2>Алба</h2>

        @if($departmentList->isEmpty())
            <p class="dept_empty">Алба олдсонгүй. Дээрх "Алба нэмэх" товчоор эхлүүлнэ үү.</p>
        @else
        {{-- Алба бүрийг доош нь нийлүүлэхийн оронд табаар сольж харуулна:
             ажилчдын жагсаалт нь урт тул бүгдийг нэг дор гаргахад хуудас
             хэт уртасдаг байв. --}}
        <div class="dept_tabs" role="tablist" aria-label="Албад">
            @foreach ($departmentList as $key => $item)
            <button type="button"
                    class="dept_tab{{ $key === 0 ? ' is_on' : '' }}"
                    role="tab"
                    id="dept_tab_{{ $item->id }}"
                    aria-controls="dept_panel_{{ $item->id }}"
                    aria-selected="{{ $key === 0 ? 'true' : 'false' }}"
                    tabindex="{{ $key === 0 ? '0' : '-1' }}"
                    data-dept="{{ $item->id }}">
                @if($item->color)
                    <span class="dept_dot" style="background: {{ $item->color }}"></span>
                @endif
                <span class="dept_tab_name">{{ $item->name }}</span>
                <small class="dept_tab_count">{{ $item->employees_count }}</small>
                @unless($item->is_active)
                    <span class="dept_tab_off" title="Идэвхгүй"></span>
                @endunless
            </button>
            @endforeach
        </div>

        @foreach ($departmentList as $key => $item)
        <section class="dept_panel{{ $key === 0 ? ' is_on' : '' }}"
                 id="dept_panel_{{ $item->id }}"
                 role="tabpanel"
                 aria-labelledby="dept_tab_{{ $item->id }}"
                 @if($key !== 0) hidden @endif>

            <div class="dept_head">
                <div class="img_block">
                    <img src="{{ $item->cover_image ? '/'.$item->cover_image : '/images/not_image.png' }}" alt="">
                </div>
                <div class="dept_meta">
                    <h3>
                        {{ $item->name }}
                        @unless($item->is_active)
                            <span class="status status_danger">Идэвхгүй</span>
                        @endunless
                    </h3>
                    <p class="dept_sub">
                        <span>{{ $item->employees_count }} ажилтан</span>
                        @if(optional($item->menu)->title)
                            <span>{{ $item->menu->title }}</span>
                        @endif
                        <span>{{ $item->created_at?->format('Y-m-d') }}</span>
                    </p>
                </div>
                <div class="dept_actions dfc">
                    {{-- Жагсаалтын хоёр үзүүрт сум идэвхгүй болно. Хуудаслалтыг
                         тооцно: 2-р хуудасны эхний мөр жагсаалтын эхнийх биш. --}}
                    @include('admin.partials.order_move', [
                        'type' => 'department',
                        'id' => $item->id,
                        'first' => $departmentList->onFirstPage() && $loop->first,
                        'last' => $departmentList->onLastPage() && $loop->last,
                    ])
                    <a href="{{ route('admin.department.edit', $item->id) }}" class="f_f_button f_edit ml1"><span></span>Засах</a>
                    <form action="{{ route('admin.department.destroy', $item) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="f_f_button f_delete ml1" onclick="return confirm('Та устгахдаа итгэлтэй байна уу?')"><span></span>Устгах</button>
                    </form>
                </div>
            </div>

            @if(trim(strip_tags($item->content ?? '')) !== '')
            <p class="dept_about">{{ Str::limit(strip_tags($item->content), 400) }}</p>
            @endif

            {{-- Мөр бүр албан тушаалаа өөрөө харуулдаг тул албан тушаалаар
                 бүлэглэх нь гарчиг бүрт нэг хүн ногдуулж, хуудсыг уртасгаж
                 байв. --}}
            @forelse($item->employees as $emp)
                @if($loop->first)<ul class="ad_emp_list">@endif
                <li>
                    <div class="img_block"><img src="{{ asset($emp->photo) }}" alt="{{ $emp->fullname }}"></div>
                    <div class="emp_desc">
                        <h3>{{ $emp->fullname }}</h3>
                        <p>{{ $emp->position }}</p>
                        {{-- Хоосон утас, и-мэйл нь тусгаарлах цэгээ дангаар нь
                             үлдээдэг тул байгаа үед нь л гаргана --}}
                        <div class="emp_other">
                            @if($emp->phone)<b>{{ $emp->phone }}</b>@endif
                            @if($emp->email)<span>{{ $emp->email }}</span>@endif
                        </div>
                    </div>
                    <div class="dfc mt1">
                        <small class="emp_order_badge">№ {{ $emp->order }}</small>
                        <button type="button"
                                class="f_f_button f_edit edit-employee-btn ml1"
                                title="Засах"
                                data-id="{{ $emp->id }}"><span></span>
                        </button>
                        <form action="{{ route('admin.employee.destroy', $emp) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="f_f_button f_delete ml1" title="Устгах" onclick="return confirm('Та устгахдаа итгэлтэй байна уу?')">
                                <span></span>
                            </button>
                        </form>
                    </div>
                </li>
                @if($loop->last)</ul>@endif
            @empty
                <p class="dept_empty">Энэ албанд ажилтан бүртгэгдээгүй байна.</p>
            @endforelse
        </section>
        @endforeach

        @if($departmentList->hasPages())
            <div class="dept_pager">{{ $departmentList->links() }}</div>
        @endif
        @endif
    </div>
</div>

<div class="modal fade" id="addDepartment" tabindex="-1" aria-labelledby="transfusionModal" aria-hidden="true" role="dialog">
    <div class="modal-dialog other_modal" role="document">
        <div class="core_modal">
            <div class="modal_header">
                <h2>Алба нэмэх</h2>
            </div>
            <form id="departmentForm">
                @csrf
                <div class="modal_main">
                    <div class="dg g3 gap1">
                        <div class="form_item col2to1">
                            <label class="form_label">Алба</label>
                            <input type="text" name="name" class="form_input" placeholder="Албаны нэр">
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
                    </div>
                    <div class="form_item">
                        <label class="form_label">Өнгө сонгох</label>
                        <input type="color" name="color" />
                    </div>
                    <div class="form_item">
                        <label class="form_label">Ерөнхий мэдээлэл</label>
                        <textarea name="description" id="content"></textarea>
                    </div>
                    <div class="form_item">
                        <label class="form_label">Онцлох зураг</label>
                        <input type="file" name="cover_image" class="form_input">
                    </div>
                    <div class="form_item">
                        <label class="form_label">Дараалал</label>
                        <input type="text" name="order" class="form_input" placeholder="Дараалал">
                    </div>
                    <div class="form_item">
                        <div class="dfc">
                            <label class="form-checkbox-label">
                                <input type="checkbox" name="is_active" value="1" class="form-checkbox hidden" checked>
                                <span class="form-checkmark"></span>
                                <span class="label-text">Нийтлэх</span>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal_footer">
                    <div class="dfc jce">
                        <button type="button" class="__btn" data-bs-dismiss="modal"
                        aria-label="Close">Болих</button>
                        <button type="submit" onclick="closeModal('departmentModal')" class="__btn btn_primary ml2" data-bs-dismiss="modal"
                        aria-label="Close">Хадгалах</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="addEmployee" tabindex="-1" aria-labelledby="transfusionModal" aria-hidden="true" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="core_modal">
            <div class="modal_header">
                <h2>Ажилчин</h2>
            </div>
            <form id="employeeForm">
                @csrf
                <div class="modal_main">
                    <div class="form_item">
                        <label class="form_label">Алба</label>
                        <select name="department_id" class="form_select">
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}">
                                    {{ $dept->name }} ({{ $dept->menu->title }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form_item">
                        <label class="form_label">Овог нэр</label>
                        <input type="text" name="fullname" class="form_input" placeholder="Овог нэр">
                    </div>
                    <div class="form_item">
                        <label class="form_label">Албан тушаал</label>
                        <input type="text" name="position" class="form_input" placeholder="Албан тушаал (Дарга, Эмч, Сувилагч...)">
                    </div>
                    <div class="form_item">
                        <label class="form_label">Дараалал</label>
                        <input type="number" name="order" class="form_input" value="{{ old('order') }}" placeholder="Хоосон бол төгсгөлд">
                    </div>
                    <div class="form_item">
                        <label class="form_label">Зураг</label>
                        <input type="file" name="photo" id="photo" class="form_input hidden" hidden>

                        <div class="upload_box" onclick="document.getElementById('photo').click()">
                            <img id="imagePreview" src="/images/icon_upload_file.png" alt="">
                            <p>Зураг сонгох</p>
                        </div>
                    </div>
                    <div class="form_item">
                        <label class="form_label">Утасны дугаар</label>
                        <input type="text" name="phone" class="form_input" placeholder="Утасны дугаар">
                    </div>
                    <div class="form_item">
                        <label class="form_label">И-мэйл хаяг</label>
                        <input type="email" name="email" class="form_input" placeholder="И-мэйл хаяг">
                    </div>
                </div>
                <div class="modal_footer">
                    <div class="dfc jce">
                        <button type="button" class="__btn" data-bs-dismiss="modal"
                        aria-label="Close">Болих</button>
                        <button type="submit" onclick="closeModal('departmentModal')" class="__btn btn_primary ml2" data-bs-dismiss="modal"
                        aria-label="Close">Хадгалах</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editEmployeeModal" tabindex="-1">
    <div class="modal-dialog" role="document">
        <div class="core_modal">
            <div class="modal_header">
                <h2>Ажилчин засах</h2>
            </div>
            <form id="editEmployeeForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" id="edit_emp_id">
                <div class="modal_main">
                    <div class="form_item">
                        <label class="form_label">Алба</label>
                        <select name="department_id" id="edit_department_id" class="form_select">
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->name }} ({{ $dept->menu->title }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form_item">
                        <label class="form_label">Овог нэр</label>
                        <input type="text" name="fullname" id="edit_fullname" class="form_input">
                    </div>
                    <div class="form_item">
                        <label class="form_label">Албан тушаал</label>
                        <input type="text" name="position" id="edit_position" class="form_input" placeholder="Дарга, Эмч, Сувилагч...">
                    </div>
                    <div class="form_item">
                        <label class="form_label">Дараалал</label>
                        <input type="number" name="order" id="edit_order" class="form_input" placeholder="Бага тоо нь түрүүнд харагдана" value="0">
                    </div>
                    <div class="form_item">
                        <label class="form_label">Зураг</label>
                        <input type="file" name="photo" id="edit_emp_photo" class="form_input hidden" accept="image/*">
                        <div class="upload_box" onclick="document.getElementById('edit_emp_photo').click()">
                            <img id="editEmpImagePreview" src="/images/icon_upload_file.png" alt="preview">
                            <p>Зураг солих</p>
                        </div>
                    </div>
                    <div class="form_item">
                        <label class="form_label">Утасны дугаар</label>
                        <input type="text" name="phone" id="edit_phone" class="form_input">
                    </div>
                    <div class="form_item">
                        <label class="form_label">И-мэйл хаяг</label>
                        <input type="email" name="email" id="edit_email" class="form_input">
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

{{-- {{ $item->links() }} --}}
@include('admin.partials.tinymce', ['uploadUrl' => route('admin.department.upload')])

<script>
    // ── Албадын таб ──
    // Ажилчдыг засахад хуудас дахин ачаалагддаг тул сонгосон албыг
    // сануулж, буцаж ирэхэд тэр дээрээ үлдэнэ.
    (function () {
        const tabs = [...document.querySelectorAll('.dept_tab')];
        if (!tabs.length) return;

        const KEY = 'admin_dept_tab';

        function show(id, remember) {
            tabs.forEach(t => {
                const on = t.dataset.dept === String(id);
                t.classList.toggle('is_on', on);
                t.setAttribute('aria-selected', on ? 'true' : 'false');
                t.tabIndex = on ? 0 : -1;
            });
            document.querySelectorAll('.dept_panel').forEach(p => {
                const on = p.id === 'dept_panel_' + id;
                p.classList.toggle('is_on', on);
                p.hidden = !on;
            });
            if (remember) {
                try { sessionStorage.setItem(KEY, id); } catch (e) {}
            }
        }

        tabs.forEach(t => t.addEventListener('click', () => show(t.dataset.dept, true)));

        // Сум товчоор табуудын хооронд шилжинэ
        document.querySelector('.dept_tabs').addEventListener('keydown', e => {
            const i = tabs.indexOf(document.activeElement);
            if (i < 0) return;
            let next = null;
            if (e.key === 'ArrowRight') next = tabs[(i + 1) % tabs.length];
            if (e.key === 'ArrowLeft')  next = tabs[(i - 1 + tabs.length) % tabs.length];
            if (e.key === 'Home')       next = tabs[0];
            if (e.key === 'End')        next = tabs[tabs.length - 1];
            if (!next) return;
            e.preventDefault();
            next.focus();
            show(next.dataset.dept, true);
        });

        let saved = null;
        try { saved = sessionStorage.getItem(KEY); } catch (e) {}
        if (saved && tabs.some(t => t.dataset.dept === saved)) show(saved, false);
    })();
</script>

<script>
    // Зураг сонгоход preview-г шинэчилнэ (нэмэх болон засах modal)
    function bindPhotoPreview(inputId, previewId){
        const input = document.getElementById(inputId);
        const preview = document.getElementById(previewId);
        if (input && preview) {
            input.addEventListener('change', () => {
                if (input.files.length) {
                    preview.src = URL.createObjectURL(input.files[0]);
                }
            });
        }
    }
    bindPhotoPreview('photo', 'imagePreview');
    bindPhotoPreview('edit_emp_photo', 'editEmpImagePreview');

    document.querySelectorAll('.edit-employee-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.dataset.id;

            fetch(`/admin/employee/${id}/json`)
                // .then(res => {
                //     console.log('status:', res.status);
                //     return res.text(); // 🔍 эхлээд raw text харъя
                // })
                // .then(text => {
                //     console.log('raw response:', text);
                //     const data = JSON.parse(text); // энд унах уу?
                //     console.log('parsed:', data);

                //     console.log('data.id =', data.id); // шалгалт

                //     document.getElementById('editEmployeeForm').action =
                //         `/admin/employee/${data.id}`;
                // })
                // .catch(err => console.error(err));
                .then(res => {
                    if (!res.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return res.json(); // ⭐ ЭНД JSON болгоно
                })
                .then(data => {
                    // одоо data = жинхэнэ object ✅
                    document.getElementById('edit_emp_id').value = data.id;
                    document.getElementById('edit_fullname').value = data.fullname ?? '';
                    document.getElementById('edit_position').value = data.position ?? '';
                    document.getElementById('edit_order').value = data.order ?? 0;
                    document.getElementById('edit_phone').value = data.phone ?? '';
                    document.getElementById('edit_email').value = data.email ?? '';
                    document.getElementById('edit_department_id').value = data.department_id;

                    document.getElementById('editEmpImagePreview').src =
                        data.photo ? '/' + data.photo : '/images/icon_upload_file.png';

                    const form = document.getElementById('editEmployeeForm');
                    form.action = `/admin/employee/${data.id}`;

                    new bootstrap.Modal(
                        document.getElementById('editEmployeeModal')
                    ).show();
                })
                .catch(err => {
                    console.error('Fetch error:', err);
                });
        });
    });

    document.getElementById('editEmployeeForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);

        fetch(this.action, {
            method: 'POST', // POST + @method('PUT') → Laravel handle PUT
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(handleAjaxResponse)
        .then(() => {
            bootstrap.Modal.getInstance(
                document.getElementById('editEmployeeModal')
            ).hide();
            location.reload();
        })
        .catch(err => {
            console.error('Employee update error:', err);
            alert(err.message || 'Алдаа гарлаа');
        });
    });

    // document.querySelectorAll('.edit-employee-btn').forEach(btn => {
    //     btn.addEventListener('click', function () {
    //         const id = this.dataset.id;
    //         debugger;
    //         fetch(`/admin/employee/${id}/json`, {
    //             method: 'GET',
    //             headers: {
    //                 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
    //             }
    //         })
    //             .then(data => {
    //                 document.getElementById('edit_emp_id').value = data.id;
    //                 document.getElementById('edit_fullname').value = data.fullname;
    //                 document.getElementById('edit_position').value = data.position;
    //                 document.getElementById('edit_phone').value = data.phone;
    //                 document.getElementById('edit_email').value = data.email;
    //                 document.getElementById('edit_department_id').value = data.department_id;

    //                 document.getElementById('editEmpImagePreview').src = data.photo ? '/' + data.photo : '/images/icon_upload_file.png';

    //                 const form = document.getElementById('editEmployeeForm');
    //                 form.action = `/admin/employee/${data.id}`;

    //                 new bootstrap.Modal(
    //                     document.getElementById('editEmployeeModal')
    //                 ).show();
    //             });
    //     });
    // });
</script>

@endsection