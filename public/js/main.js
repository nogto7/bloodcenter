let visible = '<div class="overflow_element" onclick="closeCategory()"></div>';
    menuBtn = '<div class="menu_small"><span></span><span></span><span></span></div>',
    menuWrap = '<div class="mobile_wrap"><div class="m_block"></div></div>';
    visibled = '<div class="visited" onclick="closeMenu()"></div>';
var topTo = $('#gotoTop');

async function handleAjaxResponse(res) {
    const text = await res.text();
    let data = null;
    try { data = text ? JSON.parse(text) : null; } catch (e) {}
    if (res.ok) return data;
    // Талбарын тодорхой алдаа эхэнд. Өмнө нь Laravel-ийн ерөнхий
    // "The given data was invalid" мэдэгдэл түрүүлж, яг юу буруу
    // болсныг хэрэглэгч олж харахгүй байв.
    const msg = (data && ((data.errors && Object.values(data.errors).flat().join('\n')) || data.message))
        || ('Алдаа гарлаа (HTTP ' + res.status + ')');
    const err = new Error(msg);
    err.status = res.status;
    err.data = data;
    throw err;
}

mobileMenu = function () {
    if ($(window).innerWidth() < 1211) {
        if ($('.menu_small').length === 0) {
            $('.menu_navigation').after(menuBtn);

            if ($('.mobile_wrap').length === 0) {
                $('body').prepend(menuWrap);
            }

            $('.menu_wrap > ul').appendTo('.mobile_wrap .m_block');
        }

        closeMenu();
    } else {
        if ($('.mobile_wrap .m_block > ul').length) {
            $('.mobile_wrap .m_block > ul').appendTo('.menu_wrap');
        }

        $('.menu_small, .mobile_wrap').remove();
        $('html').removeClass('visible_page');
        $('body').removeClass('visibled');
    }
}

closeMenu = function(){
    $('.visited').remove();
    $('html').removeClass('visible_page');
    $('body').removeClass('visibled');
    $('.menu_small, .mobile_wrap').removeClass('open');
}

sliderHeight = function(){
    let bW = $('.slide_item').width();
    if($(window).innerWidth < 768){
        biw = ((bW * 3.554045)/10)
        $('#sps').css({height: biw});
    } else {
        $('#sps').css({height: '500'});
    }
}

closeCategory = function(){
    $('html').removeClass('visible');
    $('.overflow_element').remove();
    $('.cat_menu_wrap, .link_search_wrap, .link_example_list').removeClass('open');
}

dialogShow = function(){
    $('.sbemt_dialog').show();
}

dialogHide = function(){
    $('.sbemt_dialog').hide();
}

filterShow = function(){
    $('html').addClass('visible');
    $('.filter_wrap').addClass('show');
}
orderShow = function(){
    $('html').addClass('visible');
    $('.order_wrap').addClass('show');
}

closeFilter = function(){
    $('html').removeClass('visible');
    $('.filter_wrap, .order_wrap').removeClass('show');
}

// Толгой хэсэг fixed болохдоо урсгалаас гарч, баримтын өндөр богиносдог.
// Богино хуудсанд энэ нь гүйлгэлтийг буцаан, хуудас анивчсан мэт харагдуулдаг.
// Иймд: (1) алдагдсан өндрийг яг хэмжиж нөхнө, (2) нэмэх/хасах босгыг зөрүүлнэ.
var headerReserve = null;

headerFixed = function(){
    var $wrap = $('.header_wrap');
    var isFixed = $('body').hasClass('fixed');
    var y = window.scrollY;

    if(!isFixed && y > 34){
        if(headerReserve === null){
            var before = document.documentElement.scrollHeight;
            $('body').addClass('fixed');
            headerReserve = Math.max(0, before - document.documentElement.scrollHeight);
        } else {
            $('body').addClass('fixed');
        }
        if(headerReserve > 0){
            $wrap.css('padding-bottom', 'calc(' + ($wrap.data('padBase') || '0px') + ' + ' + headerReserve + 'px)');
        }
        topTo.addClass('show');
    } else if(isFixed && y < 8){
        // Буцаах босго нь нэмэх босгоос доогуур — ингэснээр хоёр төлөв хооронд үсрэхгүй
        $('body').removeClass('fixed');
        $wrap.css('padding-bottom', '');
        topTo.removeClass('show');
    }
}


$(window).resize(function(){
    mobileMenu();
    closeMenu();
    sliderHeight();
    // Өргөн өөрчлөгдөхөд толгойн өндөр өөрчлөгдөж болзошгүй тул нөөцийг дахин бодно
    // Өргөн өөрчлөгдвөл толгойн өндөр өөрчлөгдөж болзошгүй тул нөөцийг дахин бодуулна
    if($('body').hasClass('fixed')){
        $('body').removeClass('fixed');
        $('.header_wrap').css('padding-bottom', '');
        headerReserve = null;
        headerFixed();
    }
});

$(function(){
    var $wrap = $('.header_wrap');
    $wrap.data('padBase', getComputedStyle($wrap[0] || document.body).paddingBottom || '0px');
});

$(window).scroll(function(){
    headerFixed();
});

let currentDragFile = null;
function dragFile(event, fileId) {
    currentDragFile = fileId;
    event.dataTransfer.setData("fileId", fileId);
    event.currentTarget.classList.add('dragging');
}

function allowDrop(event) {
    event.preventDefault();
    event.currentTarget.classList.add('drag-over');
}

function dropFile(event, folderId) {
    event.preventDefault();
    event.currentTarget.classList.remove('drag-over');

    const fileId = event.dataTransfer.getData("fileId");

    moveFileRequest(fileId, folderId);
}

document.addEventListener('dragleave', function(e){
    if(e.target.classList.contains('folder_item')){
        e.target.classList.remove('drag-over');
    }
});

function showLoader() {
    document.getElementById('moveLoader').style.display = 'block';
}

function hideLoader() {
    document.getElementById('moveLoader').style.display = 'none';
}

let lastMove = null;

function moveFileRequest(fileId, newFolderId) {

    showLoader();

    fetch(`/admin/files/${fileId}/move`, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document
                .querySelector('meta[name="csrf-token"]')
                .content
        },
        body: JSON.stringify({
            folder_id: newFolderId
        })
    })
    .then(res => res.json())
    .then(data => {

        hideLoader();

        if(data.success){

            // өмнөх folder id хадгална
            lastMove = {
                fileId: fileId,
                oldFolder: localStorage.getItem('activeFolder'),
                newFolder: newFolderId
            };

            // DOM-с устгана
            const row = document.querySelector(
                `.file_row[ondragstart*="${fileId}"]`
            );
            if(row) row.remove();

            showUndo();
        }
    })
    .catch(err => {
        hideLoader();
        console.error(err);
        alert('Алдаа гарлаа');
    });
}

function showUndo(){
    const toast = document.getElementById('undoToast');
    toast.style.display = 'block';

    setTimeout(()=>{
        toast.style.display = 'none';
        lastMove = null;
    }, 5000);
}

function undoMove(){
    if(!lastMove) return;

    fetch(`/admin/files/${lastMove.fileId}/move`, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document
                .querySelector('meta[name="csrf-token"]')
                .content
        },
        body: JSON.stringify({
            folder_id: lastMove.oldFolder
        })
    }).then(()=>{
        location.reload();
    });
}

/* ──────────────────────────────────────────────────────────────
   Файлын жагсаалт: нэг зурагч, хуудаслалттай.
   Хавтас нээхэд ч, хайхад ч энэ ажиллана — хоёр тусдаа хуулбар
   байсныг нэгтгэв.
   ────────────────────────────────────────────────────────────── */
window.FileTable = (function () {
    const PAGE_SIZE = 50;
    let rows = [], page = 1, conf = {};

    function esc(v) {
        return String(v ?? '').replace(/[&<>"']/g, c => (
            { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]
        ));
    }

    function sizeText(bytes) {
        if (!bytes) return '-';
        const kb = bytes / 1024;
        return kb >= 1024 ? (kb / 1024).toFixed(2) + ' MB' : kb.toFixed(2) + ' KB';
    }

    function rowHtml(file, no) {
        // data-file-д ганц хашилт орвол атрибут тасардаг тул бүгдийг мултална
        const payload = esc(JSON.stringify(file));
        const folderCell = conf.showFolder
            ? `<td>${esc(file.folder && file.folder.name ? file.folder.name : '-')}</td>`
            : '';

        return `<tr class="file_row"
            onclick="previewFile(${Number(file.id)})"
            data-file="${payload}"
            draggable="true"
            ondragstart="dragFile(event, ${Number(file.id)})">
            <td class="fl_no">${no}</td>
            <td><span class="file_type"></span>${esc(file.title)}</td>
            ${folderCell}
            <td>${esc(file.mime_type ?? '-')}</td>
            <td>${sizeText(file.size)}</td>
        </tr>`;
    }

    /** 1 … 4 5 [6] 7 8 … 20 хэлбэрээр хуудасны дугаарууд */
    function pageNumbers(current, total) {
        if (total <= 7) return Array.from({ length: total }, (_, i) => i + 1);
        const out = new Set([1, total, current]);
        for (let d = 1; d <= 2; d++) {
            if (current - d > 1) out.add(current - d);
            if (current + d < total) out.add(current + d);
        }
        const list = [...out].sort((a, b) => a - b);
        const withGaps = [];
        list.forEach((n, i) => {
            if (i > 0 && n - list[i - 1] > 1) withGaps.push('…');
            withGaps.push(n);
        });
        return withGaps;
    }

    function pagerHtml(total, pages) {
        const from = (page - 1) * PAGE_SIZE + 1;
        const to = Math.min(page * PAGE_SIZE, total);
        const nums = pageNumbers(page, pages).map(n =>
            n === '…'
                ? '<span class="fp_gap">…</span>'
                : `<button type="button" onclick="FileTable.goto(${n})"${n === page ? ' aria-current="page"' : ''}>${n}</button>`
        ).join('');

        return `<div class="file_pager">
            <span>${total} файлаас ${from}–${to}</span>
            <span class="fp_pages">
                <button type="button" onclick="FileTable.goto(${page - 1})"${page === 1 ? ' disabled' : ''}>‹</button>
                ${nums}
                <button type="button" onclick="FileTable.goto(${page + 1})"${page === pages ? ' disabled' : ''}>›</button>
            </span>
        </div>`;
    }

    function render() {
        const box = document.querySelector('.file_list');
        if (!box) return;

        if (!rows.length) {
            box.innerHTML = `<p class="not_file">${esc(conf.emptyMessage || 'Файл алга')}</p>`;
            return;
        }

        const pages = Math.max(1, Math.ceil(rows.length / PAGE_SIZE));
        page = Math.min(Math.max(1, page), pages);
        const slice = rows.slice((page - 1) * PAGE_SIZE, page * PAGE_SIZE);

        const head = '<th class="fl_no">№</th>' + (conf.showFolder
            ? '<th>Нэр</th><th>Хавтас</th><th>Төрөл</th><th>Хэмжээ</th>'
            : '<th>Нэр</th><th>Төрөл</th><th>Хэмжээ</th>');

        // Дугаар хуудас бүрт 1-ээс эхлэхгүй, жагсаалтын дундуур үргэлжилнэ
        const offset = (page - 1) * PAGE_SIZE;

        box.innerHTML = `<table class="table_content">
                <thead><tr>${head}</tr></thead>
                <tbody>${slice.map((f, i) => rowHtml(f, offset + i + 1)).join('')}</tbody>
            </table>`
            + (pages > 1 ? pagerHtml(rows.length, pages) : '');

        box.scrollTop = 0;
    }

    return {
        show(files, options) {
            rows = Array.isArray(files) ? files : [];
            conf = options || {};
            page = 1;
            render();
        },
        goto(n) { page = n; render(); },
        message(text) {
            const box = document.querySelector('.file_list');
            if (box) box.innerHTML = `<p class="not_file">${esc(text)}</p>`;
            rows = [];
        },
    };
})();

let selectedFile = null;

function folderView(el, folderId) {

    // parent li дээр open class
    const wrap = el.closest('li');
    if (wrap) {
        wrap.classList.toggle('open');
    }

    $('.file_options').css({
        'display': 'none'
    });
    // document.getElementById('btnRename').disabled = true;
    document.getElementById('btnDelete').disabled = true;

    document.getElementById('filePreview').innerHTML = '<p class="empty">Файл сонгоно уу</p>';

    // 👉 breadcrumb update
    const folderName = el.dataset.folderName;
    const breadcrumbItem = document.getElementById('active-folder-breadcrumb');

    if (breadcrumbItem) {
        breadcrumbItem.style.display = 'list-item';
        breadcrumbItem.querySelector('p').textContent = folderName;
    }

    // Active highlight
    document.querySelectorAll('.folder_item.active')
        .forEach(e => e.classList.remove('active'));
    el.classList.add('active');

    // debugger;

    // Active folder хадгалах
    localStorage.setItem('activeFolder', folderId);

    // AJAX URL
    const url = `/admin/folders/${folderId}/files`;;

    fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(res => {
            if (!res.ok) throw new Error(`HTTP error! status: ${res.status}`);
            return res.json();
        })
        .then(data => {

            // Хавтасны файлууд — дундын зурагчаар, хуудаслалттай
            FileTable.show(data.files, {
                showFolder: false,
                emptyMessage: 'Энэ хавтсанд файл алга',
            });

            // // Breadcrumb
            // const bc = document.querySelector('.n_breadcrumb ul');
            // bc.innerHTML = `
            //     <li><a href="{{ route('admin.folders.index') }}"><span class="bread_home"></span>Эхлэл</a></li>
            //     <li><p>Файлын тохиргоо</p></li>
            //     <li id="active-folder-breadcrumb"><p>${data.folder.name}</p></li>
            // `;
        })
        .catch(err => {
            console.error('AJAX алдаа:', err);
        });

}

// Хуудас дахин ачаалагдсаны дараа сүүлд нээсэн хавтсыг сэргээнэ.
// (Өмнө нь энэ код folderView дотор байсан тул хэзээ ч ажиллахгүй байв)
function restoreActiveFolder() {
    const activeId = localStorage.getItem('activeFolder');
    if (!activeId) return;

    const btn = document.querySelector(`.folder_item[onclick*="(${activeId})"]`);
    if (!btn) return;

    folderView(btn, activeId);

    // Parent li-уудыг автоматаар open
    let li = btn.closest('li');
    while (li) {
        li.classList.add('open');
        li = li.parentElement ? li.parentElement.closest('li') : null;
    }
}

function previewFile(fileId) {
    const row = event.currentTarget;
    const file = JSON.parse(row.dataset.file);
    selectedFile = file; // 🔴 яг энэ файл сонгогдлоо

    document.querySelectorAll('.file_row.active')
        .forEach(r => r.classList.remove('active'));
    row.classList.add('active');

    // 🔹 Edit / Delete товч идэвхжүүлэх
    $('.file_options').css({
        'display': 'flex'
    });
    const btnEdit = document.getElementById('btnEdit');
    if (btnEdit) btnEdit.disabled = false;
    document.getElementById('btnDelete').disabled = false;

    if (btnEdit) {
        btnEdit.onclick = () => {
            if (!selectedFile) return;
            document.getElementById('edit_file_id').value = selectedFile.id;
            document.getElementById('edit_file_title').value = selectedFile.title ?? '';
            document.getElementById('edit_file_date').value = selectedFile.date ?? '';
            document.getElementById('edit_file_number').value = selectedFile.number ?? '';
            document.getElementById('edit_file_folder').value = selectedFile.folder_id ?? '';
            document.getElementById('edit_file_menu').value = selectedFile.menu_id ?? '';
            const modalEl = document.getElementById('editFile');
            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.show();
        };
    }

    document.getElementById('btnDelete').onclick = () => {
        if (!selectedFile) return;
    
        if (!confirm(`"${selectedFile.title}" файлыг устгах уу?`)) return;
    
        fetch(`/admin/files/${selectedFile.id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        }).then(() => {
            selectedFile = null;
            location.reload();
        });
    };

    const createdAt = new Date(file.created_at);

    // YYYY-MM-DD HH:MM:SS форматаар хөрвүүлэх
    const formatted = createdAt.getFullYear() + '-' +
        String(createdAt.getMonth() + 1).padStart(2, '0') + '-' +
        String(createdAt.getDate()).padStart(2, '0') + ' ' +
        String(createdAt.getHours()).padStart(2, '0') + ':' +
        String(createdAt.getMinutes()).padStart(2, '0') + ':' +
        String(createdAt.getSeconds()).padStart(2, '0');

    let previewHtml = ``;

    if(file.mime_type.includes('pdf')) {
        previewHtml += `
            <iframe src="/storage/${file.path}" width="100%" height="360"></iframe>
        `;
    } else if(file.mime_type.startsWith('image')) {
        previewHtml += `
            <img src="/storage/${file.path}" style="max-width:100%">
        `;
    } else {
        previewHtml += `
            <a href="/storage/${file.path}" target="_blank">Файл нээх</a>
        `;
    }

    const fileLink = `${window.location.origin}/storage/${file.path}`;

    previewHtml += `<div class="file_preview_info">
        <h4>${file.title}</h4>
        <div class="dfc"><span>${file.mime_type}</span>-<span>${(file.size/1024).toFixed(2)} KB</span></div>
        <div class="file_link">
            <h5>Холбоос</h5>
            <div class="file_link_row dfc">
                <input type="text" class="form_input" value="${fileLink}" readonly onclick="this.select()">
                <button type="button" class="__btn btn_primary ml1" onclick="copyFileLink(this, '${fileLink}')">Хуулах</button>
            </div>
        </div>
        <div class="prev_info"><h5>Мэдээлэл</h5><div class="dcsb">
            <p>Хавтас</p>
            <em>${file.folder?.name ?? '-'}</em>
        </div>

        <div class="dcsb">
            <p>Цэс</p>
            <em>${file.menu?.title ?? '-'}</em>
        </div><div class="dcsb bt1"><p>Үүсгэсэн огноо</p><em>${formatted}</em></div></div></div>
    `

    document.getElementById('filePreview').innerHTML = previewHtml;
}

function copyFileLink(btn, link) {
    const done = () => {
        const original = btn.textContent;
        btn.textContent = 'Хуулсан!';
        setTimeout(() => { btn.textContent = original; }, 1500);
    };

    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(link).then(done).catch(() => fallbackCopy(link, done));
    } else {
        fallbackCopy(link, done);
    }
}

function fallbackCopy(text, done) {
    const ta = document.createElement('textarea');
    ta.value = text;
    ta.style.position = 'fixed';
    ta.style.opacity = '0';
    document.body.appendChild(ta);
    ta.select();
    try { document.execCommand('copy'); done(); } catch (e) {}
    document.body.removeChild(ta);
}

function openFolderModal() {
    document.getElementById('folderModal').style.display = 'flex';
}
function closeModal(id) {
    const modal = document.getElementById(id);
    if (!modal) return;
    modal.classList.remove('active');
}

function reloadFolderTree(folder) {
    const ul = document.querySelector('.admin_page_sidebar_cont > ul');

    if (!folder.parent_id) {
        ul.insertAdjacentHTML('beforeend', `
            <li>
                <button class="folder_item"
                    onclick="folderView(this, ${folder.id})"
                    data-folder-name="${folder.name}">
                    <span></span>${folder.name}
                </button>
            </li>
        `);
    } else {
        const parentLi = document.querySelector(
            `.folder_item[onclick*="(${folder.parent_id})"]`
        )?.closest('li');

        if (parentLi) {
            let sub = parentLi.querySelector('ul');
            if (!sub) {
                sub = document.createElement('ul');
                parentLi.appendChild(sub);
                parentLi.classList.add('sub_folder','open');
            }
            sub.insertAdjacentHTML('beforeend', `
                <li>
                    <p class="folder_item"
                        onclick="folderView(this, ${folder.id})"
                        data-folder-name="${folder.name}">
                        <span></span>${folder.name}
                    </p>
                </li>
            `);
        }
    }
}

function deleteFolder(folderId) {
    // const folderId = this.dataset.id; // ✅ folderId авч байна уу шалгах
    // console.log(folderId); // debug

    // debugger;
    if(!confirm('Та энэ folder-ийг устгах уу?')) return;

    fetch(`/admin/folders/${folderId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document
                .querySelector('meta[name="csrf-token"]')
                .content,
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(res => {
        if (!res.ok) throw res;
        return res.json();
    })
    .then(() => {
        // const el = document.querySelector(`[data-folder="${folderId}"]`);
        $(this).classList.add('fade-out');

        setTimeout(() => $(this).remove(), 300);
    })
    .catch(err => {
        console.error(err);
        alert('Folder устгахад алдаа гарлаа');
    });
}

$(document).ready(function(){
    mobileMenu();
    closeMenu();
    headerFixed();
    
    var pnHeight = $('.popular_news').height();
    if($(window).innerWidth() > 641){
        $('.other_news ul').css({
            height: pnHeight
        })
    } else {
        $('.other_news ul').css({
            height: 'auto'
        })
    }

    $('.faq_question, .shilen_head').click(function(e) {
        e.preventDefault();
        let $this = $(this);
        if($this.parent().hasClass('show')){
            $this.parent().removeClass('show');
            $this.next().slideUp(300);
        } else {
            $('.faq_question, .shilen_head').parent().removeClass('show');
            $('.faq_answer, .shilen_content').slideUp(300);
            $this.parent().removeClass('show');
            $this.parent().toggleClass('show');
            $this.next().slideToggle(300);
        }
    });

    // Файлын удирдлага: сүүлд нээсэн хавтсыг сэргээх
    if (document.querySelector('.admin_page_sidebar_cont')) {
        restoreActiveFolder();
    }

    const folderForm = document.getElementById('folderForm'),
    menusForm = document.getElementById('menusForm'),
    departmentForm = document.getElementById('departmentForm'),
    groupForm = document.getElementById('groupForm'),
    itemForm = document.getElementById('itemForm'),
    newsForm = document.getElementById('newsForm'),
    fileForm = document.getElementById('fileForm'),
    sliderForm = document.getElementById('sliderForm'),
    userForm = document.getElementById('userForm'),
    videoForm = document.getElementById('videoForm');

    $(".ad_sidebar li a").removeClass("active");
    let path = window.location.pathname;

    $(".ad_sidebar li a").each(function () {
        if ($(this).attr("href") === path ||  $(this).attr("href") + '/create' === path) {
            $(this).addClass("active");
        }   
    });

    const imageInput = document.getElementById('highlight_image');
    const imageName  = document.getElementById('highlight_image_name');
    const deleteBtn =  document.querySelectorAll('.delete-folder');

    if (imageInput && imageName) {
        imageInput.addEventListener('change', () => {
            imageName.textContent = imageInput.files.length
                ? imageInput.files[0].name
                : 'Файл сонгоогүй';
        });
    }

    if (imageInput && imagePreview) {
        imageInput.addEventListener('change', () => {
            const file = imageInput.files[0];
            if (!file) return;
    
            imagePreview.src = URL.createObjectURL(file);
        });
    }    

    if(sliderForm){
        sliderForm.addEventListener('submit', function (e) {
            e.preventDefault();
        
            const formData = new FormData(this);
        
            fetch('/admin/slider', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(handleAjaxResponse)
            .then(data => {
                bootstrap.Modal.getInstance(
                    document.getElementById('addSlider')
                ).hide();

                this.reset();

                // Хадгалсан мэдээлэл жагсаалтад шууд харагдана
                location.reload();
            })
            .catch(err => {
                console.error('Slider save error:', err);
                alert(err.message || 'Алдаа гарлаа');
            });
        });
    }

    if(videoForm){
        videoForm.addEventListener('submit', function (e) {
            e.preventDefault();
        
            const formData = new FormData(this);
        
            fetch('/admin/video', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(handleAjaxResponse)
            .then(data => {
                bootstrap.Modal.getInstance(
                    document.getElementById('addVideo')
                ).hide();

                this.reset();

                // Хадгалсан мэдээлэл жагсаалтад шууд харагдана
                location.reload();
            })
            .catch(err => {
                console.error('Video save error:', err);
                alert(err.message || 'Алдаа гарлаа');
            });
        });
    }

    if(folderForm){
        folderForm.addEventListener('submit', function (e) {
            e.preventDefault();
        
            const formData = new FormData(this);
        
            fetch('/admin/folders', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(handleAjaxResponse)
            .then(data => {
                bootstrap.Modal.getInstance(
                    document.getElementById('addFolder')
                ).hide();

                this.reset();

                // 🔥 Sidebar шинэчлэх
                if (data && data.folder) reloadFolderTree(data.folder);
            })
            .catch(err => {
                console.error('Folder save error:', err);
                alert(err.message || 'Алдаа гарлаа');
            });
        });
    }

    // Том файлыг бүтэн илгээсний дараа биш, илгээхээс өмнө хэлнэ.
    // Серверийн FileManagerController::MAX_KB-тэй ижил байна.
    const MAX_FILE_MB = 30;
    function fileTooBig(form) {
        const file = form.querySelector('input[type="file"]')?.files[0];
        if (!file || file.size <= MAX_FILE_MB * 1024 * 1024) return false;
        alert(`Файл хэт том байна (${(file.size / 1048576).toFixed(1)} MB). Дээд хэмжээ ${MAX_FILE_MB} MB.`);
        return true;
    }

    if(fileForm){
        fileForm.addEventListener('submit', function (e) {
            e.preventDefault();
            if (fileTooBig(this)) return;

            const formData = new FormData(this);

            fetch('/admin/files', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(handleAjaxResponse)
            .then(data => {
                bootstrap.Modal.getInstance(
                    document.getElementById('addFile')
                ).hide();

                this.reset();

                // Шинэ файл идэвхтэй хавтсанд шууд харагдана
                location.reload();
            })
            .catch(err => {
                console.error('Files save error:', err);
                alert(err.message || 'Алдаа гарлаа');
            });
        });
    }

    const editFileForm = document.getElementById('editFileForm');
    if(editFileForm){
        editFileForm.addEventListener('submit', function (e) {
            e.preventDefault();
            if (fileTooBig(this)) return;

            const id = document.getElementById('edit_file_id').value;
            const formData = new FormData(this);

            fetch(`/admin/files/${id}`, {
                method: 'POST',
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
                    document.getElementById('editFile')
                ).hide();
                location.reload();
            })
            .catch(err => {
                console.error('File edit error:', err);
                alert(err.message || 'Алдаа гарлаа');
            });
        });
    }

    if(menusForm){
        menusForm.addEventListener('submit', function (e) {
            e.preventDefault();
        
            const formData = new FormData(this);
        
            fetch('/admin/menus', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(handleAjaxResponse)
            .then(data => {
                bootstrap.Modal.getInstance(
                    document.getElementById('addMenus')
                ).hide();

                this.reset();

                // Хадгалсан мэдээлэл жагсаалтад шууд харагдана
                location.reload();
            })
            .catch(err => {
                console.error('Menus save error:', err);
                alert(err.message || 'Алдаа гарлаа');
            });
        });
    }

    // Цэсний "type" сонголтоос хамаарч "Шинэ цонхонд нээх" талбарыг зөвхөн линк төрөлд харуулна
    document.querySelectorAll('select[name="type"]').forEach(function (typeSelect) {
        const form = typeSelect.closest('form');
        if (!form) return;

        const targetField = form.querySelector('.target_blank_field');
        if (!targetField) return;

        const toggleTargetField = function () {
            targetField.style.display = typeSelect.value === 'url' ? '' : 'none';
        };

        typeSelect.addEventListener('change', toggleTargetField);
        toggleTargetField();
    });

    if(departmentForm){
        departmentForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const formData = new FormData(this);
        
            fetch('/admin/department', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(handleAjaxResponse)
            .then(data => {
                bootstrap.Modal.getInstance(
                    document.getElementById('addDepartment')
                ).hide();

                this.reset();
                location.reload();
            })
            .catch(err => {
                console.error('Department save error:', err);
                alert(err.message || 'Алдаа гарлаа');
            });
        });
    }
    
    if (userForm) {
        userForm.addEventListener('submit', async function (e) {
            e.preventDefault();
    
            const formData = new FormData(this);
    
            // Password field-д утга байгаа эсэхийг шалга
            if (!formData.get('password')) {
                alert('Нууц үгээ оруулна уу');
                return;
            }
    
            try {
                const res = await fetch('/admin/users', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: formData,
                    credentials: 'include' // <- session cookie-г дамжуулна
                });

                const data = await handleAjaxResponse(res);

                bootstrap.Modal.getInstance(
                    document.getElementById('addUser')
                ).hide();

                this.reset();
                alert((data && data.message) || 'Амжилттай');

                // Шинэ хэрэглэгч жагсаалтад шууд харагдана
                location.reload();
            } catch (err) {
                console.error('User save error:', err);
                alert(err.message || 'Алдаа гарлаа');
            }
        });
    }

    const employeeForm = document.getElementById('employeeForm');
    if(employeeForm){
        employeeForm.addEventListener('submit', function(e){
            e.preventDefault();
            const formData = new FormData(this);

            fetch('/admin/employee', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(handleAjaxResponse)
            .then(() => {
                alert('Ажилтан амжилттай нэмэгдлээ');
                this.reset();
                bootstrap.Modal.getInstance(document.getElementById('addEmployee')).hide();

                // Шинэ ажилтан жагсаалтад шууд харагдана
                location.reload();
            })
            .catch(err => {
                console.error('Employee save error:', err);
                alert(err.message || 'Алдаа гарлаа');
            });
        });
    }

    if(groupForm){
        groupForm.addEventListener('submit', function (e) {
            e.preventDefault();

            const id = this.dataset.id;
            const formData = new FormData(this);
            let url = '/admin/groups';

            if (id) {
                url = `/admin/groups/${id}`;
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
            .then(() => {
                alert(id ? 'Амжилттай шинэчлэгдлээ' : 'Мэдээ амжилттай нэмэгдлээ');
                location.reload();
            })
            .catch(err => {
                console.error('Group save error:', err);
                alert(err.message || 'Алдаа гарлаа');
            });
        });
    }

    if(newsForm){
        newsForm.addEventListener('submit', function (e) {
            e.preventDefault();
    
            const editor = tinymce.get('content');
    
            if(editor){
                let plain = editor.getContent({ format: 'text' }).trim();
    
                this.querySelector('textarea[name="content"]').value =
                    plain === '' ? '' : editor.getContent();
            }
    
            const formData = new FormData(this);
    
            fetch('/admin/news', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(handleAjaxResponse)
            .then(() => {
                alert('Амжилттай');
                location.reload();
            })
            .catch(err => {
                console.error('News save error:', err);
                alert(err.message || 'Алдаа гарлаа');
            });
        });
    }
    
    $(document).on('click', '.menu_small', function(e){
        let mwrap = $('.mobile_wrap');
        e.preventDefault();
        $('html').toggleClass('visible_page');
        $(this).toggleClass('open');
        $('.__header_main').toggleClass('open');
        $(mwrap).toggleClass('open');
        if($('body').find('.visited').length === 0) {
            $(visibled).appendTo('body');
        } else {
            $('.visited').remove();
        }
    });

    $(topTo).on('click', function() {
        $('html').animate({scrollTop: 0}, 300)
        return false;
    });
    
    $(document).on('click', '.link_search_btn', function(e){
        e.preventDefault();
        if($('body').find('.overflow_element').length === 0){
            $('body').prepend(visible);
        }
        $('.link_search_wrap').addClass('open');
    });

    $(document).on('click', '#showSiteList', function(e){
        e.preventDefault();
        $('.link_search_wrap').removeClass('open');
        setTimeout(function(){
            $('.link_example_list').addClass('open');
        }, 400);
    });

    $('.collapse_item h3').on('click', function(){
        $(this).parent().toggleClass('open')
        $(this).next().slideToggle(200);
    });

    $('.select_btn').on('click', function(){
        $('.notification_list').toggleClass('remove');
    });
    $('.action_btn').on('click', function(){
        $('.list_item').toggleClass('action');
    });

    $('.sbemt_item>h3').click(function(e) {
        e.preventDefault();
        let $this = $(this);
        $this.parent().toggleClass('hidden');
        $this.next().slideToggle(300);
    });

    $('.order_btn').click(function(){
        $(this).toggleClass('select');
    });

    $('.cat_list_btn').on('click', function(){
        $(this).toggleClass('active');
        $(this).next().toggleClass('open');
    });

    $('.reg_text').on('click', function(){
        $('.register_words').removeClass('show');
        $(this).next().toggleClass('show');
    });

    $('.reg_words_grid > div').on('click', function(){
        console.log('aaa');
        $('.register_words').removeClass('show');
    });

    $('.thumbnail_big').on('click', function(){
        $('.zoom_wrap').addClass('show');
    });

    $('.zoom_close').on('click', function(){
        $('.zoom_wrap').removeClass('show');
    });

    sliderHeight();

    function updSwiperNumericPagination() {
        this.el.querySelector(".swiper-counter").innerHTML =
        '<span class="count">' +
        (this.realIndex + 1) +
        '</span>/<span class="total">' +
        this.el.slidesQuantity +
        "</span>";
    }

    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll(".swiper-container").forEach(function (node) {
            node.slidesQuantity = node.querySelectorAll(".swiper-slide").length;
            new Swiper(node, {
                speed: 1000,
                loop: true,
                autoplay: { delay: 1000 },
                pagination: { el: node.querySelector(".swiper-pagination") },
                on: {
                    init: updSwiperNumericPagination,
                    slideChange: updSwiperNumericPagination
                }
            });
        });
    });
});

/* ── Нүүрний слайдер ──
   Санг ачаалахгүй: нээлтийн хэсэг бол энгийн гүйлгэлт. Хулгана дээр
   нь очиход, товч фокустай үед, таб нуугдсан үед зогсоно. Хөдөлгөөн
   багасгах тохиргоотой хүнд өөрөө эргэлдэхгүй, зөвхөн товчоор солино. */
(function () {
    const hero = document.querySelector('[data-hero-slider]');
    if (!hero) return;

    const slides = [...hero.querySelectorAll('.hh_slide')];
    const dots = [...hero.querySelectorAll('.hh_dot')];
    if (slides.length < 2) return;

    const INTERVAL = 7000;
    const still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let current = 0;
    let timer = null;

    function show(next) {
        if (next === current) return;

        slides[current].classList.remove('is_on');
        slides[current].setAttribute('aria-hidden', 'true');
        slides[current].querySelectorAll('a').forEach(a => a.setAttribute('tabindex', '-1'));
        dots[current]?.classList.remove('is_on');
        dots[current]?.setAttribute('aria-selected', 'false');

        current = next;

        slides[current].classList.add('is_on');
        slides[current].removeAttribute('aria-hidden');
        slides[current].querySelectorAll('a').forEach(a => a.removeAttribute('tabindex'));
        dots[current]?.classList.add('is_on');
        dots[current]?.setAttribute('aria-selected', 'true');
    }

    function start() {
        if (still || timer) return;
        timer = setInterval(() => show((current + 1) % slides.length), INTERVAL);
    }

    function stop() {
        clearInterval(timer);
        timer = null;
    }

    dots.forEach((dot, i) => {
        dot.addEventListener('click', () => { show(i); stop(); start(); });
    });

    hero.addEventListener('mouseenter', stop);
    hero.addEventListener('mouseleave', start);
    hero.addEventListener('focusin', stop);
    hero.addEventListener('focusout', start);

    document.addEventListener('visibilitychange', () => {
        document.hidden ? stop() : start();
    });

    start();
})();

/* ── Шил ажиллагаа: хайх ──
   47 мөрөөс хэрэгтэйгээ олоход. Таарсан мөр бүхий бүлгийг нээж,
   таараагүйг нь нууна. Хайлтыг цэвэрлэхэд эхний байдалдаа буцна. */
(function () {
    const box = document.getElementById('tr_filter');
    const wrap = document.querySelector('.tr_wrap');
    if (!box || !wrap) return;

    const sections = [...wrap.querySelectorAll('.tr_section')];
    const empty = document.querySelector('.tr_empty');

    function apply() {
        const q = box.value.trim().toLowerCase();
        let found = 0;

        sections.forEach((section, i) => {
            const body = section.querySelector('.shilen_content');
            const rows = [...section.querySelectorAll('.tr_row')];
            let hits = 0;

            rows.forEach(row => {
                const match = q === '' || row.textContent.toLowerCase().includes(q);
                row.hidden = !match;
                if (match) hits++;
            });

            found += hits;
            section.hidden = q !== '' && hits === 0;

            if (q === '') {
                // Эхний байдал: зөвхөн эхний бүлэг нээлттэй
                section.classList.toggle('show', i === 0);
                body.style.display = i === 0 ? 'block' : 'none';
            } else if (hits > 0) {
                section.classList.add('show');
                body.style.display = 'block';
            }
        });

        if (empty) empty.hidden = !(q !== '' && found === 0);
    }

    box.addEventListener('input', apply);
    box.addEventListener('search', apply);
})();

/* ── Админаас оруулсан өргөн хүснэгт ──
   Word-ээс буулгасан хүснэгт тогтмол өргөнтэй ирдэг тул нарийн дэлгэцэнд
   хуудсыг халиулдаг. Хажуу тийш гүйдэг хүрээнд хийнэ. */
(function () {
    document.querySelectorAll('.news_content table, .show_text table').forEach(function (table) {
        if (table.parentElement && table.parentElement.classList.contains('table_scroll')) return;

        var box = document.createElement('div');
        box.className = 'table_scroll';
        table.parentNode.insertBefore(box, table);
        box.appendChild(table);
    });
})();
