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

/*
 * Dữ liệu mẫu: 4 chuyên mục, 1 nhóm tin, 12 album, 60 ảnh minh họa (thư mục sample)
 */
$sample_custom_title = 'Album Ảnh';

// [tên, mô tả, icon, bố cục]
$sample_cats = [
    ['Sự kiện & Hội thảo', 'Hình ảnh hội nghị, hội thảo và lễ tổng kết.', 'fa-solid fa-calendar-days', ''],
    ['Hoạt động & Phong trào', 'Thể thao, văn nghệ và hoạt động cộng đồng.', 'fa-solid fa-person-running', 'list'],
    ['Cơ sở vật chất', 'Khuôn viên, thư viện và phòng thực hành.', 'fa-solid fa-building', ''],
    ['Hợp tác & Đối ngoại', 'Lễ ký kết, đón tiếp khách và giao lưu đối tác.', 'fa-solid fa-handshake', '']
];

$sample_group = ['Nổi bật', 'Những album đáng xem nhất'];

// [chuyên mục, tên album, mô tả, tác giả, số ngày trước, lượt xem, nổi bật, [[chú thích ảnh, phân mục], ...]]
$sample_albums = [
    [0, 'Hội thảo Chuyển đổi số 2026',
        'Toàn cảnh hội thảo với phần trình bày tham luận, trao đổi giữa các diễn giả và trao chứng nhận cuối chương trình.',
        'Ban Truyền thông', 3, 1520, true, [
            ['Phiên khai mạc hội thảo', 'Khai mạc'],
            ['Trình bày số liệu chuyển đổi số', 'Tham luận'],
            ['Bàn tròn trao đổi chuyên môn', 'Tham luận'],
            ['Trao chứng nhận cho diễn giả', 'Bế mạc'],
            ['Tổng kết và hỏi đáp', 'Bế mạc']
        ]],
    [0, 'Hội nghị Khách hàng thường niên',
        'Gặp gỡ, lắng nghe ý kiến và tri ân những khách hàng đã đồng hành trong năm.',
        'Phòng Kinh doanh', 12, 864, false, [
            ['Đón tiếp và trao đổi đầu giờ', ''],
            ['Giới thiệu kế hoạch năm mới', ''],
            ['Thảo luận theo nhóm', ''],
            ['Trải nghiệm sản phẩm', ''],
            ['Tri ân khách hàng thân thiết', '']
        ]],
    [0, 'Lễ Tổng kết và Trao thưởng',
        'Ghi nhận thành tích của tập thể, cá nhân xuất sắc và chương trình văn nghệ chào mừng.',
        'Văn phòng', 26, 2105, true, [
            ['Vinh danh tập thể xuất sắc', 'Trao thưởng'],
            ['Trao giấy khen cá nhân tiêu biểu', 'Trao thưởng'],
            ['Tiết mục văn nghệ chào mừng', 'Văn nghệ'],
            ['Báo cáo tổng kết năm', 'Tổng kết'],
            ['Chụp ảnh lưu niệm', 'Trao thưởng']
        ]],
    [1, 'Hội thao Mùa Hè Sôi Động',
        'Ngày hội thể thao với các nội dung chạy tiếp sức, thi đấu đồng đội và trao giải.',
        'Công đoàn', 5, 1347, true, [
            ['Khởi động trước giờ thi đấu', ''],
            ['Chạy tiếp sức đồng đội', ''],
            ['Nước rút về đích', ''],
            ['Trao giải toàn đoàn', ''],
            ['Cổ vũ nhiệt tình trên sân', '']
        ]],
    [1, 'Ngày hội Trồng cây Xanh',
        'Cùng nhau trồng thêm cây, dọn vệ sinh khuôn viên và lan tỏa lối sống xanh.',
        'Đoàn Thanh niên', 17, 952, false, [
            ['Ra quân trồng cây', ''],
            ['Chăm sóc cây mới trồng', ''],
            ['Khuôn viên nơi tổ chức hoạt động', ''],
            ['Phân công theo từng đội', ''],
            ['Hoàn thành khu vườn xanh', '']
        ]],
    [1, 'Đêm nhạc Gắn kết',
        'Đêm giao lưu văn nghệ với những tiết mục do chính thành viên các phòng ban biểu diễn.',
        'Ban Truyền thông', 34, 1886, true, [
            ['Tiết mục mở màn', ''],
            ['Hát tốp ca', ''],
            ['Trao quà cho đội biểu diễn', ''],
            ['Màn nhảy sôi động', ''],
            ['Hợp ca bế mạc', '']
        ]],
    [2, 'Khuôn viên và Trụ sở',
        'Một vòng tham quan khuôn viên, thư viện và các phòng học, phòng làm việc.',
        'Phòng Hành chính', 48, 2410, true, [
            ['Tòa nhà chính', 'Ngoại cảnh'],
            ['Lối đi trong khuôn viên', 'Ngoại cảnh'],
            ['Góc đọc sách', 'Nội thất'],
            ['Phòng máy tính', 'Nội thất'],
            ['Toàn cảnh buổi sáng', 'Ngoại cảnh']
        ]],
    [2, 'Thư viện và Không gian đọc',
        'Không gian yên tĩnh để đọc sách, tra cứu tài liệu và làm việc nhóm.',
        'Thư viện', 62, 731, false, [
            ['Khu kệ sách tổng hợp', ''],
            ['Giờ đọc sách', ''],
            ['Phòng thảo luận nhóm', ''],
            ['Khu tài liệu tham khảo', ''],
            ['Thư viện nhìn từ bên ngoài', '']
        ]],
    [2, 'Phòng máy và Phòng thực hành',
        'Hệ thống máy tính và phòng thực hành phục vụ học tập, đào tạo.',
        'Trung tâm Công nghệ', 75, 689, false, [
            ['Phòng thực hành số 1', ''],
            ['Phòng thực hành số 2', ''],
            ['Họp chuẩn bị chương trình đào tạo', ''],
            ['Giờ thực hành', ''],
            ['Góc tài liệu kỹ thuật', '']
        ]],
    [3, 'Lễ Ký kết Hợp tác Chiến lược',
        'Ký kết thỏa thuận hợp tác, mở ra các chương trình phối hợp dài hạn giữa hai đơn vị.',
        'Phòng Đối ngoại', 8, 1104, true, [
            ['Nghi thức ký kết', 'Ký kết'],
            ['Đại diện hai bên ký văn bản', 'Ký kết'],
            ['Trao văn bản và bắt tay', 'Ký kết'],
            ['Chứng kiến lễ ký', 'Ký kết'],
            ['Trao đổi sau lễ ký', 'Giao lưu']
        ]],
    [3, 'Đón tiếp Đoàn Khách Quốc tế',
        'Đoàn đại biểu đến thăm, làm việc và tìm hiểu cơ hội hợp tác.',
        'Phòng Đối ngoại', 21, 547, false, [
            ['Đón đoàn tại sảnh', ''],
            ['Họp trao đổi hợp tác', ''],
            ['Tham quan khuôn viên', ''],
            ['Chụp ảnh lưu niệm', ''],
            ['Giới thiệu về đơn vị', '']
        ]],
    [3, 'Chương trình Giao lưu Đối tác',
        'Buổi giao lưu nhằm thắt chặt quan hệ và chia sẻ kinh nghiệm với các đối tác.',
        'Phòng Đối ngoại', 90, 1278, false, [
            ['Gặp gỡ đầu chương trình', ''],
            ['Chia sẻ kinh nghiệm', ''],
            ['Ký biên bản ghi nhớ', ''],
            ['Trao quà lưu niệm', ''],
            ['Hẹn hợp tác lâu dài', '']
        ]]
];

$sample_config = [
    'banner_title' => 'Thư viện Album Ảnh & Sự kiện',
    'banner_intro' => 'Lưu giữ những khoảnh khắc đáng nhớ qua từng hoạt động và sự kiện.'
];

require NV_ROOTDIR . '/modules/' . $module_file . '/sample/install.php';
