<?php

/**
 * VinCMS i18n: các trường cần dịch của module quexam
 * Lõi tự thay bản dịch khi đọc dữ liệu ngoài site (chế độ nội dung dùng chung).
 * Kiểu trường: text, html, json (dịch từng chuỗi trong JSON), alias:<trường nguồn để tạo đường dẫn>
 * Không khai báo bảng chứa dữ liệu của khách (đặt lịch, câu hỏi, câu trả lời AI đã lưu).
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

$i18n = [
    'sets' => [
        'pk' => 'set_key',
        'fields' => ['title' => 'text', 'slug' => 'alias:title', 'name_short' => 'text', 'intro' => 'text', 'about' => 'html', 'list_title' => 'text', 'list_intro' => 'text', 'seo_title' => 'text', 'seo_desc' => 'text', 'seo_keywords' => 'text'],
        'label' => 'Bộ quẻ'
    ],
    'que' => [
        'pk' => ['set_key', 'num'],
        'fields' => [
            'name' => 'text', 'level' => 'text', 'summary' => 'text', 'poem' => 'html', 'dich' => 'html', 'tong_quat' => 'html',
            'su_nghiep' => 'html', 'tai_loc' => 'html', 'tinh_duyen' => 'html', 'gia_dao' => 'html', 'suc_khoe' => 'html',
            'loi_khuyen' => 'html', 'ung_dung' => 'html'
        ],
        'label' => 'Quẻ xăm'
    ]
];
