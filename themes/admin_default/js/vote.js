'use strict';

$(function () {
    $('body').on('click', '[data-vv-add]', function () {
        const row = $('#vv-options [data-vv-row]').last().clone();
        row.find('input[type=hidden]').val(0);
        row.find('input[type=text]').val('');
        $('#vv-options').append(row);
        row.find('input[type=text]').trigger('focus');
    });
    $('body').on('click', '[data-vv-remove]', function () {
        if ($('#vv-options [data-vv-row]').length > 2) {
            $(this).closest('[data-vv-row]').remove();
        }
    });
    $('body').on('click', '[data-vv-del]', function () {
        const btn = $(this);
        nukeviet.confirm(btn.data('confirm'), function () {
            $.post(btn.data('url'), { action: 'delete', id: btn.data('vv-del'), checkss: btn.data('checkss') }, function (res) {
                if (res.status === 'OK') {
                    location.href = res.redirect;
                } else {
                    nukeviet.toast(res.mess, 'error');
                }
            }, 'json');
        });
    });
});
