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
$sth->execute([1, 'Software', 'Software', 1]);
$sth->execute([2, 'Documents', 'Documents', 2]);
$sth->execute([3, 'Modules and themes', 'Modules-and-themes', 3]);

$sth = $db->prepare('INSERT INTO ' . $_prefix . '_groups (gid, title, alias, weight) VALUES (?, ?, ?, ?)');
$sth->execute([1, 'Featured', 'Featured', 1]);
$sth->execute([2, 'Recommended', 'Recommended', 2]);
