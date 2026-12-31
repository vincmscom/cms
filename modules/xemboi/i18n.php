<?php

/**
 * VinCMS i18n: các trường cần dịch của module xemboi
 * Lõi tự thay bản dịch khi đọc dữ liệu ngoài site (chế độ nội dung dùng chung).
 * Kiểu trường: text, html, json (dịch từng chuỗi trong JSON), alias:<trường nguồn để tạo đường dẫn>
 * Không khai báo bảng chứa dữ liệu của khách (đặt lịch, câu hỏi, câu trả lời AI đã lưu).
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

$i18n = [
    'tools' => [
        'pk' => 'id',
        'fields' => ['title' => 'text', 'alias' => 'alias:title', 'hometext' => 'text', 'bodyhtml' => 'html', 'description' => 'text', 'keywords' => 'text'],
        'label' => 'Công cụ xem bói'
    ],
    'texts' => [
        'pk' => 'id',
        'fields' => ['title' => 'text', 'content' => 'html'],
        'label' => 'Lời luận'
    ]
];
