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

$page_title = $module_info['site_title'];
$key_words = $module_info['keywords'];
$page_url = $base_url;
$layout = [
    'title' => $album_config['banner_title'] ?: $module_info['custom_title'],
    'intro' => $album_config['banner_intro'],
    'catid' => 0,
    'home' => true,
    'op' => ''
];
$home_page = '&amp;' . NV_OP_VARIABLE . '=page-';

if (nv_album_filtering()) {
    // Tìm kiếm hoặc sắp xếp: danh sách album của mọi chuyên mục
    $contents = nv_album_list([], $layout, $base_url, $page);
} elseif ($album_config['home_type'] == 'slideshow') {
    // Trình diễn 1 album
    if ($page > 1) {
        nv_redirect_location($base_url);
    }
    $album = Albums::slideAlbum($module_name, $global_array_cat, (int) $album_config['home_album']);
    $contents = nv_album_layout(nv_album_theme('main_slideshow.tpl', [
        'ALBUM' => $album,
        'IMAGES' => !empty($album) ? Albums::albumImages($module_name, (int) $album['id']) : [],
        'SLIDER' => Albums::slider($album_config, ['audio' => ($album['audio'] ?? '') ?: $album_config['audio']])
    ]), $layout);
} elseif ($album_config['home_type'] == 'images') {
    // Tất cả hình ảnh
    $per_page = (int) $album_config['home_per_page'];
    $num_items = Albums::stats($module_name, $global_array_cat)[0]['images'];
    betweenURLs($page, ceil($num_items / $per_page), $base_url, $home_page, $prevPage, $nextPage);
    $images = Albums::allImages($module_name, $global_array_cat, $per_page, ($page - 1) * $per_page);
    $contents = nv_album_layout(nv_album_theme('photos.tpl', [
        'IMAGES' => $images,
        'DOWNLOAD' => !empty($album_config['allow_download']),
        'PER_PAGE' => 0,
        'START' => ($page - 1) * $per_page,
        'TOTAL' => $num_items
    ]), $layout + [
        'shown' => count($images),
        'total' => $num_items,
        'unit' => 'site_photo_unit',
        'pages' => nv_alias_page($page_title, $base_url, $num_items, $per_page, $page)
    ]);
} else {
    // Theo chuyên mục, chỉ lấy chuyên mục cấp 1 có album
    $stats = Albums::stats($module_name, $global_array_cat);
    $top_cats = array_values(array_filter($global_array_cat, fn ($cat) => !$cat['parentid'] and $stats[$cat['catid']]['albums'] > 0));
    $per_page = (int) $album_config['home_cats_page'];
    betweenURLs($page, ceil(count($top_cats) / $per_page), $base_url, $home_page, $prevPage, $nextPage);
    $sections = [];
    $shown = 0;
    foreach (array_slice($top_cats, ($page - 1) * $per_page, $per_page) as $cat) {
        $cat['albums'] = Albums::albums($module_name, $global_array_cat, [
            'catids' => Albums::childIds($global_array_cat, $cat['catid']),
            'limit' => (int) $album_config['home_cat_num']
        ]);
        $cat['num'] = $stats[$cat['catid']]['albums'];
        $cat['view'] = $album_config['view'] ?: $cat['layout'] ?: $album_config['default_view'];
        $shown += count($cat['albums']);
        $sections[] = $cat;
    }
    $contents = nv_album_layout(nv_album_theme('main_cat.tpl', ['SECTIONS' => $sections]), $layout + [
        'view' => $album_config['view'] ?: $album_config['default_view'],
        'shown' => $shown,
        'total' => $stats[0]['albums'],
        'pages' => nv_alias_page($page_title, $base_url, count($top_cats), $per_page, $page)
    ]);
}

if ($page > 1 and !nv_album_filtering()) {
    $page_url .= $home_page . $page;
    $page_title .= NV_TITLEBAR_DEFIS . $nv_Lang->getGlobal('page') . ' ' . $page;
}
$canonicalUrl = getCanonicalUrl($page_url);

include NV_ROOTDIR . '/includes/header.php';
echo nv_site_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
