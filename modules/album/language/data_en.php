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
    ['Events', 'fa-solid fa-calendar-days', ''],
    ['Activities', 'fa-solid fa-person-running', 'list'],
    ['Facilities', 'fa-solid fa-building', ''],
    ['Partnerships', 'fa-solid fa-handshake', ''],
] as $i => [$title, $icon, $layout]) {
    $sth->execute([$title, strtolower(change_alias(nv_unhtmlspecialchars($title))), $icon, $layout, $i + 1, $i + 1]);
}
$db->prepare('INSERT INTO ' . $prefix . '_block_cat (title, alias, weight, add_time, edit_time) VALUES (?, ?, 1, ' . NV_CURRENTTIME . ', ' . NV_CURRENTTIME . ')')->execute(['Featured', strtolower(change_alias('Featured'))]);

$sth = $db->prepare('UPDATE ' . $prefix . '_config SET config_value = ? WHERE config_name = ?');
$sth->execute(['Photo albums &amp; events', 'banner_title']);
$sth->execute(['Photos of our events, activities and memorable moments', 'banner_intro']);
$db->prepare('UPDATE ' . $db_config['prefix'] . '_' . $lang . '_modules SET custom_title = ? WHERE title = ?')->execute(['Albums', $module_name]);
