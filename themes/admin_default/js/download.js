/**
 * VinCMS - Module download (quản trị)
 */

'use strict';

$(function() {
    // Đăng/gỡ, xoá, xử lý báo lỗi
    $('[data-dl-action]').on('click', function() {
        const btn = $(this), box = $('#dl-actions'), ask = btn.data('confirm');
        if (ask && !window.confirm(ask)) {
            return;
        }
        const data = {action: btn.data('dl-action'), checkss: box.data('checkss')};
        data[btn.data('field') || 'id'] = btn.data('id');
        btn.prop('disabled', true);
        $.ajax({type: 'POST', url: box.data('url'), data: data, dataType: 'json'}).done(res => {
            if (res.status === 'success') {
                location.reload();
            } else {
                nvToast(res.mess, 'danger');
                btn.prop('disabled', false);
            }
        }).fail((xhr, text) => {
            nvToast(text, 'danger');
            btn.prop('disabled', false);
        });
    });

    const box = $('#dl-files');
    if (!box.length) {
        return;
    }
    const list = $('#dl-list'), chunk = Number(box.data('chunk')), max = Number(box.data('max')) * 1048576;
    const allowed = String(box.data('ext')).split(',');
    let running = 0, queue = Promise.resolve(), replaceRow = null;

    const newRow = () => $($('#dl-row').prop('content')).children().first().clone().appendTo(list);
    const uploadId = () => Array.from(crypto.getRandomValues(new Uint8Array(16)), b => b.toString(16).padStart(2, '0')).join('');

    const showError = (row, mess) => {
        row.find('.dl-progress').addClass('d-none');
        row.find('.dl-error').text(mess).removeClass('d-none');
    };

    const check = file => {
        if (allowed.indexOf(file.name.split('.').pop().toLowerCase()) < 0) {
            return box.data('error-ext');
        }
        return (file.size <= 0 || file.size > max) ? box.data('error-size') : '';
    };

    // Gửi từng phần, lỗi mạng thì dừng và báo
    const send = async (file, row, replace) => {
        const id = uploadId(), bar = row.find('.progress-bar');
        row.find('.dl-progress').removeClass('d-none');
        row.find('.dl-error').addClass('d-none');
        let offset = 0;
        while (row.closest('body').length) {
            const form = new FormData();
            form.append('checkss', box.data('checkss'));
            form.append('upload_id', id);
            form.append('name', file.name);
            form.append('size', file.size);
            form.append('offset', offset);
            form.append('replace', replace);
            form.append('chunk', file.slice(offset, offset + chunk), 'blob');
            let res;
            try {
                res = await $.ajax({type: 'POST', url: box.data('url'), data: form, processData: false, contentType: false, dataType: 'json'});
            } catch (e) {
                showError(row, box.data('error-upload'));
                return;
            }
            if (res.status === 'next') {
                offset = Number(res.offset);
                const percent = Math.floor(offset * 100 / file.size) + '%';
                bar.css('width', percent).text(percent);
                continue;
            }
            if (res.status !== 'success') {
                showError(row, res.mess);
                return;
            }
            row.find('.dl-progress').addClass('d-none');
            row.find('input[name="f_fid[]"]').val(res.fid);
            row.find('input[name="f_title[]"]').val(res.title);
            row.find('.dl-size').text(res.size);
            nvToast(box.data(replace ? 'replaced' : 'done'), 'success');
            return;
        }
    };

    const enqueue = (file, row, replace) => {
        running++;
        queue = queue.then(() => send(file, row, replace)).finally(() => running--);
    };

    const addFiles = files => {
        Array.from(files).forEach(file => {
            const row = newRow();
            row.find('.dl-url').addClass('d-none');
            row.find('input[name="f_title[]"]').val(file.name);
            const error = check(file);
            error ? showError(row, error) : enqueue(file, row, 0);
        });
    };

    $('#dl-input').on('change', function() {
        addFiles(this.files);
        this.value = '';
    });
    $('#dl-drop').on('dragover dragleave drop', function(e) {
        e.preventDefault();
        $(this).toggleClass('bg-body-secondary', e.type === 'dragover');
        e.type === 'drop' && addFiles(e.originalEvent.dataTransfer.files);
    });
    $('#dl-add-link').on('click', () => newRow().find('input[name="f_title[]"]').trigger('focus'));

    list.on('click', '.dl-remove', function() {
        $(this).closest('li').remove();
    });
    list.on('click', '.dl-up', function() {
        const li = $(this).closest('li');
        li.prev().before(li);
    });
    list.on('click', '.dl-replace', function() {
        replaceRow = $(this).closest('li');
        $('#dl-replace').trigger('click');
    });
    $('#dl-replace').on('change', function() {
        const file = this.files[0];
        this.value = '';
        if (!file || !replaceRow) {
            return;
        }
        const error = check(file);
        if (error) {
            nvToast(error, 'danger');
            return;
        }
        if (!replaceRow.find('.dl-progress').length) {
            replaceRow.children('.row').append($($('#dl-row').prop('content')).find('.dl-progress, .dl-error').clone());
        }
        // File thay cho link ngoài thì ẩn ô địa chỉ
        replaceRow.find('input[type="url"]').parent().addClass('d-none');
        enqueue(file, replaceRow, replaceRow.data('fid'));
    });

    // Chặn lưu khi còn file đang tải (chạy trước xử lý gửi form của hệ thống)
    box.closest('form')[0].addEventListener('submit', e => {
        if (running > 0) {
            e.preventDefault();
            e.stopImmediatePropagation();
            nvToast(box.data('wait'), 'warning');
        }
    }, true);
});
