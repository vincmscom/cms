<?php

/**
 * VinCMS i18n: các trường cần dịch của module tuvi
 * Lời luận giải nằm trong bảng _luangiai (nạp từ data/luangiai.php khi cài, sửa trong quản trị).
 * Bảng _laso là lá số của khách nên không dịch. Tên cung, độ sáng, nạp âm, cục, tiêu đề mục luận giải
 * được dịch qua kho chuỗi ở tpl (laso.tpl). Tên sao, can chi giữ nguyên tiếng Hán Việt.
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

$i18n = [
    'luangiai' => [
        'pk' => 'id',
        'fields' => ['noidung' => 'text', 'khi_sang' => 'text', 'khi_ham' => 'text'],
        'label' => 'Lời luận giải tử vi'
    ]
];
