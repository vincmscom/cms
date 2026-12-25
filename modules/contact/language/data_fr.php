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
foreach (['CMS consulting', 'Technical support', 'Business partnership', 'Feedback'] as $i => $title) {
    $sth->execute([$title, strtolower(change_alias($title)), $i + 1]);
}

$sth = $db->prepare('INSERT INTO ' . $prefix . '_branch (title, address, map_url, weight) VALUES (?, ?, \'\', ?)');
foreach ([['Ho Chi Minh office', 'Ho Chi Minh City, Vietnam']] as $i => $branch) {
    $sth->execute([$branch[0], $branch[1], $i + 1]);
}

$sth = $db->prepare('UPDATE ' . NV_CONFIG_GLOBALTABLE . ' SET config_value = ? WHERE lang = ? AND module = ? AND config_name = ?');
foreach ([
    'form_title' => 'Request a consultation',
    'form_intro' => 'Fill in the form below and our team will reply within 2 working hours.',
    'hotline' => '0904999955',
    'emails' => 'support@vincms.com',
    'office' => 'Ho Chi Minh City, Vietnam',
    'worktime' => 'Monday - Friday<br />08:00 - 17:30',
    'support_title' => 'Technical support &amp; Map',
    'support_intro' => 'Get in touch with the nearest VINCMS office.',
    'emergency' => '0904999955 (24/7 technical)',
    'consent' => 'I agree that VINCMS stores my information to contact me, and I am not a robot.',
] as $name => $value) {
    $sth->execute([$value, $lang, $module_name, $name]);
}
