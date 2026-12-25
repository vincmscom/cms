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
foreach (['Education', 'Technology', 'Events'] as $i => $title) {
    $sth->execute([$title, $i + 1]);
}

// Số phiếu dưới đây chỉ để minh họa giao diện, xóa các cuộc mẫu trước khi dùng thật
$poll = $db->prepare('INSERT INTO ' . $prefix . '_poll (cat_id, title, alias, start_time, end_time, featured, member_only, voters) VALUES (?, ?, ?, ?, ?, ?, 0, ?)');
$option = $db->prepare('INSERT INTO ' . $prefix . '_option (poll_id, title, weight, votes) VALUES (?, ?, ?, ?)');
// [chuyên mục, câu hỏi, phương án, số phiếu, ngày bắt đầu, ngày kết thúc (so với hôm cài), nổi bật]
foreach ([
    [2, 'Which VINCMS feature matters most to you?', ['Page speed', 'Content and media management', 'Security and permissions', 'Mobile friendly design'], [186, 124, 97, 73], -5, 25, 1],
    [1, 'How satisfied are you with the online school report book?', ['Very satisfied', 'Satisfied', 'Neutral', 'Not satisfied'], [142, 165, 48, 17], -12, 9, 0],
    [3, 'Favourite theme for this school year campaign', ['Digital innovation', 'Sports and arts', 'Community service'], [88, 134, 61], -8, 14, 0],
    [2, 'Which device do you usually use to visit websites?', ['Phone', 'Laptop', 'Desktop', 'Tablet'], [231, 96, 44, 18], -3, 40, 0],
    [1, 'Preferred way of learning next term', ['In class', 'Online', 'Blended'], [104, 39, 187], -60, -20, 0],
    [3, 'Favourite field trip destination', ['History museum', 'National park', 'Craft village', 'Science park'], [67, 152, 58, 93], -90, -45, 0],
] as [$cat_id, $title, $options, $votes, $start, $end, $featured]) {
    $poll->execute([$cat_id, $title, strtolower(change_alias($title)), NV_CURRENTTIME + $start * 86400, NV_CURRENTTIME + $end * 86400, $featured, array_sum($votes)]);
    $poll_id = $db->lastInsertId();
    foreach ($options as $weight => $text) {
        $option->execute([$poll_id, $text, $weight, $votes[$weight]]);
    }
}

$sth = $db->prepare('UPDATE ' . NV_CONFIG_GLOBALTABLE . ' SET config_value = ? WHERE lang = ? AND module = ? AND config_name = ?');
foreach ([
    'banner_title' => 'Polls &amp; Voting',
    'banner_intro' => 'Share your opinion online',
    'trust_value' => '100%',
    'trust_label' => 'Transparent',
] as $name => $value) {
    $sth->execute([$value, $lang, $module_name, $name]);
}
$db->prepare('UPDATE ' . $db_config['prefix'] . '_' . $lang . '_modules SET custom_title = ? WHERE title = ?')->execute(['Polls', $module_name]);
