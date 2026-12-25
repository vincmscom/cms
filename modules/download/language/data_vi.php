<?php

/**
 * VinCMS - Module download
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_ADMIN')) {
    exit('Stop!!!');
}

require_once NV_ROOTDIR . '/modules/' . $module_file . '/global.functions.php';

$_prefix = $db_config['prefix'] . '_' . $lang . '_' . $module_data;

$sth = $db->prepare('INSERT INTO ' . $_prefix . '_cat (catid, title, alias, weight) VALUES (?, ?, ?, ?)');
$sth->execute([1, 'Phần mềm', 'Phan-mem', 1]);
$sth->execute([2, 'Tài liệu', 'Tai-lieu', 2]);
$sth->execute([3, 'Module và giao diện', 'Module-va-giao-dien', 3]);

$sth = $db->prepare('INSERT INTO ' . $_prefix . '_groups (gid, title, alias, weight) VALUES (?, ?, ?, ?)');
$sth->execute([1, 'File nổi bật', 'File-noi-bat', 1]);
$sth->execute([2, 'Khuyên dùng', 'Khuyen-dung', 2]);
