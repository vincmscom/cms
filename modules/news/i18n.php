<?php

/**
 * VinCMS i18n: các trường cần dịch của module news
 * Lõi tự thay bản dịch khi đọc dữ liệu ngoài site và tự tạo đường dẫn dịch.
 * Kiểu trường: text, html, alias:<trường nguồn để tạo alias>
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

$i18n = [
    'cat' => [
        'pk' => 'catid',
        'fields' => ['title' => 'text', 'alias' => 'alias:title', 'description' => 'text', 'keywords' => 'text'],
        'label' => 'Chủ đề'
    ],
    'rows' => [
        'pk' => 'id',
        'fields' => ['title' => 'text', 'alias' => 'alias:title', 'hometext' => 'html', 'description' => 'text', 'keywords' => 'text', 'imagealt' => 'text'],
        'where' => 's.status=1',
        'label' => 'Bài viết'
    ],
    'content' => [
        'pk' => 'id',
        'fields' => ['bodyhtml' => 'html'],
        'label' => 'Nội dung bài viết'
    ],
    'groups' => [
        'pk' => 'gid',
        'fields' => ['title' => 'text', 'alias' => 'alias:title', 'description' => 'text'],
        'label' => 'Nhóm tin'
    ]
];
