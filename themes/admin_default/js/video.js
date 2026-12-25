/**
 * Module Video - NukeViet 5
 */

'use strict';

$(function() {
    const opUrl = op => script_name + '?' + nv_lang_variable + '=' + nv_lang_data + '&' + nv_name_variable + '=' + nv_module_name + '&' + nv_fc_variable + '=' + op;

    // Gửi yêu cầu, luôn trả JSON có status và mess
    function post(url, data, onSuccess, onError) {
        $.ajax({
            type: 'POST',
            url: url,
            data: data,
            dataType: 'json',
            cache: false,
            success: function(res) {
                if (res.status !== 'success') {
                    nvToast(res.mess, 'error');
                    onError && onError(res);
                    return;
                }
                onSuccess && onSuccess(res);
            },
            error: function(xhr, text, err) {
                nvToast(err || text, 'error');
                onError && onError({mess: err || text});
            }
        });
    }

    // ----- Danh sách video -----
    const list = $('#nvv-list');
    const listPost = (data, onSuccess, onError) => post(list.data('url'), $.extend({
        checkss: list.data('checkss')
    }, data), onSuccess, onError);

    $('[data-toggle="nvv-status"]').on('change', function() {
        const ipt = $(this);
        const on = ipt.is(':checked');
        ipt.prop('disabled', true);
        listPost({
            action: on ? 'publish' : 'stop',
            ids: [ipt.data('id')]
        }, () => ipt.prop('disabled', false), () => ipt.prop({
            checked: !on,
            disabled: false
        }));
    });

    $('[data-toggle="nvv-del"]').on('click', function() {
        const id = $(this).data('id');
        nvConfirm(nv_is_del_confirm[0], () => listPost({
            action: 'delete',
            ids: [id]
        }, () => location.reload()));
    });

    $('#nvv-bulk').on('change', function() {
        $('[data-target-for]').addClass('d-none').filter('[data-target-for="' + $(this).val() + '"]').removeClass('d-none');
    });

    $('[data-toggle="nvv-bulk"]').on('click', function() {
        const action = $('#nvv-bulk').val();
        const ids = $('[data-toggle=checkSingle]:checked', list).map((i, el) => el.value).get();
        if (!ids.length) {
            nvToast($(this).data('empty'), 'error');
            return;
        }
        const run = () => listPost({
            action: action,
            ids: ids,
            target: $('[data-target-for="' + action + '"]').val() || 0
        }, () => location.reload());
        action === 'delete' ? nvConfirm(nv_is_del_confirm[0], run) : run();
    });

    // ----- Bảng chuyên mục, nhóm tin -----
    $('[data-area="nvv-table"]').on('change', '[data-toggle="nvv-field"]', function() {
        const ipt = $(this);
        const area = ipt.closest('[data-area="nvv-table"]');
        const isCheck = ipt.is(':checkbox');
        const on = ipt.is(':checked');
        ipt.prop('disabled', true);
        post(area.data('url'), {
            action: ipt.data('action'),
            id: ipt.data('id'),
            value: isCheck ? (on ? 1 : 0) : ipt.val(),
            checkss: area.data('checkss')
        }, () => {
            ipt.prop('disabled', false);
            ipt.data('reload') && location.reload();
        }, () => {
            ipt.prop('disabled', false);
            isCheck && ipt.prop('checked', !on);
        });
    }).on('click', '[data-toggle="nvv-del-item"]', function() {
        const id = $(this).data('id');
        const area = $(this).closest('[data-area="nvv-table"]');
        nvConfirm(nv_is_del_confirm[0], () => post(area.data('url'), {
            action: 'delete',
            id: id,
            checkss: area.data('checkss')
        }, () => location.reload()));
    });

    // ----- Liên kết tĩnh -----
    const aliasBtn = $('[data-toggle="nvv-alias"]');
    aliasBtn.on('click', function() {
        const btn = $(this);
        const form = btn.closest('form');
        const title = $('#idtitle').val().trim();
        if (title === '') {
            return;
        }
        $('i', btn).addClass('fa-spin');
        const stop = () => $('i', btn).removeClass('fa-spin');
        post(opUrl('ajax'), {
            action: 'alias',
            type: btn.data('type'),
            title: title,
            id: form.data('id'),
            checkss: form.data('checkss')
        }, res => {
            stop();
            $('#idalias').val(res.alias);
        }, stop);
    });
    if (aliasBtn.length && $('#idalias').val() === '') {
        $('#idtitle').on('change', () => aliasBtn.trigger('click'));
    }

    // ----- Thêm, sửa video -----
    const form = $('#nvv-content');
    if (!form.length) {
        return;
    }

    flatpickr.l10ns[nv_lang_interface].amPM = [nv_js_am, nv_js_pm];
    $('#publtime').flatpickr({
        enableTime: true,
        time_24hr: true,
        allowInput: true,
        dateFormat: nv_jsdate_post.replace(/dd/g, 'd').replace(/mm/g, 'm').replace(/yyyy/g, 'Y') + ' H:i',
        locale: nv_lang_interface
    });

    $('[name="source_type"]').on('change', function() {
        $('[data-source]').addClass('d-none').filter('[data-source="' + $('[name="source_type"]:checked').val() + '"]').removeClass('d-none');
    });

    // Ảnh đại diện
    const image = $('#image');
    const frame = $('[name="frame_data"]');
    const showImage = src => $('#nvv-image').toggleClass('d-none', !src).attr('src', src || '');
    let imageOld = image.val();

    // Tệp video trên hosting: đọc thời lượng, tỉ lệ và chụp khung hình
    const video = $('#nvv-preview video')[0];
    let fileOld = $('#filepath').val();
    let isNewFile = false;

    function capture() {
        if (!video.videoWidth) {
            return false;
        }
        const scale = Math.min(1, 1280 / video.videoWidth);
        const canvas = document.createElement('canvas');
        canvas.width = Math.round(video.videoWidth * scale);
        canvas.height = Math.round(video.videoHeight * scale);
        try {
            canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
            const data = canvas.toDataURL('image/jpeg', 0.85);
            frame.val(data.split(',')[1]);
            image.val('');
            imageOld = '';
            showImage(data);
        } catch (e) {
            console.log(e);
            return false;
        }
        return true;
    }

    function loadFile(path) {
        $('#nvv-preview').toggleClass('d-none', path === '');
        if (path === '') {
            video.removeAttribute('src');
            video.load();
            return;
        }
        video.src = path;
    }

    video.addEventListener('loadedmetadata', () => {
        if (!isNewFile) {
            return;
        }
        if (isFinite(video.duration)) {
            $('#duration').val(Math.round(video.duration));
        }
        const r = video.videoWidth / video.videoHeight;
        if (r) {
            $('#ratio').val(r < 0.8 ? '9x16' : (r < 1.17 ? '1x1' : (r < 1.55 ? '4x3' : '16x9')));
        }
        // Tránh khung hình đen ở đầu video
        if (image.val() === '') {
            $(video).one('seeked', capture);
            video.currentTime = Math.min(2, (video.duration || 0) / 3);
        }
    });

    $('[data-toggle="nvv-capture"]').on('click', function() {
        capture() && nvToast($(this).data('done'), 'success');
    });

    // Trình quản lý file gán giá trị trực tiếp nên không có sự kiện change, phải tự theo dõi
    function watch() {
        const file = $('#filepath').val().trim();
        if (file !== fileOld) {
            fileOld = file;
            isNewFile = true;
            frame.val() !== '' && showImage('');
            frame.val('');
            loadFile(file);
        }
        if (image.val() !== imageOld) {
            imageOld = image.val();
            frame.val('');
            showImage(imageOld);
        }
    }
    setInterval(watch, 400);
    fileOld !== '' && loadFile(fileOld);

    // Nhận diện liên kết YouTube, TikTok, Facebook
    let fetching = false;

    function fetchInfo() {
        const url = $('#source_url').val().trim();
        if (url === '' || fetching) {
            return;
        }
        fetching = true;
        const btn = $('[data-toggle="nvv-fetch"]').prop('disabled', true);
        const note = $('#nvv-fetch-note').removeClass('text-success text-danger');
        const stop = () => {
            fetching = false;
            btn.prop('disabled', false);
        };
        post(opUrl('ajax'), {
            action: 'fetchinfo',
            url: url,
            checkss: form.data('checkss')
        }, res => {
            stop();
            $('#source_url').val(res.url);
            $('#ratio').val(res.ratio);
            note.addClass('text-success').text(res.mess);
            if (res.title && $('#idtitle').val().trim() === '') {
                $('#idtitle').val(res.title.substring(0, 250)).trigger('change');
            }
        }, res => {
            stop();
            note.addClass('text-danger').text(res.mess);
        });
    }
    $('[data-toggle="nvv-fetch"]').on('click', fetchInfo);
    $('#source_url').on('change', fetchInfo);
});
