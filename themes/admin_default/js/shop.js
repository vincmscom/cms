/**
 * VIN CMS Content Management System
 * Module cửa hàng (shop) - trang quản trị
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 */
(function () {
    'use strict';
    var seq = 1000;
    document.addEventListener('click', function (e) {
        var add = e.target.closest('[data-vsa-add]');
        if (add) {
            var kind = add.getAttribute('data-vsa-add');
            var tpl = document.querySelector('template[data-vsa-tpl="' + kind + '"]');
            if (!tpl) {
                return;
            }
            var html = tpl.innerHTML.replace(/__N__/g, String(++seq));
            var target = kind === 'gallery' ? document.querySelector('[data-vsa-gallery]') : document.querySelector('[data-vsa-rows="' + kind + '"] tbody');
            target && target.insertAdjacentHTML('beforeend', html);
            return;
        }
        var del = e.target.closest('[data-vsa-del]');
        if (del) {
            var row = del.closest('tr') || del.closest('.input-group');
            row && row.remove();
        }
    });
    document.addEventListener('submit', function (e) {
        var f = e.target;
        if (f.hasAttribute('data-vsa-confirm') && !window.confirm(f.getAttribute('data-vsa-confirm'))) {
            e.preventDefault();
            return;
        }
        // Ô "mặc định" của lựa chọn thêm gửi số thứ tự dòng, đánh lại sau khi thêm, xóa dòng
        if (f.hasAttribute('data-vsa-product')) {
            f.querySelectorAll('[data-vsa-rows="addon"] tbody tr').forEach(function (tr, i) {
                var c = tr.querySelector('[data-vsa-idx]');
                c && (c.value = i);
            });
        }
    });
})();
