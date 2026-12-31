<?php

/**
 * VinCMS i18n: các trường cần dịch của module menu
 * Tên mục menu và ghi chú (chữ hiện khi rê chuột). Liên kết giữ nguyên, khi hiện ở trang ngôn ngữ khác
 * thì language=<tiếng gốc> trong liên kết được đổi sang ngôn ngữ đang xem (nv_i18n_link).
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

$i18n = [
    'rows' => [
        'pk' => 'id',
        'fields' => ['title' => 'text', 'note' => 'text'],
        'where' => 's.status=1',
        'label' => 'Mục menu'
    ]
];
