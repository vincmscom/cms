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

use NukeViet\Module\video\Shared\Videos;

define('NV_IS_FILE_ADMIN', true);

$allow_func = [
    'main',
    'content',
    'cat',
    'groups',
    'group-videos',
    'ajax'
];
if (defined('NV_IS_SPADMIN')) {
    $allow_func[] = 'setting';
}

Videos::upgrade($module_name);

$video_config = $module_config[$module_name];
$video_table = NV_PREFIXLANG . '_' . $module_data;
$video_csrf = $admin_info['admin_id'] . '_' . $module_name . '_video';
$video_admin_url = NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=' . $module_name;

// Tất cả chuyên mục theo thứ tự cây, kể cả đang tắt
$global_array_cat = [];
$result = $db->query('SELECT * FROM ' . $video_table . '_cat ORDER BY sort ASC');
while ($row = $result->fetch()) {
    $row['xtitle'] = str_repeat('&nbsp;&nbsp;&nbsp;', (int) $row['lev']) . ($row['lev'] ? '└ ' : '') . $row['title'];
    $global_array_cat[(int) $row['catid']] = $row;
}
$result->closeCursor();
unset($row);

/**
 * Kiểm tra CSRF, sai thì trả lỗi và dừng
 */
function nv_video_check_csrf(): void
{
    global $nv_Request, $nv_Lang, $video_csrf;

    if (!csrf_check($nv_Request->get_string('checkss', 'post', ''), $video_csrf)) {
        nv_video_error($nv_Lang->getGlobal('error_checkss'));
    }
}

/**
 * @param string $mess
 * @param string $input
 */
function nv_video_error(string $mess, string $input = ''): void
{
    nv_jsonOutput([
        'status' => 'error',
        'mess' => $mess,
        'input' => $input
    ]);
}

/**
 * Tạo liên kết tĩnh. Bảng video không cần duy nhất do liên kết đã có ID
 *
 * @param string $title
 * @param string $type  rows, cat, block_cat
 * @param int    $id
 * @return string
 */
function nv_video_alias(string $title, string $type, int $id = 0): string
{
    global $db, $video_table, $video_config, $site_mods, $module_name;

    $alias = change_alias($title);
    !empty($video_config['alias_lower']) && $alias = strtolower($alias);
    $alias = trim(nv_substr($alias, 0, 230), '-');
    if ($alias === '') {
        return '';
    }
    if ($type == 'rows') {
        return $alias;
    }

    $key = $type == 'cat' ? 'catid' : 'bid';
    if ($type == 'cat') {
        // Tránh trùng với các trang chức năng và dạng phân trang
        $reserved = array_merge(['main', 'viewcat', 'detail', 'groups', 'rss', 'sitemap', 'saved'], array_values($site_mods[$module_name]['alias'] ?? []));
        if (in_array(strtolower($alias), array_map('strtolower', $reserved), true) or preg_match('/^page\-[0-9]+$/i', $alias)) {
            $alias = 'cat-' . $alias;
        }
    }

    $stmt = $db->prepare('SELECT COUNT(*) FROM ' . $video_table . '_' . $type . ' WHERE alias = :alias AND ' . $key . ' != :id');
    $base = $alias;
    $i = 1;
    do {
        $stmt->bindValue(':alias', $alias, PDO::PARAM_STR);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $exists = (bool) $stmt->fetchColumn();
        $stmt->closeCursor();
        $exists && $alias = $base . '-' . (++$i);
    } while ($exists);

    return $alias;
}

/**
 * Sắp xếp lại thứ tự và cấp của chuyên mục
 *
 * @param int $parentid
 * @param int $order
 * @param int $lev
 * @return int
 */
function nv_video_fix_cat(int $parentid = 0, int $order = 0, int $lev = 0): int
{
    global $db, $video_table;

    $catids = $db->query('SELECT catid FROM ' . $video_table . '_cat WHERE parentid = ' . $parentid . ' ORDER BY weight ASC, catid ASC')->fetchAll(PDO::FETCH_COLUMN);
    $weight = 0;
    foreach ($catids as $catid) {
        ++$weight;
        ++$order;
        $db->query('UPDATE ' . $video_table . '_cat SET weight = ' . $weight . ', sort = ' . $order . ', lev = ' . $lev . ' WHERE catid = ' . (int) $catid);
        $order = nv_video_fix_cat((int) $catid, $order, $lev + 1);
    }

    return $order;
}

/**
 * Chuyên mục và toàn bộ con cháu
 *
 * @param int $catid
 * @return array
 */
function nv_video_cat_tree(int $catid): array
{
    global $global_array_cat;

    $tree = [$catid];
    foreach ($global_array_cat as $id => $cat) {
        // Mảng theo thứ tự cây nên cha luôn đứng trước con
        in_array((int) $cat['parentid'], $tree, true) && $tree[] = $id;
    }

    return $tree;
}

/**
 * Đánh lại thứ tự video trong nhóm tin
 *
 * @param int $bid
 * @param int $move   ID video cần đổi vị trí
 * @param int $newpos
 */
function nv_video_fix_block(int $bid, int $move = 0, int $newpos = 0): void
{
    global $db, $video_table;

    $ids = array_map('intval', $db->query('SELECT id FROM ' . $video_table . '_block WHERE bid = ' . $bid . ' ORDER BY weight ASC, id DESC')->fetchAll(PDO::FETCH_COLUMN));
    $ids = nv_video_reorder($ids, $move, $newpos);
    foreach ($ids as $weight => $id) {
        $db->query('UPDATE ' . $video_table . '_block SET weight = ' . ($weight + 1) . ' WHERE bid = ' . $bid . ' AND id = ' . $id);
    }
}

/**
 * Đưa một phần tử tới vị trí mới (đếm từ 1)
 *
 * @param array $ids
 * @param int   $move
 * @param int   $newpos
 * @return array
 */
function nv_video_reorder(array $ids, int $move, int $newpos): array
{
    if ($move and $newpos > 0 and in_array($move, $ids, true)) {
        $ids = array_values(array_diff($ids, [$move]));
        array_splice($ids, $newpos - 1, 0, [$move]);
    }

    return $ids;
}

/**
 * Thêm video vào nhóm tin, video mới nằm đầu nhóm
 *
 * @param int   $bid
 * @param array $ids
 */
function nv_video_add_block(int $bid, array $ids): void
{
    global $db, $video_table;

    foreach (array_reverse($ids) as $id) {
        $db->query('UPDATE ' . $video_table . '_block SET weight = weight + 1 WHERE bid = ' . $bid);
        $db->query('INSERT IGNORE INTO ' . $video_table . '_block (bid, id, weight) VALUES (' . $bid . ', ' . (int) $id . ', 1)');
    }
    nv_video_fix_block($bid);
}

/**
 * Xóa video cùng bình luận và liên kết nhóm tin. Tệp trên hosting được giữ lại
 *
 * @param array $ids
 */
function nv_video_delete(array $ids): void
{
    global $db, $video_table, $module_name;

    foreach ($ids as $id) {
        $id = (int) $id;
        $bids = $db->query('SELECT bid FROM ' . $video_table . '_block WHERE id = ' . $id)->fetchAll(PDO::FETCH_COLUMN);
        $db->query('DELETE FROM ' . $video_table . '_block WHERE id = ' . $id);
        $db->query('DELETE FROM ' . $video_table . "_user WHERE id = " . $id . " AND type != 'sub'");
        $db->query('DELETE FROM ' . $video_table . '_rows WHERE id = ' . $id);
        $db->query('DELETE FROM ' . NV_PREFIXLANG . '_comment WHERE module = ' . $db->quote($module_name) . ' AND id = ' . $id);
        foreach ($bids as $bid) {
            nv_video_fix_block((int) $bid);
        }
    }
}

/**
 * Đường dẫn ảnh từ trình quản lý file => đường dẫn lưu CSDL, không hợp lệ trả về rỗng
 *
 * @param string $path
 * @return string
 */
function nv_video_upload_path(string $path): string
{
    global $module_upload;

    $prefix = NV_BASE_SITEURL . NV_UPLOADS_DIR . '/' . $module_upload . '/';
    if ($path === '' or !str_starts_with($path, $prefix) or !nv_is_file($path, NV_UPLOADS_DIR . '/' . $module_upload . '/')) {
        return '';
    }

    return substr($path, strlen($prefix));
}

/**
 * Tạo ảnh nhỏ rộng 640px dùng cho danh sách
 *
 * @param string $image Đường dẫn tính từ thư mục uploads của module
 */
function nv_video_make_thumb(string $image): void
{
    global $module_upload;

    $src = NV_UPLOADS_REAL_DIR . '/' . $module_upload . '/' . $image;
    $dest = NV_ROOTDIR . '/' . NV_FILES_DIR . '/' . $module_upload . '/' . $image;
    $size = is_file($src) ? @getimagesize($src) : false;
    // Đã có ảnh nhỏ đủ rộng thì giữ nguyên
    $exists = is_file($dest) ? @getimagesize($dest) : false;
    if (empty($size) or !in_array($size[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true) or (!empty($exists) and $exists[0] >= min(640, $size[0]))) {
        return;
    }
    if ($size[0] <= 640) {
        // Ảnh gốc đã nhỏ, bỏ ảnh thu nhỏ quá bé của hệ thống để dùng ảnh gốc
        !empty($exists) && @copy($src, $dest);

        return;
    }
    if (!is_dir(dirname($dest)) and !@mkdir(dirname($dest), 0755, true)) {
        return;
    }
    $im = @imagecreatefromstring((string) file_get_contents($src));
    if ($im) {
        nv_video_write_image($im, $dest, $size[2], 640);
    }
}

/**
 * Ghi ảnh ra tệp, thu nhỏ nếu rộng quá mức
 *
 * @param GdImage $im
 * @param string  $dest
 * @param int     $type
 * @param int     $max_width
 * @return bool
 */
function nv_video_write_image(GdImage $im, string $dest, int $type, int $max_width): bool
{
    if (imagesx($im) > $max_width) {
        imagepalettetotruecolor($im);
        $new = imagescale($im, $max_width, -1, IMG_BICUBIC);
        $new && $im = $new;
    }
    if ($type == IMAGETYPE_PNG) {
        imagesavealpha($im, true);

        return imagepng($im, $dest, 6);
    }
    if ($type == IMAGETYPE_WEBP) {
        return imagewebp($im, $dest, 82);
    }

    return imagejpeg($im, $dest, 85);
}

/**
 * Lưu dữ liệu ảnh (chụp từ video hoặc tải từ nền tảng) thành ảnh JPG mới
 *
 * @param string $binary
 * @param string $alias
 * @return string Đường dẫn tính từ thư mục uploads của module, lỗi trả về rỗng
 */
function nv_video_save_image(string $binary, string $alias): string
{
    global $module_upload;

    if ($binary === '' or strlen($binary) > 8388608) {
        return '';
    }
    $size = @getimagesizefromstring($binary);
    if (empty($size) or $size[0] < 100 or $size[1] < 60 or $size[0] * $size[1] > 25000000) {
        return '';
    }
    // Luôn vẽ lại bằng GD nên không giữ dữ liệu lạ kèm trong ảnh
    $im = @imagecreatefromstring($binary);
    if (!$im) {
        return '';
    }
    $dir = NV_UPLOADS_REAL_DIR . '/' . $module_upload . '/thumbs';
    if (!is_dir($dir) and !@mkdir($dir, 0755, true)) {
        return '';
    }
    $name = 'thumbs/' . (nv_substr($alias, 0, 80) ?: 'video') . '-' . bin2hex(random_bytes(4)) . '.jpg';
    if (!@nv_video_write_image($im, NV_UPLOADS_REAL_DIR . '/' . $module_upload . '/' . $name, IMAGETYPE_JPEG, 1280)) {
        return '';
    }

    return $name;
}

/**
 * Gửi yêu cầu GET, không tự chuyển hướng
 *
 * @param string $url
 * @param int    $limit Dung lượng tối đa
 * @return array [mã HTTP, nội dung, liên kết chuyển hướng]
 */
function nv_video_http(string $url, int $limit = 1048576): array
{
    global $global_config;

    try {
        $http = new NukeViet\Http\Http($global_config, NV_TEMP_DIR);
        $res = $http->get($url, [
            'timeout' => 8,
            'redirection' => 0,
            'limit_response_size' => $limit,
            'user-agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Safari/537.36'
        ]);
    } catch (Throwable) {
        return [0, '', ''];
    }
    if (!is_array($res)) {
        return [0, '', ''];
    }
    $location = $res['headers']['location'] ?? '';

    return [(int) ($res['response']['code'] ?? 0), (string) ($res['body'] ?? ''), is_array($location) ? (string) end($location) : (string) $location];
}

/**
 * Phân tích liên kết, tự mở liên kết rút gọn để lấy mã video
 *
 * @param string $input
 * @return array|null
 */
function nv_video_resolve(string $input): ?array
{
    $info = Videos::parseUrl($input);
    if (empty($info) or !$info['short']) {
        return $info;
    }
    $url = $info['url'];
    for ($i = 0; $i < 4; ++$i) {
        [, , $location] = nv_video_http($url, 65536);
        if ($location === '') {
            break;
        }
        // Chỉ đi tiếp khi vẫn là liên kết của nền tảng được hỗ trợ
        $next = Videos::parseUrl($location);
        if (empty($next) or $next['source'] !== $info['source']) {
            break;
        }
        if (!$next['short']) {
            $info['ratio'] === '9x16' && $next['ratio'] = '9x16';

            return $next;
        }
        $url = $next['url'];
    }
    $info['unresolved'] = true;

    return $info;
}

/**
 * Lấy tiêu đề và ảnh đại diện qua oEmbed. Facebook yêu cầu mã ứng dụng nên không hỗ trợ
 *
 * @param array $info
 * @return array [title, thumbnail]
 */
function nv_video_oembed(array $info): array
{
    if ($info['source'] == 'youtube') {
        $url = 'https://www.youtube.com/oembed?format=json&url=' . rawurlencode($info['url']);
    } elseif ($info['source'] == 'tiktok') {
        $url = 'https://www.tiktok.com/oembed?url=' . rawurlencode($info['url']);
    } else {
        return ['', ''];
    }
    [$code, $body] = nv_video_http($url);
    $data = $code == 200 ? json_decode($body, true) : null;
    if (!is_array($data)) {
        return ['', ''];
    }

    return [
        is_string($data['title'] ?? null) ? trim($data['title']) : '',
        is_string($data['thumbnail_url'] ?? null) ? $data['thumbnail_url'] : ''
    ];
}

/**
 * Tải ảnh đại diện của video YouTube, TikTok về hosting
 *
 * @param array  $info
 * @param string $alias
 * @return string
 */
function nv_video_remote_image(array $info, string $alias): string
{
    $urls = [];
    if ($info['source'] == 'youtube') {
        $urls[] = 'https://i.ytimg.com/vi/' . $info['id'] . '/maxresdefault.jpg';
        $urls[] = 'https://i.ytimg.com/vi/' . $info['id'] . '/hqdefault.jpg';
    } else {
        [, $thumb] = nv_video_oembed($info);
        $host = strtolower((string) parse_url($thumb, PHP_URL_HOST));
        if (str_starts_with($thumb, 'https://') and preg_match('/(^|\.)(tiktokcdn(\-[a-z]+)?\.com|ibyteimg\.com|tiktok\.com)$/', $host)) {
            $urls[] = $thumb;
        }
    }
    foreach ($urls as $url) {
        [$code, $body] = nv_video_http($url, 8388608);
        if ($code == 200 and ($image = nv_video_save_image($body, $alias)) !== '') {
            return $image;
        }
    }

    return '';
}
