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
$sth->execute([1, 'Tin tức', 'Tin-tuc', 1]);
$sth->execute([2, 'Hướng dẫn', 'Huong-dan', 2]);
$sth->execute([3, 'Sản phẩm', 'San-pham', 3]);

$sth = $db->prepare('INSERT INTO ' . $_prefix . '_groups (gid, title, alias, weight) VALUES (?, ?, ?, ?)');
$sth->execute([1, 'Tin tiêu điểm', 'Tin-tieu-diem', 1]);
$sth->execute([2, 'Tin mới nhất', 'Tin-moi-nhat', 2]);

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

$sth_row->execute([1, 1, 'Chào mừng bạn đến với VinCMS', 'Chao-mung-ban-den-voi-VinCMS', 'VinCMS là hệ quản trị nội dung mã nguồn mở, miễn phí, phát triển từ NukeViet 5.', $_image('vincms-1.jpg'), 'Chào mừng bạn đến với VinCMS', NV_CURRENTTIME - 14400, NV_CURRENTTIME - 14400, NV_CURRENTTIME - 14400]);
$sth_content->execute([1, '<p>VinCMS là hệ quản trị nội dung mã nguồn mở, miễn phí, giúp bạn xây dựng website giới thiệu, tin tức và bán hàng.</p><p>VinCMS được phát triển từ NukeViet 5 và giữ cấu trúc module, block, giao diện.</p>']);

$sth_row->execute([2, 2, 'Cài đặt VinCMS trên hosting thông thường', 'Cai-dat-VinCMS-tren-hosting', 'Yêu cầu máy chủ và các bước cài đặt VinCMS.', $_image('vincms-2.jpg'), 'Cài đặt VinCMS trên hosting thông thường', NV_CURRENTTIME - 10800, NV_CURRENTTIME - 10800, NV_CURRENTTIME - 10800]);
$sth_content->execute([2, '<p>Hosting cần PHP 8.2 trở lên, MySQL 5.7.9 hoặc MariaDB 10.2.2 trở lên.</p><ol><li>Tải mã nguồn lên thư mục web.</li><li>Tạo cơ sở dữ liệu.</li><li>Mở đường dẫn /install/ và làm theo hướng dẫn.</li></ol>']);

$sth_row->execute([3, 2, 'Thiết lập bảo mật sau khi cài đặt', 'Thiet-lap-bao-mat', 'Những việc nên làm ngay sau khi cài VinCMS.', $_image('vincms-3.jpg'), 'Thiết lập bảo mật sau khi cài đặt', NV_CURRENTTIME - 7200, NV_CURRENTTIME - 7200, NV_CURRENTTIME - 7200]);
$sth_content->execute([3, '<ul><li>Cài chứng chỉ SSL và dùng HTTPS.</li><li>Bật captcha và xác thực hai bước cho quản trị.</li><li>Sao lưu mã nguồn và cơ sở dữ liệu định kỳ.</li></ul>']);

$sth_row->execute([4, 3, 'Module và giao diện trên VinCMS', 'Module-va-giao-dien-tren-VinCMS', 'VinCMS sử dụng cấu trúc module, block, giao diện của NukeViet 5.', $_image('vincms-4.jpg'), 'Module và giao diện trên VinCMS', NV_CURRENTTIME - 3600, NV_CURRENTTIME - 3600, NV_CURRENTTIME - 3600]);
$sth_content->execute([4, '<p>Bạn có thể dùng tài nguyên viết cho NukeViet 5 trên VinCMS. Hãy kiểm tra trên bản thử trước khi đưa vào website chính thức.</p>']);

$sth_row->execute([5, 1, 'Liên hệ hỗ trợ VinCMS', 'Lien-he-ho-tro-VinCMS', 'Thông tin liên hệ khi cần hỗ trợ.', $_image('vincms-5.jpg'), 'Liên hệ hỗ trợ VinCMS', NV_CURRENTTIME, NV_CURRENTTIME, NV_CURRENTTIME]);
$sth_content->execute([5, '<p>Email: support@vincms.com<br />Điện thoại: 0904999955<br />Địa chỉ: Hồ Chí Minh, Việt Nam</p>']);

// 1: tiêu điểm, 2: mới nhất
$db->query('INSERT INTO ' . $_prefix . '_group_rows (gid, id) VALUES (1, 1), (1, 2), (1, 3), (2, 1), (2, 2), (2, 3), (2, 4), (2, 5)');
