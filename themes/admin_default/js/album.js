/**
 * Module Album - quản trị
 */
'use strict';

$(function() {
    // ---- Thao tác nhanh trong các bảng danh sách ----
    const list = $('[data-album-list]');

    function sendAct(el, data) {
        el.prop('disabled', true);
        $.ajax({
            type: 'POST',
            url: list.data('url'),
            data: Object.assign({checkss: list.data('checkss'), act: el.data('album-act')}, data),
            dataType: 'json',
            success: res => {
                if (res.status !== 'OK') {
                    nvToast(res.mess, 'error');
                    // Trả ô chọn, công tắc về trạng thái cũ
                    if (el.is(':checkbox')) {
                        el.prop('checked', !el.prop('checked'));
                    }
                    el.prop('disabled', false);
                    return;
                }
                if (el.is(':checkbox')) {
                    el.prop('disabled', false);
                    return;
                }
                location.reload();
            },
            error: (xhr, text) => {
                el.prop('disabled', false);
                nvToast(text, 'error');
            }
        });
    }

    list.on('change', 'select[data-album-act], input[data-album-act]', function() {
        sendAct($(this), {id: $(this).data('id'), value: $(this).val()});
    });
    list.on('click', 'button[data-album-act]', function() {
        const btn = $(this);
        const data = btn.data('selected')
            ? {ids: $('[data-album-check]:checked', list).map((i, el) => el.value).get()}
            : {id: btn.data('id')};
        if (btn.data('confirm')) {
            nvConfirm(btn.data('confirm'), () => sendAct(btn, data));
        } else {
            sendAct(btn, data);
        }
    });
    list.on('change', '[data-album-all], [data-album-check]', function() {
        if ($(this).is('[data-album-all]')) {
            $('[data-album-check]', list).prop('checked', this.checked);
        }
        $('[data-selected]', list).prop('disabled', !$('[data-album-check]:checked', list).length);
    });

    // ---- Liên kết tĩnh ----
    const aliasBtn = $('[data-album-alias]');
    aliasBtn.on('click', () => {
        const title = $('#album_title').val().trim();
        if (title === '') {
            return;
        }
        $.ajax({
            type: 'POST',
            url: aliasBtn.data('url') + '&' + nv_fc_variable + '=alias',
            data: {
                type: aliasBtn.data('album-alias'),
                id: aliasBtn.data('id'),
                title: title,
                checkss: $('[name=checkss]', aliasBtn.closest('form')).val()
            },
            dataType: 'json',
            success: res => res.status === 'OK' ? $('#album_alias').val(res.alias) : nvToast(res.mess, 'error')
        });
    });
    // Chỉ tự lấy khi thêm mới, tránh làm đổi liên kết đã công khai
    if (aliasBtn.length && $('#album_alias').val() === '') {
        $('#album_title').on('change', () => aliasBtn.trigger('click'));
    }

    // ---- Cấu hình: chỉ hiện mục thuộc kiểu trang chủ đang chọn ----
    $('#home_type').on('change', function() {
        $('[data-home-type]').each((i, el) => $(el).toggleClass('d-none', $(el).data('home-type') !== this.value));
    }).trigger('change');

    // ---- Đăng album ----
    const form = $('#album-form');
    if (!form.length) {
        return;
    }
    const items = $('#album-images');
    const uploadUrl = form.data('upload-url');
    const maxSize = form.data('max-size');
    const maxBytes = form.data('max-bytes');
    const token = $('[name=checkss]', form);
    const cover = $('[name=cover_id]', form);
    const progress = $('#album-progress');
    const errors = $('#album-errors');
    const queue = [];
    let total = 0, done = 0, failed = 0, running = false;

    // Cập nhật thứ tự, số lượng và ảnh đại diện
    function refresh() {
        const ids = items.children('.nva-item').map((i, el) => String(el.dataset.id)).get();
        if (!ids.includes(String(cover.val()))) {
            cover.val(ids[0] || 0);
        }
        $('[name=image_ids]', form).val(ids.join(','));
        $('#album-count').text(ids.length);
        items.children().each((i, el) => $(el).toggleClass('is-cover', String(el.dataset.id) === String(cover.val())));
    }

    // Dựng dữ liệu gửi đi, giá trị dạng mảng là [tệp, tên tệp]
    function post(data) {
        const body = new FormData();
        body.append('checkss', token.val());
        Object.entries(data).forEach(([key, value]) => {
            Array.isArray(value) ? body.append(key, value[0], value[1]) : body.append(key, value);
        });
        return body;
    }

    function request(data, onProgress) {
        return new Promise((resolve, reject) => {
            const xhr = new XMLHttpRequest();
            xhr.open('POST', uploadUrl);
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            xhr.upload.onprogress = e => onProgress && e.lengthComputable && onProgress(e.loaded / e.total);
            xhr.onload = () => {
                let res;
                try {
                    res = JSON.parse(xhr.responseText);
                } catch (e) {
                    reject(form.data('error-network') + ' (' + xhr.status + ')');
                    return;
                }
                if (res.status !== 'OK') {
                    reject(res.mess);
                    return;
                }
                token.val(res.checkss);
                resolve(res);
            };
            xhr.onerror = () => reject(form.data('error-network'));
            xhr.send(post(data));
        });
    }

    // Thu nhỏ ngay trên trình duyệt để ảnh điện thoại không vượt giới hạn của máy chủ
    async function shrink(file) {
        if (file.type === 'image/gif' || !window.createImageBitmap) {
            return file;
        }
        try {
            const bitmap = await createImageBitmap(file, {imageOrientation: 'from-image'});
            // maxSize = 0: máy chủ giữ ảnh gốc, chỉ thu nhỏ khi tệp vượt giới hạn tải lên
            const limit = maxSize || (file.size > maxBytes ? 2560 : Infinity);
            const scale = Math.min(1, limit / Math.max(bitmap.width, bitmap.height));
            if (scale === 1 && file.size <= maxBytes) {
                bitmap.close();
                return file;
            }
            const canvas = document.createElement('canvas');
            canvas.width = Math.round(bitmap.width * scale);
            canvas.height = Math.round(bitmap.height * scale);
            const ctx = canvas.getContext('2d');
            ctx.imageSmoothingQuality = 'high';
            ctx.drawImage(bitmap, 0, 0, canvas.width, canvas.height);
            bitmap.close();
            const blob = await new Promise(resolve => canvas.toBlob(resolve, file.type, form.data('quality') / 100));
            // Trình duyệt không xuất được đúng định dạng thì gửi tệp gốc
            return blob && blob.type === file.type ? blob : file;
        } catch (e) {
            return file;
        }
    }

    function addItem(image) {
        const el = document.getElementById('album-image-tpl').content.firstElementChild.cloneNode(true);
        el.dataset.id = image.id;
        $('img', el).attr('src', image.thumb);
        if (image.section) {
            $('[data-image-field=section]', el).val(image.section);
            $('details', el).prop('open', true);
        }
        items.append(el);
        refresh();
    }

    function setProgress(part) {
        const percent = total ? Math.round((done + part) / total * 100) : 0;
        $('.progress-bar', progress).css('width', percent + '%');
        $('[role=status]', progress).text(form.data('done') + ' ' + (done - failed) + '/' + total);
    }

    async function run() {
        if (running) {
            return;
        }
        running = true;
        progress.removeClass('d-none');
        while (queue.length) {
            const {file, section} = queue.shift();
            setProgress(0);
            try {
                const blob = await shrink(file);
                if (blob.size > maxBytes) {
                    throw form.data('error-bytes');
                }
                const res = await request({image: [blob, file.name], section: section}, setProgress);
                addItem(res.image);
            } catch (e) {
                ++failed;
                errors.append($('<li>').text(file.name + ': ' + e));
            }
            ++done;
            setProgress(0);
        }
        running = false;
        total = done = failed = 0;
    }

    function addFiles(files) {
        if (!running) {
            errors.empty();
        }
        Array.from(files).forEach(file => {
            if (/^image\/(jpeg|png|webp|gif)$/.test(file.type)) {
                queue.push({file: file, section: $('#album_section').val().trim()});
                ++total;
            } else {
                errors.append($('<li>').text(file.name + ': ' + form.data('error-type')));
            }
        });
        queue.length && run();
    }

    const drop = $('#album-drop');
    $('#album-files').on('change', function() {
        addFiles(this.files);
        this.value = '';
    });
    drop.on('dragover', e => {
        e.preventDefault();
        drop.addClass('is-over');
    }).on('dragleave drop', () => drop.removeClass('is-over')).on('drop', e => {
        e.preventDefault();
        addFiles(e.originalEvent.dataTransfer.files);
    });

    items.sortable({
        items: '> .nva-item',
        handle: '.nva-item-thumb',
        placeholder: 'nva-item-holder',
        forcePlaceholderSize: true,
        tolerance: 'pointer',
        update: refresh
    });

    items.on('click', '[data-image-act]', function() {
        const btn = $(this), item = btn.closest('.nva-item');
        switch (btn.data('image-act')) {
            case 'left':
                item.prev().before(item);
                btn.trigger('focus');
                break;
            case 'right':
                item.next().after(item);
                btn.trigger('focus');
                break;
            case 'cover':
                cover.val(item[0].dataset.id);
                break;
            case 'delete':
                nvConfirm(form.data('confirm'), () => {
                    request({act: 'delete', id: item[0].dataset.id}).then(() => {
                        item.remove();
                        refresh();
                    }).catch(mess => nvToast(mess, 'error'));
                });
                return;
        }
        refresh();
    });

    items.on('change', '[data-image-field]', function() {
        const input = $(this);
        if (input.data('image-field') === 'section' && input.val().trim()) {
            addSection(input.val().trim());
        }
        request({act: 'title', field: input.data('image-field'), id: input.closest('.nva-item')[0].dataset.id, value: input.val()})
            .then(() => input.addClass('is-valid'))
            .catch(mess => nvToast(mess, 'error'));
    }).on('input', '[data-image-field]', function() {
        $(this).removeClass('is-valid');
    }).on('keydown', 'input[data-image-field]', function(e) {
        // Enter chỉ lưu ô đang nhập, không gửi cả form
        if (e.key === 'Enter') {
            e.preventDefault();
            this.blur();
        }
    });

    // Gợi ý lại các phân mục đã nhập
    function addSection(value) {
        const list = $('#album-sections');
        if (!list.children().filter((i, el) => el.value === value).length) {
            list.append($('<option>').val(value));
        }
    }
    $('#album_section').on('change', function() {
        this.value.trim() && addSection(this.value.trim());
    }).on('keydown', e => e.key === 'Enter' && e.preventDefault());

    // Chặn lưu khi đang tải ảnh. Đứng trước trình xử lý .ajax-submit đặt ở body
    form.on('submit', e => {
        refresh();
        if (running) {
            e.preventDefault();
            e.stopPropagation();
            nvToast(form.data('wait'), 'warning');
        }
    });
    window.addEventListener('beforeunload', e => running && e.preventDefault());

    refresh();
});
