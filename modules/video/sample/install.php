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
 * $sample_cats, $sample_groups, $sample_videos, $sample_config, $sample_custom_title
 */
if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

$sample_table = $db_config['prefix'] . '_' . $lang . '_' . $module_data;
$sample_alias = fn (string $title) => strtolower(change_alias($title));

// Chép video và ảnh minh họa vào thư mục uploads của module
$sample_dir = 'mau';
if (!is_dir(NV_UPLOADS_REAL_DIR . '/' . $module_upload)) {
    nv_mkdir(NV_UPLOADS_REAL_DIR, $module_upload);
}
if (!is_dir(NV_UPLOADS_REAL_DIR . '/' . $module_upload . '/' . $sample_dir)) {
    nv_mkdir(NV_UPLOADS_REAL_DIR . '/' . $module_upload, $sample_dir);
}
foreach (glob(__DIR__ . '/v*.{jpg,mp4}', GLOB_BRACE) as $sample_file) {
    @copy($sample_file, NV_UPLOADS_REAL_DIR . '/' . $module_upload . '/' . $sample_dir . '/' . basename($sample_file));
}
// Để trình quản lý file nhìn thấy thư mục mẫu
try {
    $stmt = $db->prepare('INSERT INTO ' . NV_UPLOAD_GLOBALTABLE . '_dir (dirname, time) VALUES (:dirname, 0)');
    $stmt->execute([':dirname' => NV_UPLOADS_DIR . '/' . $module_upload . '/' . $sample_dir]);
} catch (Throwable $e) {
    // Thư mục đã được khai báo
}

// Chuyên mục
$sample_catids = [];
$stmt = $db->prepare('INSERT INTO ' . $sample_table . '_cat (parentid, title, alias, description, weight, sort, lev, inhome, numlinks, groups_view, status, add_time)
    VALUES (0, :title, :alias, :description, :weight, :sort, 0, 1, 4, \'6\', 1, ' . NV_CURRENTTIME . ')');
foreach ($sample_cats as $i => [$title, $description]) {
    $stmt->execute([
        ':title' => nv_htmlspecialchars($title),
        ':alias' => $sample_alias($title),
        ':description' => nv_htmlspecialchars($description),
        ':weight' => $i + 1,
        ':sort' => $i + 1
    ]);
    $sample_catids[$i] = (int) $db->lastInsertId();
}

// Nhóm tin
$sample_bids = $sample_weights = [];
$stmt = $db->prepare('INSERT INTO ' . $sample_table . '_block_cat (title, alias, description, weight, add_time) VALUES (:title, :alias, :description, :weight, ' . NV_CURRENTTIME . ')');
foreach ($sample_groups as $i => [$title, $description]) {
    $stmt->execute([
        ':title' => nv_htmlspecialchars($title),
        ':alias' => $sample_alias($title),
        ':description' => nv_htmlspecialchars($description),
        ':weight' => $i + 1
    ]);
    $sample_bids[$i] = (int) $db->lastInsertId();
    $sample_weights[$i] = 0;
}

// Video. Nguồn là tên tệp trong thư mục sample (v01) hoặc mã video YouTube.
// Ảnh đại diện của video YouTube do trình duyệt lấy thẳng từ YouTube, không tải về khi cài đặt
$stmt = $db->prepare('INSERT INTO ' . $sample_table . '_rows (catid, admin_id, title, alias, source, source_id, source_url, filepath, ratio, duration, image, hometext, bodyhtml, keywords, allowed_comm, hitstotal, status, publtime, add_time)
    VALUES (:catid, :admin_id, :title, :alias, :source, :source_id, :source_url, :filepath, :ratio, :duration, :image, :hometext, \'\', :keywords, \'4\', 0, 1, :publtime, :add_time)');
foreach ($sample_videos as $i => [$cat, $source, $title, $hometext, $duration, $ratio, $sample_in]) {
    $is_file = (bool) preg_match('/^v[0-9]{2}$/', $source);
    $time = NV_CURRENTTIME - $i * 5400 - 60;
    $stmt->execute([
        ':catid' => $sample_catids[$cat],
        ':admin_id' => (int) ($GLOBALS['admin_info']['admin_id'] ?? 1),
        ':title' => nv_htmlspecialchars($title),
        ':alias' => $sample_alias($title),
        ':source' => $is_file ? 'upload' : 'youtube',
        ':source_id' => $is_file ? '' : $source,
        ':source_url' => $is_file ? '' : 'https://www.youtube.com/' . ($ratio == '9x16' ? 'shorts/' : 'watch?v=') . $source,
        ':filepath' => $is_file ? $sample_dir . '/' . $source . '.mp4' : '',
        ':ratio' => $ratio,
        ':duration' => $duration,
        ':image' => $is_file ? $sample_dir . '/' . $source . '.jpg' : '',
        ':hometext' => nv_htmlspecialchars($hometext),
        ':keywords' => nv_htmlspecialchars($sample_cats[$cat][2] ?? ''),
        ':publtime' => $time,
        ':add_time' => $time
    ]);
    $video_id = (int) $db->lastInsertId();
    foreach ($sample_in as $g) {
        $db->query('INSERT INTO ' . $sample_table . '_block (bid, id, weight) VALUES (' . $sample_bids[$g] . ', ' . $video_id . ', ' . (++$sample_weights[$g]) . ')');
    }
}

// Cấu hình và tên hiển thị của module
$sample_config['home_group'] = (string) ($sample_bids[0] ?? 0);
$stmt = $db->prepare('UPDATE ' . NV_CONFIG_GLOBALTABLE . ' SET config_value = :value WHERE lang = :lang AND module = :module AND config_name = :name');
foreach ($sample_config as $name => $value) {
    $stmt->execute([':value' => $value, ':lang' => $lang, ':module' => $module_name, ':name' => $name]);
}
$stmt = $db->prepare('UPDATE ' . $db_config['prefix'] . '_' . $lang . '_modules SET custom_title = :custom_title WHERE title = :title');
$stmt->execute([':custom_title' => nv_htmlspecialchars($sample_custom_title), ':title' => $module_name]);
