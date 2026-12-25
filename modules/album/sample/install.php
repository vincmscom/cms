<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */

/**
 * Nạp dữ liệu mẫu, dùng chung cho mọi ngôn ngữ. File data_xx.php khai báo trước:
 * $sample_cats, $sample_albums, $sample_group, $sample_config, $sample_custom_title
 */
if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

$sample_table = $db_config['prefix'] . '_' . $lang . '_' . $module_data;
$sample_alias = fn (string $title) => strtolower(change_alias($title));

// Chép ảnh minh họa vào thư mục uploads và ảnh thu nhỏ vào assets của module
$sample_dir = 'mau';
foreach ([NV_UPLOADS_REAL_DIR => '', NV_ROOTDIR . '/' . NV_FILES_DIR => 'thumb/'] as $sample_base => $sample_from) {
    if (!is_dir($sample_base . '/' . $module_upload)) {
        nv_mkdir($sample_base, $module_upload);
    }
    if (!is_dir($sample_base . '/' . $module_upload . '/' . $sample_dir)) {
        nv_mkdir($sample_base . '/' . $module_upload, $sample_dir);
    }
    foreach (glob(__DIR__ . '/' . $sample_from . '*.{jpg,webp}', GLOB_BRACE) as $sample_file) {
        @copy($sample_file, $sample_base . '/' . $module_upload . '/' . $sample_dir . '/' . ($sample_from === '' ? basename($sample_file) : basename($sample_file, '.webp') . '.jpg.webp'));
    }
}
// Để trình quản lý file nhìn thấy thư mục ảnh mẫu
try {
    $stmt = $db->prepare('INSERT INTO ' . NV_UPLOAD_GLOBALTABLE . '_dir (dirname, time) VALUES (:dirname, 0)');
    $stmt->bindValue(':dirname', NV_UPLOADS_DIR . '/' . $module_upload . '/' . $sample_dir, PDO::PARAM_STR);
    $stmt->execute();
} catch (Throwable $e) {
    // Thư mục đã được khai báo
}

// Chuyên mục
$sample_catids = [];
$stmt = $db->prepare('INSERT INTO ' . $sample_table . '_cat (parentid, title, alias, description, keywords, icon, layout, weight, sort, lev, status, add_time, edit_time)
    VALUES (0, :title, :alias, :description, \'\', :icon, :layout, :weight, :sort, 0, 1, ' . NV_CURRENTTIME . ', 0)');
foreach ($sample_cats as $i => [$title, $description, $icon, $layout]) {
    $stmt->execute([
        ':title' => nv_htmlspecialchars($title),
        ':alias' => $sample_alias($title),
        ':description' => nv_htmlspecialchars($description),
        ':icon' => $icon,
        ':layout' => $layout,
        ':weight' => $i + 1,
        ':sort' => $i + 1
    ]);
    $sample_catids[$i] = (int) $db->lastInsertId();
}

// Nhóm tin
$stmt = $db->prepare('INSERT INTO ' . $sample_table . '_block_cat (title, alias, description, keywords, adddefault, weight, add_time, edit_time)
    VALUES (:title, :alias, :description, \'\', 0, 1, ' . NV_CURRENTTIME . ', 0)');
$stmt->execute([
    ':title' => nv_htmlspecialchars($sample_group[0]),
    ':alias' => $sample_alias($sample_group[0]),
    ':description' => nv_htmlspecialchars($sample_group[1])
]);
$sample_bid = (int) $db->lastInsertId();

// Album và ảnh. Thứ tự khai báo trùng với thứ tự tên file ảnh a01, a02...
$stmt_row = $db->prepare('INSERT INTO ' . $sample_table . '_rows (catid, title, alias, description, keywords, author, audio, cover_id, display, num_images, hitstotal, admin_id, status, add_time, edit_time)
    VALUES (:catid, :title, :alias, :description, \'\', :author, \'\', 0, :display, 0, :hits, :admin_id, 1, :add_time, 0)');
$stmt_image = $db->prepare('INSERT INTO ' . $sample_table . '_images (album_id, title, section, description, file, has_thumb, width, height, size, weight, admin_id, add_time)
    VALUES (:album_id, :title, :section, \'\', :file, 2, 1200, 800, :size, :weight, :admin_id, :add_time)');
$sample_admin = (int) ($GLOBALS['admin_info']['admin_id'] ?? 1);
$sample_group_weight = 0;

foreach ($sample_albums as $i => $album) {
    [$cat, $title, $description, $author, $days, $hits, $featured, $images] = $album;
    $add_time = NV_CURRENTTIME - $days * 86400 - $i * 600;
    $stmt_row->execute([
        ':catid' => $sample_catids[$cat],
        ':title' => nv_htmlspecialchars($title),
        ':alias' => $sample_alias($title),
        ':description' => nv_htmlspecialchars($description),
        ':author' => nv_htmlspecialchars($author),
        ':display' => '',
        ':hits' => $hits,
        ':admin_id' => $sample_admin,
        ':add_time' => $add_time
    ]);
    $album_id = (int) $db->lastInsertId();

    $cover_id = $num = 0;
    foreach ($images as $j => [$caption, $section]) {
        $file = sprintf('a%02d-%d.jpg', $i + 1, $j + 1);
        if (!is_file(NV_UPLOADS_REAL_DIR . '/' . $module_upload . '/' . $sample_dir . '/' . $file)) {
            continue;
        }
        $stmt_image->execute([
            ':album_id' => $album_id,
            ':title' => nv_htmlspecialchars($caption),
            ':section' => nv_htmlspecialchars($section),
            ':file' => $sample_dir . '/' . $file,
            ':size' => filesize(__DIR__ . '/' . $file),
            ':weight' => $j + 1,
            ':admin_id' => $sample_admin,
            ':add_time' => $add_time
        ]);
        $cover_id = $cover_id ?: (int) $db->lastInsertId();
        ++$num;
    }
    $db->query('UPDATE ' . $sample_table . '_rows SET cover_id = ' . $cover_id . ', num_images = ' . $num . ' WHERE id = ' . $album_id);

    if ($featured) {
        $db->query('INSERT INTO ' . $sample_table . '_block (bid, id, weight) VALUES (' . $sample_bid . ', ' . $album_id . ', ' . (++$sample_group_weight) . ')');
    }
}

// Cấu hình và tên hiển thị của module
$stmt = $db->prepare('UPDATE ' . $sample_table . '_config SET config_value = :value WHERE config_name = :name');
foreach ($sample_config as $name => $value) {
    $stmt->execute([':name' => $name, ':value' => nv_htmlspecialchars($value)]);
}

$stmt = $db->prepare('UPDATE ' . $db_config['prefix'] . '_' . $lang . '_modules SET custom_title = :custom_title WHERE title = :title');
$stmt->execute([':custom_title' => nv_htmlspecialchars($sample_custom_title), ':title' => $module_name]);
