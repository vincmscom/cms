'use strict';

$(function () {
    $('body').on('click', '[data-vct-del]', function () {
        const btn = $(this);
        nukeviet.confirm(btn.data('confirm'), function () {
            $.post(btn.data('url'), {
                action: 'delete',
                id: btn.data('vct-del'),
                checkss: btn.data('checkss')
            }, function (res) {
                if (res.status === 'OK') {
                    window.location.href = res.redirect;
                } else {
                    nukeviet.toast(res.mess, 'error');
                }
            }, 'json');
        });
    });
});
