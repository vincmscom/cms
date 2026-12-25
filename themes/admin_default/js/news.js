/**
 * VinCMS - Module tin tức (quản trị)
 */

'use strict';

$(function() {
    const post = (url, data) => $.ajax({type: 'POST', url: url, data: data, dataType: 'json'});
    const fail = (xhr, text) => nvToast(text, 'danger');

    // Xoá, đăng hoặc gỡ
    $('[data-news-action]').on('click', function() {
        const btn = $(this), box = $('#news-actions'), ask = btn.data('confirm');
        if (ask && !window.confirm(ask)) {
            return;
        }
        const data = {action: btn.data('news-action'), checkss: box.data('checkss')};
        data[btn.data('field') || 'id'] = btn.data('id');
        btn.prop('disabled', true);
        post(box.data('url'), data).done(res => {
            if (res.status === 'success') {
                location.reload();
            } else {
                nvToast(res.mess, 'danger');
                btn.prop('disabled', false);
            }
        }).fail((xhr, text) => {
            btn.prop('disabled', false);
            fail(xhr, text);
        });
    });

    // Đổi thứ tự chuyên mục ở trang chủ
    $('#news-home-cats').on('click', '[data-news-move]', function() {
        const row = $(this).closest('tr');
        $(this).data('news-move') === 'up' ? row.prev().before(row) : row.next().after(row);
    });

    // AI viết bản nháp
    $('#ai-run').on('click', function() {
        const btn = $(this), box = $('#news-ai'), editor = window.nveditor && window.nveditor[box.data('editor')];
        const area = $('#' + box.data('editor'));
        if (!$('#ai-topic').val().trim()) {
            $('#ai-topic').trigger('focus');
            return;
        }
        if (((editor ? editor.getData() : area.val()).trim() || $('#title').val().trim()) && !window.confirm(box.data('confirm'))) {
            return;
        }
        const icon = btn.find('i');
        btn.prop('disabled', true);
        icon.attr('class', 'fa-solid fa-spinner fa-spin');
        post(box.data('url'), {
            checkss: box.data('checkss'),
            topic: $('#ai-topic').val(),
            keywords: $('#ai-keywords').val(),
            tone: $('#ai-tone').val(),
            words: $('#ai-words').val(),
            source: $('#ai-source').val()
        }).done(res => {
            if (res.status !== 'success') {
                nvToast(res.mess, 'danger');
                return;
            }
            ['title', 'hometext', 'description', 'keywords'].forEach(k => $('#' + k).val(res.data[k]));
            $('#alias').val('');
            editor ? editor.setData(res.data.bodyhtml) : area.val(res.data.bodyhtml);
            // Bài do AI viết: nhắc lưu nháp để đọc lại
            $('#save-draft').removeClass('btn-secondary').addClass('btn-warning');
            box.prop('open', false);
            $('#title').trigger('focus');
        }).fail(fail).always(() => {
            btn.prop('disabled', false);
            icon.attr('class', 'fa-solid fa-wand-magic-sparkles');
        });
    });

    // Danh sách model theo khoá đã lưu
    $('#ai-load-models').on('click', function() {
        const btn = $(this), box = $('#news-config');
        btn.prop('disabled', true);
        post(box.data('url'), {action: 'models', checkss: box.data('checkss')}).done(res => {
            if (res.status !== 'success') {
                nvToast(res.mess, 'danger');
                return;
            }
            $('#ai-models').empty().append(res.models.map(m => $('<option>').val(m)));
            $('#ai-models-note').text(res.models.join(', '));
        }).fail(fail).always(() => btn.prop('disabled', false));
    });
});
