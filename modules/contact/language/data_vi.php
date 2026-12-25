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

$sth = $db->prepare('INSERT INTO ' . $prefix . '_topic (title, alias, email, weight) VALUES (?, ?, \'\', ?)');
foreach (['Tư vấn giải pháp CMS', 'Hỗ trợ kỹ thuật', 'Hợp tác kinh doanh', 'Góp ý, khiếu nại'] as $i => $title) {
    $sth->execute([$title, strtolower(change_alias($title)), $i + 1]);
}

$sth = $db->prepare('INSERT INTO ' . $prefix . '_branch (title, address, map_url, weight) VALUES (?, ?, \'\', ?)');
foreach ([['Trụ sở TP.HCM', 'Hồ Chí Minh, Việt Nam']] as $i => $branch) {
    $sth->execute([$branch[0], $branch[1], $i + 1]);
}

$sth = $db->prepare('UPDATE ' . NV_CONFIG_GLOBALTABLE . ' SET config_value = ? WHERE lang = ? AND module = ? AND config_name = ?');
foreach ([
    'form_title' => 'Gửi yêu cầu tư vấn',
    'form_intro' => 'Vui lòng điền đầy đủ thông tin bên dưới, chuyên viên của chúng tôi sẽ phản hồi trong vòng 2 giờ làm việc.',
    'hotline' => '0904999955',
    'emails' => 'support@vincms.com',
    'office' => 'Hồ Chí Minh, Việt Nam',
    'worktime' => 'Thứ 2 - Thứ 6<br />08:00 - 17:30',
    'support_title' => 'Hỗ trợ kỹ thuật &amp; Bản đồ',
    'support_intro' => 'Kết nối trực tiếp với văn phòng VINCMS gần nhất để được đón tiếp chu đáo.',
    'emergency' => '0904999955 (Kỹ thuật 24/7)',
    'consent' => 'Tôi đồng ý cho phép VINCMS lưu trữ thông tin để liên hệ tư vấn và xác nhận không phải là robot.',
] as $name => $value) {
    $sth->execute([$value, $lang, $module_name, $name]);
}
