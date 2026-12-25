'use strict';

// Chuyển bản đồ giữa các chi nhánh
$(function () {
    $('body').on('click', '[data-vct-map]', function () {
        $('[data-vct-map]').removeClass('active');
        $(this).addClass('active');
        $('#vct-map').attr('src', this.getAttribute('data-vct-map'));
    });
});
