<?php

/**
 * VinCMS - Module tin tức: dữ liệu mẫu
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_ADMIN')) {
    exit('Stop!!!');
}

require_once NV_ROOTDIR . '/modules/' . $module_file . '/global.functions.php';

$_prefix = $db_config['prefix'] . '_' . $lang . '_' . $module_data;

$sth = $db->prepare('INSERT INTO ' . $_prefix . '_cat (catid, title, alias, weight) VALUES (?, ?, ?, ?)');
$sth->execute([1, 'News', 'News', 1]);
$sth->execute([2, 'Guides', 'Guides', 2]);
$sth->execute([3, 'Products', 'Products', 3]);

$sth = $db->prepare('INSERT INTO ' . $_prefix . '_groups (gid, title, alias, weight) VALUES (?, ?, ?, ?)');
$sth->execute([1, 'Featured', 'Featured', 1]);
$sth->execute([2, 'Latest news', 'Latest-news', 2]);

// Ảnh mẫu nằm ở uploads/news; module ảo thì chép sang thư mục riêng
$_image = function ($file) use ($module_upload) {
    $source = NV_UPLOADS_REAL_DIR . '/news/' . $file;
    if (!file_exists($source)) {
        return '';
    }
    if ($module_upload != 'news' and !nv_copyfile($source, NV_UPLOADS_REAL_DIR . '/' . $module_upload . '/' . $file)) {
        return '';
    }
    nv_news_make_thumbs($module_upload, $file);

    return $file;
};

$sth_row = $db->prepare('INSERT INTO ' . $_prefix . '_rows (id, catid, admin_id, title, alias, hometext, image, imagealt, status, addtime, edittime, publtime) VALUES (?, ?, 1, ?, ?, ?, ?, ?, 1, ?, ?, ?)');
$sth_content = $db->prepare('INSERT INTO ' . $_prefix . '_content (id, bodyhtml) VALUES (?, ?)');

$sth_row->execute([1, 1, 'Welcome to VinCMS', 'Welcome-to-VinCMS', 'VinCMS is a free, open source content management system built on NukeViet 5.', $_image('vincms-1.jpg'), 'Welcome to VinCMS', NV_CURRENTTIME - 14400, NV_CURRENTTIME - 14400, NV_CURRENTTIME - 14400]);
$sth_content->execute([1, '<p>VinCMS helps you build company, news and shop websites.</p><p>It is built on NukeViet 5 and keeps its module, block and theme structure.</p>']);

$sth_row->execute([2, 2, 'Installing VinCMS on shared hosting', 'Installing-VinCMS', 'Server requirements and installation steps.', $_image('vincms-2.jpg'), 'Installing VinCMS on shared hosting', NV_CURRENTTIME - 10800, NV_CURRENTTIME - 10800, NV_CURRENTTIME - 10800]);
$sth_content->execute([2, '<p>PHP 8.2 or later and MySQL 5.7.9 or MariaDB 10.2.2 or later are required.</p><ol><li>Upload the source code.</li><li>Create a database.</li><li>Open /install/ and follow the steps.</li></ol>']);

$sth_row->execute([3, 2, 'Security settings after installation', 'Security-settings', 'What to do right after installing VinCMS.', $_image('vincms-3.jpg'), 'Security settings after installation', NV_CURRENTTIME - 7200, NV_CURRENTTIME - 7200, NV_CURRENTTIME - 7200]);
$sth_content->execute([3, '<ul><li>Install an SSL certificate and use HTTPS.</li><li>Turn on captcha and two-step verification.</li><li>Back up files and database regularly.</li></ul>']);

$sth_row->execute([4, 3, 'Modules and themes on VinCMS', 'Modules-and-themes', 'VinCMS uses the NukeViet 5 module, block and theme structure.', $_image('vincms-4.jpg'), 'Modules and themes on VinCMS', NV_CURRENTTIME - 3600, NV_CURRENTTIME - 3600, NV_CURRENTTIME - 3600]);
$sth_content->execute([4, '<p>You can use resources written for NukeViet 5. Test them before using them on a live site.</p>']);

$sth_row->execute([5, 1, 'VinCMS support contact', 'VinCMS-support', 'How to reach us for support.', $_image('vincms-5.jpg'), 'VinCMS support contact', NV_CURRENTTIME, NV_CURRENTTIME, NV_CURRENTTIME]);
$sth_content->execute([5, '<p>Email: support@vincms.com<br />Phone: 0904999955<br />Address: Ho Chi Minh City, Vietnam</p>']);

// 1: tiêu điểm, 2: mới nhất
$db->query('INSERT INTO ' . $_prefix . '_group_rows (gid, id) VALUES (1, 1), (1, 2), (1, 3), (2, 1), (2, 2), (2, 3), (2, 4), (2, 5)');
