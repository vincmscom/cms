<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */

if (!defined('NV_IS_MOD_ALBUM')) {
    exit('Stop!!!');
}

use NukeViet\Module\album\Shared\Albums;
use NukeViet\Module\album\Shared\ZipStream;

$stmt = $db->prepare('SELECT * FROM ' . NV_PREFIXLANG . '_' . $module_data . '_rows WHERE id = :id');
$stmt->bindValue(':id', $album_id, PDO::PARAM_INT);
$stmt->execute();
$album = $stmt->fetch();
$stmt->closeCursor();

// Album bị ẩn chỉ quản trị module xem được
if (empty($album) or !isset($global_array_cat[$album['catid']]) or (empty($album['status']) and !defined('NV_IS_MODADMIN'))) {
    nv_error404();
}

$catid = (int) $album['catid'];
$album['link'] = $page_url = Albums::albumLink($module_name, $global_array_cat, $album);

// Đổi chuyên mục hoặc liên kết tĩnh thì chuyển về địa chỉ mới
if ($array_op[0] !== $global_array_cat[$catid]['alias'] or $array_op[1] !== $album['alias'] . '-' . $album['id']) {
    nv_redirect_location(str_replace('&amp;', '&', $page_url));
}
$canonicalUrl = getCanonicalUrl($page_url);

$images = Albums::albumImages($module_name, (int) $album['id']);
$allow_download = !empty($album_config['allow_download']);
$total_size = array_sum(array_map(fn ($image) => (int) ($image['orig_size'] ?: $image['size']), $images));
$zip_key = 'album_zip_' . $album['id'];

// Tải trọn bộ album. Cần token của trang để máy tìm kiếm không tự tải gói ZIP
if ($nv_Request->isset_request('zip', 'get')) {
    if (!$allow_download or $total_size > ZipStream::MAX_SIZE or !csrf_check($nv_Request->get_string('zip', 'get'), $zip_key)) {
        nv_redirect_location(str_replace('&amp;', '&', $page_url));
    }
    $files = [];
    foreach ($images as $i => $image) {
        $path = NV_UPLOADS_REAL_DIR . '/' . $module_upload . '/' . ($image['orig_size'] ? Albums::originalFile($image['file']) : $image['file']);
        if (is_file($path)) {
            $name = strtolower(change_alias(nv_unhtmlspecialchars($image['title']))) ?: $album['alias'];
            $files[sprintf('%03d-%s.%s', $i + 1, substr($name, 0, 100), pathinfo($path, PATHINFO_EXTENSION))] = $path;
        }
    }
    ZipStream::send($album['alias'], $files);
}

// Mỗi phiên chỉ tính một lượt xem
$session_key = $module_data . '_view_' . $album['id'];
if (!$nv_Request->isset_request($session_key, 'session')) {
    $nv_Request->set_Session($session_key, NV_CURRENTTIME);
    $db->query('UPDATE ' . NV_PREFIXLANG . '_' . $module_data . '_rows SET hitstotal = hitstotal + 1 WHERE id = ' . $album['id']);
    ++$album['hitstotal'];
}

// Kiểu hiển thị: người xem chọn, rồi tới cấu hình của album, cuối cùng là cấu hình chung
$default_display = in_array($album['display'], Albums::DETAIL_TYPES, true) ? $album['display'] : $album_config['detail_type'];
$display = $nv_Request->get_title('view', 'get', '');
in_array($display, Albums::DETAIL_TYPES, true) || $display = $default_display;

// Phân mục trong album, giữ thứ tự xuất hiện của ảnh
$sections = [];
foreach ($images as $i => $image) {
    if ($image['section'] !== '') {
        $sections[$image['section']] ??= ['title' => $image['section'], 'num' => 0, 'key' => count($sections) + 1];
        ++$sections[$image['section']]['num'];
        $images[$i]['key'] = $sections[$image['section']]['key'];
    }
}

$page_title = $album['title'];
$key_words = $album['keywords'];
$description = strip_tags((string) $album['description']) ?: $album['title'];
nv_album_breadcrumb($catid);

if (!empty($images)) {
    $cover = $images[array_search((int) $album['cover_id'], array_map('intval', array_column($images, 'id')), true) ?: 0];
    $meta_property['og:image'] = NV_MY_DOMAIN . $cover['src'];
    $meta_property['og:image:width'] = $cover['width'];
    $meta_property['og:image:height'] = $cover['height'];
    $meta_property['og:image:alt'] = $album['title'];
}

$album['author'] = $album['author'] ?: $album_config['author'];
$album['size'] = nv_convertfromBytes($total_size);
$album['date'] = nv_date_format(1, $album['add_time']);
$album['cat_title'] = $global_array_cat[$catid]['title'];
$album['cat_link'] = $global_array_cat[$catid]['link'];
$album['admin_edit'] = defined('NV_IS_MODADMIN') ? NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;' . NV_OP_VARIABLE . '=content&amp;id=' . $album['id'] : '';

// Dữ liệu có cấu trúc để máy tìm kiếm hiểu đây là bộ ảnh
$schema = json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'ImageGallery',
    'name' => nv_unhtmlspecialchars($album['title']),
    'description' => nv_unhtmlspecialchars($description),
    'url' => $canonicalUrl,
    'datePublished' => date('c', (int) $album['add_time']),
    'dateModified' => date('c', (int) $album['edit_time']),
    'image' => array_map(fn ($image) => array_filter([
        '@type' => 'ImageObject',
        'contentUrl' => NV_MY_DOMAIN . $image['src'],
        'thumbnailUrl' => NV_MY_DOMAIN . $image['thumb'],
        'caption' => nv_unhtmlspecialchars($image['title'])
    ]), array_slice($images, 0, 50))
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG);

$contents = nv_album_theme($display == 'slideshow' ? 'detail_slideshow.tpl' : 'detail.tpl', [
    'ALBUM' => $album,
    'IMAGES' => $images,
    'SECTIONS' => $sections,
    'SCHEMA' => $schema,
    'DOWNLOAD' => $allow_download,
    'ZIP_LINK' => ($allow_download and $total_size <= ZipStream::MAX_SIZE) ? $page_url . '&amp;zip=' . csrf_create($zip_key) : '',
    'GRID_LINK' => $page_url . ($default_display == 'grid' ? '' : '&amp;view=grid'),
    'SLIDE_LINK' => $page_url . ($default_display == 'slideshow' ? '' : '&amp;view=slideshow'),
    'PER_PAGE' => (int) $album_config['images_per_page'],
    'START' => 0,
    'TOTAL' => count($images),
    'SLIDER' => Albums::slider($album_config, ['audio' => $album['audio'] ?: $album_config['audio']]),
    'RELATED' => Albums::albums($module_name, $global_array_cat, ['catids' => [$catid], 'limit' => (int) $album_config['related_num'], 'exclude' => (int) $album['id']])
]);

include NV_ROOTDIR . '/includes/header.php';
echo nv_site_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
