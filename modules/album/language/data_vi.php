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

// Chuyên mục và nhóm tin mẫu, chưa có ảnh
$sth = $db->prepare('INSERT INTO ' . $prefix . '_cat (title, alias, icon, layout, weight, sort, add_time, edit_time) VALUES (?, ?, ?, ?, ?, ?, ' . NV_CURRENTTIME . ', ' . NV_CURRENTTIME . ')');
foreach ([
    ['Sự kiện &amp; Hội thảo', 'fa-solid fa-calendar-days', ''],
    ['Hoạt động &amp; Phong trào', 'fa-solid fa-person-running', 'list'],
    ['Cơ sở vật chất', 'fa-solid fa-building', ''],
    ['Hợp tác &amp; Đối ngoại', 'fa-solid fa-handshake', ''],
] as $i => [$title, $icon, $layout]) {
    $sth->execute([$title, strtolower(change_alias(nv_unhtmlspecialchars($title))), $icon, $layout, $i + 1, $i + 1]);
}
$db->prepare('INSERT INTO ' . $prefix . '_block_cat (title, alias, weight, add_time, edit_time) VALUES (?, ?, 1, ' . NV_CURRENTTIME . ', ' . NV_CURRENTTIME . ')')->execute(['Nổi bật', strtolower(change_alias('Nổi bật'))]);

$sth = $db->prepare('UPDATE ' . $prefix . '_config SET config_value = ? WHERE config_name = ?');
$sth->execute(['Thư viện Album Ảnh &amp; Sự kiện', 'banner_title']);
$sth->execute(['Hình ảnh ghi lại các sự kiện nổi bật, hoạt động và khoảnh khắc đáng nhớ', 'banner_intro']);
$db->prepare('UPDATE ' . $db_config['prefix'] . '_' . $lang . '_modules SET custom_title = ? WHERE title = ?')->execute(['Album Ảnh', $module_name]);
