<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */

if (!defined('NV_ADMIN')) {
    exit('Stop!!!');
}

$prefix = $db_config['prefix'] . '_' . $lang . '_' . $module_data;

$sth = $db->prepare('INSERT INTO ' . $prefix . '_cat (title, weight) VALUES (?, ?)');
foreach (['Giáo dục', 'Công nghệ', 'Hoạt động'] as $i => $title) {
    $sth->execute([$title, $i + 1]);
}

// Số phiếu dưới đây chỉ để minh họa giao diện, xóa các cuộc mẫu trước khi dùng thật
$poll = $db->prepare('INSERT INTO ' . $prefix . '_poll (cat_id, title, alias, start_time, end_time, featured, member_only, voters) VALUES (?, ?, ?, ?, ?, ?, 0, ?)');
$option = $db->prepare('INSERT INTO ' . $prefix . '_option (poll_id, title, weight, votes) VALUES (?, ?, ?, ?)');
// [chuyên mục, câu hỏi, phương án, số phiếu, ngày bắt đầu, ngày kết thúc (so với hôm cài), nổi bật]
foreach ([
    [2, 'Bạn quan tâm nhất đến tính năng nào của VINCMS?', ['Tối ưu tốc độ tải trang (Turbo Speed)', 'Quản trị bài viết &amp; đa phương tiện thông minh', 'Bảo mật đa tầng &amp; phân quyền chi tiết', 'Giao diện chuẩn Mobile &amp; Responsive'], [186, 124, 97, 73], -5, 25, 1],
    [1, 'Đánh giá mức độ hài lòng về ứng dụng Sổ liên lạc điện tử', ['Rất hài lòng', 'Hài lòng', 'Bình thường', 'Không hài lòng'], [142, 165, 48, 17], -12, 9, 0],
    [3, 'Chủ đề phong trào thi đua được yêu thích nhất năm học', ['Chuyển đổi số sáng tạo', 'Thể thao &amp; Nghệ thuật', 'Hoạt động cộng đồng'], [88, 134, 61], -8, 14, 0],
    [2, 'Bạn thường truy cập website bằng thiết bị nào?', ['Điện thoại', 'Máy tính xách tay', 'Máy tính để bàn', 'Máy tính bảng'], [231, 96, 44, 18], -3, 40, 0],
    [1, 'Hình thức học tập bạn mong muốn trong học kỳ tới', ['Học trực tiếp tại lớp', 'Học trực tuyến', 'Kết hợp trực tiếp và trực tuyến'], [104, 39, 187], -60, -20, 0],
    [3, 'Địa điểm tham quan ngoại khóa được yêu thích', ['Bảo tàng lịch sử', 'Vườn quốc gia', 'Làng nghề truyền thống', 'Khu khoa học công nghệ'], [67, 152, 58, 93], -90, -45, 0],
    [2, 'Nội dung nào nên được đăng tải thường xuyên hơn?', ['Tin tức hoạt động', 'Tài liệu hướng dẫn', 'Thông báo quan trọng', 'Hình ảnh, video'], [72, 119, 143, 66], -75, -30, 0],
] as [$cat_id, $title, $options, $votes, $start, $end, $featured]) {
    $poll->execute([$cat_id, $title, strtolower(change_alias($title)), NV_CURRENTTIME + $start * 86400, NV_CURRENTTIME + $end * 86400, $featured, array_sum($votes)]);
    $poll_id = $db->lastInsertId();
    foreach ($options as $weight => $text) {
        $option->execute([$poll_id, $text, $weight, $votes[$weight]]);
    }
}

$sth = $db->prepare('UPDATE ' . NV_CONFIG_GLOBALTABLE . ' SET config_value = ? WHERE lang = ? AND module = ? AND config_name = ?');
foreach ([
    'banner_title' => 'Thăm dò &amp; Bình chọn',
    'banner_intro' => 'Cổng tiếp nhận ý kiến, khảo sát và thăm dò dư luận trực tuyến VINCMS',
    'trust_value' => '100%',
    'trust_label' => 'Minh bạch',
] as $name => $value) {
    $sth->execute([$value, $lang, $module_name, $name]);
}
$db->prepare('UPDATE ' . $db_config['prefix'] . '_' . $lang . '_modules SET custom_title = ? WHERE title = ?')->execute(['Bình chọn', $module_name]);
