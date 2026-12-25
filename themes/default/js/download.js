/**
 * VinCMS - Module download (giao diện ngoài)
 */

'use strict';

$(function() {
    const refresh = img => img.attr('src', img.attr('src').replace(/&t=.*$/, '') + '&t=' + Date.now());

    $('.dl-captcha').on('click', function() {
        refresh($(this));
    });
    // Mã xác nhận gắn với phiên, lấy ảnh mới khi mở khung báo lỗi
    $('.dl-report').on('toggle', function() {
        this.open && refresh($(this).find('.dl-captcha'));
    });

    // Lọc định dạng và sắp xếp: nạp lại trang với tham số
    $('.dl-filter').on('change', function() {
        const box = $(this).closest('.dl-selects');
        const val = {fmt: box.data('fmt'), sort: box.data('sort')};
        val[$(this).data('key')] = this.value;
        const query = new URLSearchParams();
        val.fmt && query.set('fmt', val.fmt);
        val.sort && val.sort !== 'new' && query.set('sort', val.sort);
        const base = String(box.data('base')), q = query.toString();
        window.location.href = q ? base + (base.indexOf('?') < 0 ? '?' : '&') + q : base;
    });

    // Người xem tự chuyển lưới hoặc danh sách, trình duyệt nhớ lựa chọn
    const setView = view => {
        $('.dl-items').removeClass('dl-list dl-grid').addClass('dl-' + view);
        $('.dl-viewmode [data-view]').removeClass('active').filter('[data-view=' + view + ']').addClass('active');
    };
    let saved = '';
    try {
        saved = localStorage.getItem('dl_view') || '';
    } catch (e) {}
    setView(saved === 'grid' || saved === 'list' ? saved : ($('.dl-items').hasClass('dl-grid') ? 'grid' : 'list'));
    $('.dl-viewmode [data-view]').on('click', function() {
        const view = $(this).data('view');
        setView(view);
        try {
            localStorage.setItem('dl_view', view);
        } catch (e) {}
    });

    $('.dl-stars button').on('click', function() {
        const box = $(this).closest('.dl-rate'), mess = box.find('.dl-rate-mess'), score = $(this).data('score');
        $.ajax({type: 'POST', url: String(box.data('url')), data: {action: 'rate', checkss: box.data('checkss'), fid: box.data('id'), score: score}, dataType: 'json'}).done(res => {
            mess.text(res.mess);
            if (res.status === 'success') {
                box.find('.dl-score').text(res.score);
                box.find('.dl-num').text(res.num);
                box.find('.dl-stars button').each(function() {
                    $(this).toggleClass('on', $(this).data('score') <= Math.round(res.score));
                });
            }
        }).fail(() => mess.text(box.data('error')));
    });

    $('.dl-share').on('click', function() {
        const btn = $(this), url = btn.data('url');
        if (navigator.share) {
            navigator.share({title: btn.data('title'), url: url}).catch(() => {});
        } else if (navigator.clipboard) {
            navigator.clipboard.writeText(url).then(() => btn.find('span').text(btn.data('copied')));
        } else {
            window.prompt('', url);
        }
    });

    $('.dl-report-open').on('click', function() {
        const box = $('.dl-report').prop('open', true);
        box[0] && box[0].scrollIntoView({behavior: 'smooth', block: 'center'});
    });

    $('.dl-report-form').on('submit', function(e) {
        e.preventDefault();
        const form = $(this), btn = form.find('[type=submit]'), out = form.find('.dl-report-result');
        const show = (ok, mess) => out.attr('class', 'col-12 dl-report-result alert mb-0 ' + (ok ? 'alert-success' : 'alert-danger')).text(mess);
        btn.prop('disabled', true);
        $.ajax({type: 'POST', url: form.attr('action'), data: form.serialize(), dataType: 'json'}).done(res => {
            const ok = res.status === 'success';
            show(ok, res.mess);
            ok && form.find('textarea').val('');
        }).fail(() => show(false, form.data('error'))).always(() => {
            btn.prop('disabled', false);
            form.find('[name=fcode]').val('');
            refresh(form.find('.dl-captcha'));
        });
    });
});
