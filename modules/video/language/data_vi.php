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
 * Dữ liệu mẫu: 4 chuyên mục, 2 nhóm tin, 17 video (9 video YouTube, 8 video trên hosting)
 */
$sample_custom_title = 'Video';

// [tên, mô tả, từ khóa của các video trong chuyên mục]
$sample_cats = [
    ['Khám phá Việt Nam', 'Video giới thiệu đất nước, con người và du lịch Việt Nam, phát từ YouTube.', 'du lịch, Việt Nam, khám phá, văn hóa'],
    ['Phim hoạt hình', 'Phim hoạt hình mở của Blender, phát từ YouTube.', 'hoạt hình, Blender, phim ngắn'],
    ['Hướng dẫn & Đào tạo', 'Video mẫu lưu trên hosting, dùng để thử trình phát và nút tải về.', 'hướng dẫn, đào tạo, kỹ năng'],
    ['Tin tức & Sự kiện', 'Video mẫu về hội thảo, hội thao và các buổi lễ.', 'sự kiện, tin tức']
];

$sample_groups = [
    ['Video nổi bật', 'Những video đáng xem nhất'],
    ['Hướng dẫn từng bước', 'Các bài hướng dẫn theo thứ tự']
];

// [chuyên mục, mã YouTube hoặc tệp mẫu, tiêu đề, mô tả, thời lượng (giây, 0 là không rõ), khung hình, [nhóm tin]]
$sample_videos = [
    [0, 'YHBqLih80uw', 'Việt Nam: Đi Để Yêu! - Wonders of Vietnam',
        'Video quảng bá du lịch chào mừng 62 năm ngày thành lập ngành Du lịch Việt Nam. Nguồn: kênh YouTube Vietnam Tourism.',
        0, '16x9', [0]],
    [1, 'eRsGyueVLvQ', 'Sintel - Phim hoạt hình mở của Blender',
        'Cô gái trẻ Sintel lên đường tìm chú rồng nhỏ của mình. © Blender Foundation, giấy phép Creative Commons Attribution 3.0.',
        888, '16x9', [0]],
    [2, 'v04', 'Hướng dẫn thực hành trên máy tính',
        'Video mẫu đặt trên hosting. Thay bằng video của bạn trong phần quản trị.',
        17, '16x9', [0, 1]],
    [3, 'v05', 'Hội thảo Chuyển đổi số',
        'Video mẫu đặt trên hosting. Thay bằng video của bạn trong phần quản trị.',
        9, '16x9', [0]],
    [0, 'x_l52mF4dI8', 'Việt Nam: Đi Để Yêu! - Điểm đến Văn hóa và Ẩm thực',
        'Khám phá văn hóa và ẩm thực Việt Nam. Nguồn: kênh YouTube Vietnam Tourism.',
        0, '16x9', [0]],
    [0, 'HavCR01FK5I', 'Việt Nam: Đi Để Yêu! - Đất nước, con người',
        'Vẻ đẹp đất nước và con người Việt Nam. Nguồn: kênh YouTube Vietnam Tourism.',
        0, '16x9', []],
    [1, 'WhWc3b3KhnY', 'Spring - Phim hoạt hình mở của Blender',
        'Cô bé chăn cừu và chú chó đối mặt với các linh hồn cổ xưa để tiếp nối vòng đời. © Blender Foundation, giấy phép Creative Commons Attribution 4.0.',
        0, '16x9', []],
    [2, 'v01', 'Giới thiệu thư viện và cách tra cứu tài liệu',
        'Video mẫu đặt trên hosting.',
        11, '16x9', [1]],
    [3, 'v06', 'Lễ tổng kết và trao thưởng',
        'Video mẫu đặt trên hosting.',
        11, '16x9', []],
    [0, 'CMC8jaUjVQk', 'Việt Nam: Đi Để Yêu! - Sống trọn vẹn ở Việt Nam',
        'Video quảng bá du lịch Việt Nam. Nguồn: kênh YouTube Vietnam Tourism.',
        0, '16x9', []],
    [1, '_cMxraX_5RE', 'Sprite Fright - Phim hoạt hình mở của Blender',
        'Nhóm bạn trẻ gặp những sinh vật nấm trong khu rừng hẻo lánh, có một số cảnh rùng rợn. Phim của Blender Studio.',
        0, '16x9', []],
    [2, 'v02', 'Phân tích số liệu và trình bày báo cáo',
        'Video mẫu đặt trên hosting.',
        13, '16x9', [1]],
    [3, 'v07', 'Hội thao mùa hè',
        'Video mẫu đặt trên hosting.',
        13, '16x9', []],
    [0, 'f11abeKiJjo', 'Việt Nam: Đi Để Yêu! - Let\'s shine and Live fully',
        'Video quảng bá du lịch dịp SEA Games 31. Nguồn: kênh YouTube Vietnam Tourism.',
        0, '16x9', []],
    [0, 'txtzlHprm3Y', 'Cùng khám phá Việt Nam nào các bạn ơi',
        'Video dọc dạng YouTube Shorts. Nguồn: kênh YouTube Vietnam Tourism.',
        0, '9x16', []],
    [2, 'v03', 'Kỹ năng thảo luận nhóm',
        'Video mẫu đặt trên hosting.',
        15, '16x9', [1]],
    [3, 'v08', 'Đêm nhạc chào năm mới',
        'Video mẫu đặt trên hosting.',
        15, '16x9', []]
];

$sample_config = [];

require NV_ROOTDIR . '/modules/' . $module_file . '/sample/install.php';
