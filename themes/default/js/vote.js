'use strict';

// Sau khi gửi phiếu: đổi sang kết quả ngay tại chỗ
function vvDone(res, form) {
    const box = form.closest('[data-vv-box]');
    nukeviet.toast(res.mess, 'success');
    if (res.can_see) {
        box.find('.vv-form-view').prop('hidden', true);
        box.find('.vv-result-view').html(res.html).prop('hidden', false);
    } else {
        setTimeout(function () {
            location.reload();
        }, 1500);
    }
    return false;
}

$(function () {
    $('body').on('click', '[data-vv-result]', function () {
        const box = $(this).closest('[data-vv-box]');
        $.post(box.data('url').replace(/&amp;/g, '&'), { action: 'result', id: box.data('vv-box') }, function (res) {
            if (res.status !== 'success') {
                nukeviet.toast(res.mess, 'warning');
                return;
            }
            box.find('.vv-form-view').prop('hidden', true);
            box.find('.vv-result-view').html(res.html).prop('hidden', false);
        }, 'json');
    });
    $('body').on('click', '[data-vv-back]', function () {
        const box = $(this).closest('[data-vv-box]');
        box.find('.vv-result-view').prop('hidden', true);
        box.find('.vv-form-view').prop('hidden', false);
    });

    // Tìm kiếm, sắp xếp
    const go = function () {
        const q = $('[data-vv-q]');
        const params = { tab: q.data('tab'), q: q.val().trim(), sort: $('[data-vv-sort]').val() };
        let url = q.data('url').replace(/&amp;/g, '&');
        $.each(params, function (key, value) {
            if (value) {
                url += (url.indexOf('?') < 0 ? '?' : '&') + key + '=' + encodeURIComponent(value);
            }
        });
        location.href = url;
    };
    $('[data-vv-sort]').on('change', go);
    $('[data-vv-q]').on('keydown', function (e) {
        if (e.key === 'Enter') {
            go();
        }
    });

    // Đếm ngược theo số giây máy chủ gửi, không phụ thuộc đồng hồ người xem
    $('[data-vv-countdown]').each(function () {
        const box = $(this);
        const end = Date.now() + box.data('vv-countdown') * 1000;
        const pad = (n) => String(n).padStart(2, '0');
        const tick = function () {
            const s = Math.max(0, Math.round((end - Date.now()) / 1000));
            box.find('[data-d]').text(pad(Math.floor(s / 86400)));
            box.find('[data-h]').text(pad(Math.floor(s / 3600) % 24));
            box.find('[data-m]').text(pad(Math.floor(s / 60) % 60));
            box.find('[data-s]').text(pad(s % 60));
        };
        tick();
        setInterval(tick, 1000);
    });
});
