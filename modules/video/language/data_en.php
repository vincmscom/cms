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
    ['Discover Vietnam', 'Travel videos from YouTube.', 'travel, Vietnam, culture'],
    ['Animation', 'Blender open movies from YouTube.', 'animation, Blender, short film'],
    ['Guides & Training', 'Sample videos stored on your hosting.', 'guide, training, skills'],
    ['News & Events', 'Seminars, sports days and ceremonies.', 'events, news']
];

$sample_groups = [
    ['Featured videos', 'Videos worth watching'],
    ['Step by step', 'Guides in order']
];

// [chuyên mục, mã YouTube hoặc tệp mẫu, tiêu đề, mô tả, thời lượng (giây, 0 là không rõ), khung hình, [nhóm tin]]
$sample_videos = [
    [0, 'YHBqLih80uw', 'Wonders of Vietnam',
        'Tourism promotion video. Source: Vietnam Tourism on YouTube.',
        0, '16x9', [0]],
    [1, 'eRsGyueVLvQ', 'Sintel - Open Movie by Blender Foundation',
        'A girl searches for her baby dragon. © Blender Foundation, CC BY 3.0.',
        888, '16x9', [0]],
    [2, 'v04', 'Hands-on computer class',
        'Sample video stored on your hosting.',
        17, '16x9', [0, 1]],
    [3, 'v05', 'Digital transformation seminar',
        'Sample video stored on your hosting.',
        9, '16x9', [0]],
    [0, 'x_l52mF4dI8', 'Vietnam - Culture and cuisine',
        'Discover the culture and food of Vietnam. Source: Vietnam Tourism on YouTube.',
        0, '16x9', [0]],
    [0, 'HavCR01FK5I', 'Vietnam - Country and people',
        'The beauty of Vietnam and its people. Source: Vietnam Tourism on YouTube.',
        0, '16x9', []],
    [1, 'WhWc3b3KhnY', 'Spring - Blender Open Movie',
        'A shepherd girl and her dog face ancient spirits. © Blender Foundation, CC BY 4.0.',
        0, '16x9', []],
    [2, 'v01', 'Introducing the library',
        'Sample video stored on your hosting.',
        11, '16x9', [1]],
    [3, 'v06', 'Awards ceremony',
        'Sample video stored on your hosting.',
        11, '16x9', []],
    [0, 'CMC8jaUjVQk', 'Live fully in Vietnam',
        'Source: Vietnam Tourism on YouTube.',
        0, '16x9', []],
    [1, '_cMxraX_5RE', 'Sprite Fright - Blender Open Movie',
        'Teenagers meet mushroom creatures in an isolated forest, with some scary scenes. By Blender Studio.',
        0, '16x9', []],
    [2, 'v02', 'Presenting data and reports',
        'Sample video stored on your hosting.',
        13, '16x9', [1]],
    [3, 'v07', 'Summer sports day',
        'Sample video stored on your hosting.',
        13, '16x9', []],
    [0, 'f11abeKiJjo', 'Let\'s shine and Live fully',
        'Released for SEA Games 31. Source: Vietnam Tourism on YouTube.',
        0, '16x9', []],
    [0, 'txtzlHprm3Y', 'Explore Vietnam (Shorts)',
        'A vertical YouTube Shorts video. Source: Vietnam Tourism on YouTube.',
        0, '9x16', []],
    [2, 'v03', 'Group discussion skills',
        'Sample video stored on your hosting.',
        15, '16x9', [1]],
    [3, 'v08', 'New year concert',
        'Sample video stored on your hosting.',
        15, '16x9', []]
];

$sample_config = [];

require NV_ROOTDIR . '/modules/' . $module_file . '/sample/install.php';
