/**
 * VinCMS - Module home (quản trị)
 */

'use strict';

$(function() {
    // Danh sách danh mục, bài viết: đổi thứ tự, ẩn/hiện, xoá
    const send = (el, data) => {
        const box = el.closest('[data-home-list]');
        el.prop('disabled', true);
        $.ajax({type: 'POST', url: box.data('url'), data: {...data, checkss: box.data('checkss')}, dataType: 'json'}).done(res => {
            if (res.status === 'success') {
                location.reload();
                return;
            }
            nvToast(res.mess, 'danger');
            el.prop('disabled', false);
        }).fail((xhr, text) => {
            nvToast(text, 'danger');
            el.prop('disabled', false);
        });
    };
    $('[data-home-action]').on('click', function() {
        const btn = $(this), ask = btn.data('confirm');
        if (!ask || window.confirm(ask)) {
            send(btn, {action: btn.data('home-action'), id: btn.data('id')});
        }
    });
    $('[data-home-weight]').on('change', function() {
        send($(this), {action: 'weight', id: $(this).data('home-weight'), weight: $(this).val()});
    });

    // Hỏi lại trước khi xoá addon
    $('[data-home-confirm]').on('submit', function() {
        return window.confirm($(this).data('home-confirm'));
    });

    // Xem trước ảnh đã chọn. Cửa sổ chọn ảnh gán thẳng giá trị nên cần kiểm tra lại định kỳ
    const preview = () => $('[data-home-preview]').each(function() {
        const ipt = document.getElementById(this.dataset.homePreview);
        const src = ipt && !ipt.classList.contains('d-none') && /\.(jpe?g|png|gif|webp|svg|bmp)$/i.test(ipt.value) ? ipt.value : '';
        if (this.dataset.src !== src) {
            this.dataset.src = src;
            src ? this.setAttribute('src', src) : this.removeAttribute('src');
            this.classList.toggle('d-none', !src);
        }
    });
    if ($('[data-home-image]').length) {
        preview();
        setInterval(preview, 700);
    }

    // Cấu hình site: thêm dòng, đổi kiểu dữ liệu, sắp xếp, xoá
    const form = $('#home-info'), list = $('#info-rows');
    if (!form.length) {
        return;
    }
    let next = list.children().length;
    $('#info-add').on('click', () => {
        const row = $($('#info-template').html().replaceAll('__KEY__', next++).trim());
        list.append(row);
        row.find('input[type=text]:first').trigger('focus');
    });
    list.on('change', '[data-info-type]', function() {
        const row = $(this).closest('[data-info-row]'), type = this.value;
        const ipt = row.find('[data-info-input]'), area = row.find('[data-info-area]');
        const isArea = type === 'textarea', wasArea = !area.hasClass('d-none');
        if (isArea !== wasArea) {
            isArea ? area.val(ipt.val()) : ipt.val(area.val().replace(/\s+/g, ' '));
        }
        ipt.toggleClass('d-none', isArea);
        area.toggleClass('d-none', !isArea);
        row.find('[data-info-browse]').toggleClass('d-none', type !== 'image');
    });
    list.on('click', '[data-info-move]', function() {
        const row = $(this).closest('[data-info-row]');
        this.dataset.infoMove === 'up' ? row.prev().before(row) : row.next().after(row);
        $(this).trigger('focus');
    });
    list.on('click', '[data-info-delete]', function() {
        const id = $(this).data('info-delete');
        if (id && !window.confirm($(this).data('confirm'))) {
            return;
        }
        id && form.append($('<input type="hidden" name="deleted[]">').val(id));
        $(this).closest('[data-info-row]').remove();
    });
});
