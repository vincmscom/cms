/**
 * VinCMS - Module liên kết website (quản trị)
 */

'use strict';

$(function() {
    const post = (url, data) => $.ajax({type: 'POST', url: url, data: data, dataType: 'json'});
    const fail = (xhr, text) => nvToast(text, 'danger');

    // Xoá, ẩn hiện, kiểm tra, xử lý báo cáo
    $('[data-wl-action]').on('click', function() {
        const btn = $(this), box = $('#wl-actions'), ask = btn.data('confirm'), action = btn.data('wl-action');
        if (ask && !window.confirm(ask)) {
            return;
        }
        const data = {action: action, checkss: box.data('checkss')};
        data[btn.data('field') || 'id'] = btn.data('id');
        btn.prop('disabled', true);
        post(box.data('url'), data).done(res => {
            if (res.status !== 'success') {
                nvToast(res.mess, 'danger');
                btn.prop('disabled', false);
            } else if (action === 'check') {
                nvToast(res.mess, res.state === 'ok' ? 'success' : 'warning');
                setTimeout(() => location.reload(), 1500);
            } else {
                location.reload();
            }
        }).fail((xhr, text) => {
            btn.prop('disabled', false);
            fail(xhr, text);
        });
    });

    // Kiểm tra tất cả theo từng đợt
    $('#wl-check-all').on('click', function() {
        const btn = $(this), box = $('#wl-actions'), label = btn.find('span');
        btn.prop('disabled', true);
        const run = since => {
            post(box.data('url'), {action: 'check_all', since: since, checkss: box.data('checkss')}).done(res => {
                if (res.status !== 'success') {
                    nvToast(res.mess, 'danger');
                    btn.prop('disabled', false);
                } else if (res.left > 0) {
                    label.text(btn.data('left') + ': ' + res.left);
                    run(res.since);
                } else {
                    location.reload();
                }
            }).fail((xhr, text) => {
                btn.prop('disabled', false);
                fail(xhr, text);
            });
        };
        run(0);
    });

    // Tự lấy tiêu đề, mô tả, ảnh từ địa chỉ
    $('#wl-fetch').on('click', function() {
        const btn = $(this), form = $('#wl-content'), icon = btn.find('i');
        if (!$('#url').val().trim()) {
            $('#url').trigger('focus');
            return;
        }
        btn.prop('disabled', true);
        icon.attr('class', 'fa-solid fa-spinner fa-spin');
        post(form.attr('action'), {action: 'fetch', url: $('#url').val(), checkss: form.data('checkss')}).done(res => {
            if (res.status !== 'success') {
                nvToast(res.mess, 'danger');
                return;
            }
            // Chỉ điền ô đang trống
            Object.keys(res.data).forEach(k => {
                const ipt = $('#' + k);
                !ipt.val().trim() && ipt.val(res.data[k]);
            });
            res.mess && nvToast(res.mess, 'warning');
        }).fail(fail).always(() => {
            btn.prop('disabled', false);
            icon.attr('class', 'fa-solid fa-wand-magic-sparkles');
        });
    });
});
