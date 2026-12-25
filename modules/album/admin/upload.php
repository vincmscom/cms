<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */

if (!defined('NV_IS_FILE_ADMIN')) {
    exit('Stop!!!');
}

use NukeViet\Files\Image;
use NukeViet\Files\Upload;
use NukeViet\Module\album\Shared\Albums;

// Dùng chung token với trang đăng album. Mỗi lần gọi trả về token mới để đăng nhiều ảnh lâu hơn một giờ không bị hết hạn
$_csrf_key = $admin_info['admin_id'] . '_' . $module_name . '_content';
nv_album_check_token($_csrf_key);

$act = $nv_Request->get_title('act', 'post', '');

// Quản trị chỉ thao tác được ảnh đã thuộc album hoặc ảnh chính mình vừa tải lên
if ($act == 'title' or $act == 'delete') {
    $id = $nv_Request->get_absint('id', 'post', 0);
    $image = $db->query('SELECT * FROM ' . NV_ALBUM_TABLE . '_images WHERE id = ' . $id . ' AND (album_id > 0 OR admin_id = ' . (int) $admin_info['admin_id'] . ')')->fetch();
    if (empty($image)) {
        nv_album_json('error', $nv_Lang->getModule('error_no_image'));
    }

    if ($act == 'title') {
        // Lưu chú thích, phân mục hoặc mô tả của ảnh
        $field = $nv_Request->get_title('field', 'post', '');
        if (!in_array($field, ['title', 'section', 'description'], true)) {
            nv_album_json('error', 'Wrong field');
        }
        $value = $field == 'description' ? $nv_Request->get_textarea('value', '', 'br', 1) : $nv_Request->get_title('value', 'post', '', $field == 'title' ? 250 : 100);
        $stmt = $db->prepare('UPDATE ' . NV_ALBUM_TABLE . '_images SET ' . $field . ' = :value WHERE id = ' . $id);
        $stmt->bindValue(':value', $value, PDO::PARAM_STR);
        $stmt->execute();
    } else {
        $album_id = (int) $image['album_id'];
        if ($album_id > 0) {
            // Album đã lưu phải còn ít nhất một ảnh
            $num = (int) $db->query('SELECT COUNT(*) FROM ' . NV_ALBUM_TABLE . '_images WHERE album_id = ' . $album_id)->fetchColumn();
            if ($num < 2) {
                nv_album_json('error', $nv_Lang->getModule('error_last_image'));
            }
        }
        $db->query('DELETE FROM ' . NV_ALBUM_TABLE . '_images WHERE id = ' . $id);
        nv_album_delete_files([$image]);
        if ($album_id > 0) {
            $first = (int) $db->query('SELECT id FROM ' . NV_ALBUM_TABLE . '_images WHERE album_id = ' . $album_id . ' ORDER BY weight ASC, id ASC LIMIT 1')->fetchColumn();
            $db->query('UPDATE ' . NV_ALBUM_TABLE . '_rows SET num_images = ' . ($num - 1) . ', cover_id = IF(cover_id = ' . $id . ', ' . $first . ', cover_id) WHERE id = ' . $album_id);
        }
    }

    $nv_Cache->delMod($module_name);
    nv_album_json('OK', '', ['checkss' => csrf_create($_csrf_key)]);
}

if (!empty($global_config['over_capacity']) and !defined('NV_IS_GODADMIN')) {
    nv_album_json('error', $nv_Lang->getGlobal('error_upload_over_capacity1'));
}
if (empty($_FILES['image']) or !is_string($_FILES['image']['tmp_name'] ?? null) or !is_uploaded_file($_FILES['image']['tmp_name'])) {
    nv_album_json('error', $nv_Lang->getModule('error_upload'));
}

// Dọn ảnh tải lên quá một ngày mà không lưu vào album nào
$orphans = $db->query('SELECT id, file FROM ' . NV_ALBUM_TABLE . '_images WHERE album_id = 0 AND add_time < ' . (NV_CURRENTTIME - 86400) . ' LIMIT 50')->fetchAll();
if (!empty($orphans)) {
    $db->query('DELETE FROM ' . NV_ALBUM_TABLE . '_images WHERE album_id = 0 AND id IN (' . implode(',', array_column($orphans, 'id')) . ')');
    nv_album_delete_files($orphans);
}

// Kiểm tra định dạng thật và bộ nhớ cần để xử lý trước khi giao cho lớp Upload
$types = [IMAGETYPE_JPEG => ['jpg', 'jpeg'], IMAGETYPE_PNG => ['png'], IMAGETYPE_WEBP => ['webp'], IMAGETYPE_GIF => ['gif']];
$info = @getimagesize($_FILES['image']['tmp_name']);
$ext = strtolower(pathinfo((string) $_FILES['image']['name'], PATHINFO_EXTENSION));
if (empty($info) or !isset($types[$info[2]]) or !in_array($ext, $types[$info[2]], true)) {
    nv_album_json('error', $nv_Lang->getModule('error_type'));
}
$memory_limit = nv_converttoBytes((string) ini_get('memory_limit'));
if ($memory_limit > 0 and $info[0] * $info[1] * 5 * 1.8 > $memory_limit - memory_get_usage()) {
    nv_album_json('error', $nv_Lang->getModule('error_too_big', $info[0] . 'x' . $info[1]));
}

// Mỗi tháng một thư mục
$folder = date('Y_m', NV_CURRENTTIME);
$upload_dir = NV_UPLOADS_REAL_DIR . '/' . $module_upload;
$thumb_dir = NV_ROOTDIR . '/' . NV_FILES_DIR . '/' . $module_upload;
if (!is_dir($upload_dir)) {
    nv_mkdir(NV_UPLOADS_REAL_DIR, $module_upload);
}
if (!is_dir($upload_dir . '/' . $folder)) {
    $mk = nv_mkdir($upload_dir, $folder);
    if (!empty($mk[0])) {
        try {
            $stmt = $db->prepare('INSERT INTO ' . NV_UPLOAD_GLOBALTABLE . '_dir (dirname, time) VALUES (:dirname, 0)');
            $stmt->bindValue(':dirname', NV_UPLOADS_DIR . '/' . $module_upload . '/' . $folder, PDO::PARAM_STR);
            $stmt->execute();
        } catch (Throwable $e) {
            // Trình quản lý file đã có thư mục này
        }
    }
}
if (!is_dir($thumb_dir)) {
    nv_mkdir(NV_ROOTDIR . '/' . NV_FILES_DIR, $module_upload);
}
if (!is_dir($thumb_dir . '/' . $folder)) {
    nv_mkdir($thumb_dir, $folder);
}

$upload = new Upload(['images'], $global_config['forbid_extensions'], $global_config['forbid_mimes'], NV_UPLOAD_MAX_FILESIZE);
$upload->setLanguage(\NukeViet\Core\Language::$lang_global);
$uploaded = $upload->save_file($_FILES['image'], $upload_dir . '/' . $folder, false, true);
if (!empty($uploaded['error'])) {
    nv_album_json('error', $uploaded['error']);
}

$name = $uploaded['basename'];
$path = $upload_dir . '/' . $folder . '/' . $name;
[$width, $height] = getimagesize($path);
$quality = (int) $album_config['quality'];
$max_size = (int) $album_config['max_size'];

// Giữ lại ảnh gốc để khách tải bản chất lượng cao
$original = [0, 0, 0];
if (!empty($album_config['keep_original']) and max($width, $height) > $max_size) {
    $original_dir = $upload_dir . '/' . $folder . '/goc';
    is_dir($original_dir) || nv_mkdir($upload_dir . '/' . $folder, 'goc');
    if (@copy($path, $original_dir . '/' . $name)) {
        $original = [(int) $width, (int) $height, (int) filesize($path)];
    }
}

// Thu nhỏ ảnh gốc quá lớn. Ảnh GIF giữ nguyên để không mất hiệu ứng động
if ($max_size > 0 and $info[2] != IMAGETYPE_GIF and max($width, $height) > $max_size) {
    $resize = new Image($path);
    $resize->resizeXY($max_size, $max_size);
    $resize->save($upload_dir . '/' . $folder, $name, $quality);
    $resize->close();
    clearstatcache();
    [$width, $height] = getimagesize($path);
}

// Ảnh thu nhỏ, ưu tiên WebP vì nhẹ hơn JPG và PNG
$has_thumb = 0;
$thumb_size = (int) $album_config['thumb_size'];
$thumb_path = $thumb_dir . '/' . $folder . '/' . $name;
if (max($width, $height) > $thumb_size and is_dir($thumb_dir . '/' . $folder)) {
    if (nv_album_webp_thumb($path, $thumb_path . '.webp', $width, $height, $thumb_size)) {
        $has_thumb = 2;
    } else {
        $resize = new Image($path);
        $resize->resizeXY($thumb_size, $thumb_size);
        $resize->save($thumb_dir . '/' . $folder, $name, $quality);
        $resize->close();
        $has_thumb = is_file($thumb_path) ? 1 : 0;
    }
}

$file = $folder . '/' . $name;
$section = $nv_Request->get_title('section', 'post', '', 100);
$stmt = $db->prepare('INSERT INTO ' . NV_ALBUM_TABLE . '_images
    (album_id, title, section, file, has_thumb, width, height, size, orig_width, orig_height, orig_size, weight, admin_id, add_time)
    VALUES (0, :title, :section, :file, ' . $has_thumb . ', ' . (int) $width . ', ' . (int) $height . ', ' . (int) filesize($path) . ', ' . implode(', ', $original) . ', 0, ' . (int) $admin_info['admin_id'] . ', ' . NV_CURRENTTIME . ')');
$stmt->bindValue(':title', '', PDO::PARAM_STR);
$stmt->bindValue(':section', $section, PDO::PARAM_STR);
$stmt->bindValue(':file', $file, PDO::PARAM_STR);
$stmt->execute();

nv_album_json('OK', '', [
    'checkss' => csrf_create($_csrf_key),
    'image' => [
        'id' => (int) $db->lastInsertId(),
        'thumb' => Albums::imageUrls($module_name, $file, $has_thumb)['thumb'],
        'section' => nv_unhtmlspecialchars($section)
    ]
]);
