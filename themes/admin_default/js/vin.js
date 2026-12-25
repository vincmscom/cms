'use strict';

$(function() {
    const app = $('#vin-app'), palette = $('#vin-palette'), input = $('#vin-q'), rows = $('#vin-results a');
    // Trang đăng nhập cũng nạp file này: không có khung quản trị thì không gắn phím tắt
    if (!app.length) {
        return;
    }
    let selected = 0, lastFocus = null;
    const small = () => window.matchMedia('(max-width: 991.98px)').matches;
    const plain = s => s.normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/đ/gi, 'd').toLowerCase();

    $('[data-vin="menu"]').on('click', function() {
        if (small()) {
            app.toggleClass('is-open');
            return;
        }
        app.toggleClass('is-collapsed');
        $.post(script_name + '?' + nv_lang_variable + '=' + nv_lang_data + '&' + nv_name_variable + '=siteinfo&nocache=' + new Date().getTime(), {
            store_theme_config: $('body').data('config-checkss'),
            config_name: 'collapsed_left_sidebar',
            config_value: app.hasClass('is-collapsed') ? 1 : 0
        });
        setTimeout(() => $(window).trigger('resize'), 250);
    });
    $('[data-vin="close"]').on('click', () => app.removeClass('is-open'));

    // Cột biểu tượng: đổi nội dung cột menu
    $('[data-panel]').on('click', function() {
        const name = $(this).data('panel');
        $('.vin-nav').each(function() {
            this.hidden = this.dataset.name !== String(name);
        });
        $('.vin-ico').removeClass('active');
        $(this).addClass('active');
        if (!small() && app.hasClass('is-collapsed')) {
            $('[data-vin="menu"]').first().trigger('click');
        }
    });

    // Ghim module
    $('[data-pin]').on('click', function() {
        const btn = $(this), name = String(btn.data('pin'));
        const list = $('[data-pin][aria-pressed="true"]').map((i, el) => String($(el).data('pin'))).get();
        const next = list.includes(name) ? list.filter(n => n !== name) : list.concat(name);
        btn.prop('disabled', true);
        $.post(script_name + '?' + nv_lang_variable + '=' + nv_lang_data + '&' + nv_name_variable + '=siteinfo&nocache=' + new Date().getTime(), {
            store_theme_config: $('body').data('config-checkss'),
            config_name: 'pinned_mods',
            config_value: next.join(',')
        }, null, 'json').done(data => {
            data.error ? nvToast(data.message, 'danger') : location.reload();
        }).fail((xhr, text) => nvToast(text, 'danger')).always(() => btn.prop('disabled', false));
    });

    $('[data-vin="dark"]').on('click', function() {
        const next = document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
        $('#site-color-mode a[data-mode="' + next + '"]').trigger('click');
    });

    const visible = () => rows.filter((i, el) => !el.hidden);
    const mark = () => {
        const list = visible();
        rows.removeClass('selected');
        if (list.length) {
            selected = (selected + list.length) % list.length;
            list.eq(selected).addClass('selected')[0].scrollIntoView({block: 'nearest'});
        }
    };
    const filter = () => {
        const words = plain(input.val()).split(/\s+/).filter(Boolean);
        rows.each(function() {
            const text = plain($(this).text());
            this.hidden = !words.every(w => text.includes(w));
        });
        $('#vin-empty').prop('hidden', visible().length > 0);
        selected = 0;
        mark();
    };
    const open = () => {
        lastFocus = document.activeElement;
        app.removeClass('is-open');
        palette.prop('hidden', false);
        input.val('');
        filter();
        input.trigger('focus');
    };
    const close = () => {
        palette.prop('hidden', true);
        lastFocus && lastFocus.focus();
    };

    $('[data-vin="search"]').on('click', open);
    input.on('input', filter);
    palette.on('click', e => e.target === palette[0] && close());
    $(document).on('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
            // Không chiếm phím tắt chèn liên kết của trình soạn thảo
            if (e.target.isContentEditable) {
                return;
            }
            e.preventDefault();
            palette.prop('hidden') ? open() : close();
        } else if (!palette.prop('hidden')) {
            if (e.key === 'Escape') {
                close();
            } else if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
                e.preventDefault();
                selected += e.key === 'ArrowDown' ? 1 : -1;
                mark();
            } else if (e.key === 'Enter') {
                e.preventDefault();
                const row = visible().eq(selected)[0];
                row && row.click();
            }
        }
    });
});

// Menu xổ trong bảng cuộn ngang không bị cắt
document.addEventListener('click', function(e) {
    var btn = e.target.closest('[class*=table-responsive] [data-bs-toggle="dropdown"]');
    if (btn && !btn.hasAttribute('data-bs-popper-config')) {
        btn.setAttribute('data-bs-popper-config', '{"strategy":"fixed"}');
    }
}, true);
