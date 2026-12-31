<?php

/**
 * VinCMS i18n: các trường cần dịch của module kinhdich
 * Lõi tự thay bản dịch khi đọc dữ liệu ngoài site (chế độ nội dung dùng chung).
 * Kiểu trường: text, html, json (dịch từng chuỗi trong JSON), alias:<trường nguồn để tạo đường dẫn>
 * Không khai báo bảng chứa dữ liệu của khách (đặt lịch, câu hỏi, câu trả lời AI đã lưu).
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

$i18n = [
    'hexagram' => [
        'pk' => 'id',
        'fields' => ['name' => 'text', 'fullname' => 'text', 'alias' => 'alias:fullname', 'summary' => 'html', 'advice' => 'html', 'hao' => 'json'],
        'label' => 'Quẻ Kinh Dịch'
    ]
];
