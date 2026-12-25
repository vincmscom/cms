<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */

if (!defined('NV_ADMIN') or !defined('NV_MAINFILE') or !defined('NV_IS_MODADMIN')) {
    exit('Stop!!!');
}

use NukeViet\Module\album\Shared\Albums;

define('NV_IS_FILE_ADMIN', true);

$allow_func = ['main', 'content', 'upload', 'alias', 'cat', 'groups', 'block'];
if (defined('NV_IS_SPADMIN')) {
    $allow_func[] = 'config';
}

$album_config = Albums::config($module_name);

// Tiền tố bảng dữ liệu
define('NV_ALBUM_TABLE', NV_PREFIXLANG . '_' . $module_data);

/**
 * Trả kết quả JSON rồi kết thúc
 */
function nv_album_json(string $status, string $mess = '', array $more = []): void
{
    nv_jsonOutput(array_merge([
        'status' => $status,
        'mess' => $mess
    ], $more));
}

/**
 * Dừng nếu token không hợp lệ
 */
function nv_album_check_token(string $key): void
{
    global $nv_Request, $nv_Lang;

    if (!csrf_check($nv_Request->get_string('checkss', 'post'), $key)) {
        nv_album_json('error', $nv_Lang->getGlobal('error_checkss'));
    }
}

/**
 * Liên kết trong quản trị, chưa escape
 */
function nv_album_admin_url(string $op = '', string $query = ''): string
{
    global $module_name;

    return NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=' . $module_name . ($op ? '&' . NV_OP_VARIABLE . '=' . $op : '') . $query;
}

/**
 * Tạo liên kết tĩnh không trùng
 *
 * @param string $type cat|group|album
 */
function nv_album_alias(string $title, string $type, int $id): string
{
    global $db, $album_config, $module_info;

    $alias = change_alias($title);
    if (!empty($album_config['alias_lower'])) {
        $alias = strtolower($alias);
    }
    $alias = trim(nv_substr($alias, 0, 230), '-');
    if ($alias === '') {
        $alias = $type . '-' . NV_CURRENTTIME;
    }

    // Album có ID trong liên kết nên được phép trùng
    if ($type == 'album') {
        return $alias;
    }

    [$table, $key] = $type == 'cat' ? ['_cat', 'catid'] : ['_block_cat', 'bid'];

    // Liên kết chuyên mục không được trùng tên các trang của module
    $reserved = [];
    if ($type == 'cat') {
        $reserved = array_merge(['main', 'viewcat', 'detail', 'groups', 'sitemap'], array_values($module_info['alias'] ?? []));
    }

    $stmt = $db->prepare('SELECT COUNT(*) FROM ' . NV_ALBUM_TABLE . $table . ' WHERE alias = :alias AND ' . $key . ' != :id');
    $base = $alias;
    $i = 1;
    while (true) {
        // Chuyên mục có liên kết dạng page-1 sẽ bị hiểu nhầm là số trang
        if (!in_array(strtolower($alias), $reserved, true) and !($type == 'cat' and preg_match('/^page\-[0-9]+$/i', $alias))) {
            $stmt->bindValue(':alias', $alias, PDO::PARAM_STR);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $exists = $stmt->fetchColumn();
            $stmt->closeCursor();
            if (!$exists) {
                return $alias;
            }
        }
        ++$i;
        $alias = $base . '-' . $i;
    }
}

/**
 * Tính lại thứ tự và cấp của cây chuyên mục
 */
function nv_album_fix_cat(int $parentid = 0, int $sort = 0, int $lev = 0): int
{
    global $db;

    $ids = $db->query('SELECT catid FROM ' . NV_ALBUM_TABLE . '_cat WHERE parentid = ' . $parentid . ' ORDER BY weight ASC, catid ASC')->fetchAll(PDO::FETCH_COLUMN);
    $weight = 0;
    foreach ($ids as $catid) {
        ++$weight;
        ++$sort;
        $db->query('UPDATE ' . NV_ALBUM_TABLE . '_cat SET weight = ' . $weight . ', sort = ' . $sort . ', lev = ' . $lev . ' WHERE catid = ' . (int) $catid);
        $sort = nv_album_fix_cat((int) $catid, $sort, $lev + 1);
    }

    return $sort;
}

/**
 * Đánh lại thứ tự liên tục từ 1. Nếu có $move_id thì chuyển dòng đó tới vị trí $new_weight
 *
 * @param string $table Hậu tố bảng
 * @param string $key Cột ID
 * @param string $where Điều kiện, chỉ chứa giá trị đã ép kiểu số
 */
function nv_album_fix_weight(string $table, string $key, string $where = '1', int $move_id = 0, int $new_weight = 0): void
{
    global $db;

    $ids = array_map('intval', $db->query('SELECT ' . $key . ' FROM ' . NV_ALBUM_TABLE . $table . ' WHERE ' . $where . ' ORDER BY weight ASC, ' . $key . ' ASC')->fetchAll(PDO::FETCH_COLUMN));
    if ($move_id > 0 and in_array($move_id, $ids, true)) {
        $ids = array_values(array_diff($ids, [$move_id]));
        array_splice($ids, max(0, $new_weight - 1), 0, [$move_id]);
    }
    foreach ($ids as $i => $id) {
        $db->query('UPDATE ' . NV_ALBUM_TABLE . $table . ' SET weight = ' . ($i + 1) . ' WHERE ' . $key . ' = ' . $id . ' AND ' . $where);
    }
}

/**
 * Toàn bộ chuyên mục theo cây, kể cả chuyên mục đang ẩn. xtitle là tiêu đề thụt theo cấp
 */
function nv_album_all_cats(): array
{
    global $db;

    $cats = [];
    $result = $db->query('SELECT * FROM ' . NV_ALBUM_TABLE . '_cat ORDER BY sort ASC');
    while ($row = $result->fetch()) {
        $row['xtitle'] = str_repeat('&nbsp;&nbsp;&nbsp;&nbsp;', (int) $row['lev']) . $row['title'];
        $cats[(int) $row['catid']] = $row;
    }

    return $cats;
}

/**
 * Xóa tệp ảnh gốc và ảnh thu nhỏ trên máy chủ
 */
function nv_album_delete_files(array $images): void
{
    global $module_upload;

    foreach ($images as $image) {
        $upload_dir = NV_UPLOADS_REAL_DIR . '/' . $module_upload . '/';
        $thumb = NV_ROOTDIR . '/' . NV_FILES_DIR . '/' . $module_upload . '/' . $image['file'];
        foreach ([$upload_dir . $image['file'], $upload_dir . Albums::originalFile($image['file']), $thumb, $thumb . '.webp'] as $path) {
            if (is_file($path)) {
                nv_deletefile($path);
            }
        }
    }
}

/**
 * Tạo ảnh thu nhỏ WebP. Trả về false nếu máy chủ không hỗ trợ
 */
function nv_album_webp_thumb(string $source, string $target, int $width, int $height, int $size): bool
{
    if (!function_exists('imagewebp')) {
        return false;
    }
    $image = @imagecreatefromstring((string) file_get_contents($source));
    if (!$image) {
        return false;
    }
    $ratio = $size / max($width, $height);
    $w = max(1, (int) round($width * $ratio));
    $h = max(1, (int) round($height * $ratio));
    $thumb = imagecreatetruecolor($w, $h);
    imagealphablending($thumb, false);
    imagesavealpha($thumb, true);
    imagecopyresampled($thumb, $image, 0, 0, 0, 0, $w, $h, $width, $height);

    return @imagewebp($thumb, $target, 80) and filesize($target) > 0;
}

/**
 * Xóa album cùng toàn bộ ảnh
 */
function nv_album_delete(int $id): void
{
    global $db;

    $images = $db->query('SELECT file FROM ' . NV_ALBUM_TABLE . '_images WHERE album_id = ' . $id)->fetchAll();
    $bids = $db->query('SELECT bid FROM ' . NV_ALBUM_TABLE . '_block WHERE id = ' . $id)->fetchAll(PDO::FETCH_COLUMN);
    $db->query('DELETE FROM ' . NV_ALBUM_TABLE . '_rows WHERE id = ' . $id);
    $db->query('DELETE FROM ' . NV_ALBUM_TABLE . '_images WHERE album_id = ' . $id);
    $db->query('DELETE FROM ' . NV_ALBUM_TABLE . '_block WHERE id = ' . $id);
    foreach ($bids as $bid) {
        nv_album_fix_weight('_block', 'id', 'bid = ' . (int) $bid);
    }
    nv_album_delete_files($images);
}

/**
 * Địa chỉ nhạc nền: chỉ nhận tệp âm thanh trên site hoặc liên kết https
 */
function nv_album_audio(string $url): string
{
    return preg_match('#^(https://|/)[^\s"\'<>]+\.(mp3|ogg|m4a|wav)$#i', $url) ? $url : '';
}

/**
 * Khởi tạo Smarty cho trang quản trị
 */
function nv_album_tpl(string $file): \NukeViet\Template\NVSmarty
{
    global $nv_Lang, $module_name, $op, $csrf_key;

    $tpl = new \NukeViet\Template\NVSmarty();
    $tpl->registerPlugin('modifier', 'dnumber', 'nv_number_format');
    $tpl->registerPlugin('modifier', 'ddate', fn ($time) => nv_date_format(1, (int) $time));
    $tpl->setTemplateDir(get_module_tpl_dir($file));
    $tpl->assign('LANG', $nv_Lang);
    $tpl->assign('MODULE_NAME', $module_name);
    $tpl->assign('OP', $op);
    $tpl->assign('BASE_URL', nv_htmlspecialchars(nv_album_admin_url()));
    $tpl->assign('CHECKSS', csrf_create($csrf_key));

    return $tpl;
}
