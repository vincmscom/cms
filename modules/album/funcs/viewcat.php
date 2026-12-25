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

$cat = $global_array_cat[$catid];
$base_url = $page_url = $cat['link'];

$opts = ['catids' => Albums::childIds($global_array_cat, $catid)];
if (!nv_album_filtering()) {
    betweenURLs($page, ceil(Albums::countAlbums($module_name, $global_array_cat, $opts) / $album_config['cat_per_page']), $base_url, '/page-', $prevPage, $nextPage);
    if ($page > 1) {
        $page_url .= '/page-' . $page;
    }
}
$canonicalUrl = getCanonicalUrl($page_url);

$page_title = $cat['title'];
$key_words = $cat['keywords'];
$description = strip_tags((string) $cat['description']) ?: $cat['title'] . ' - ' . $module_info['custom_title'];
nv_album_breadcrumb($catid);

$contents = nv_album_list($opts, [
    'title' => $cat['title'],
    'intro' => $cat['description'],
    'catid' => $catid,
    'op' => $cat['alias']
], $base_url, $page);

if ($page > 1) {
    $page_title .= NV_TITLEBAR_DEFIS . $nv_Lang->getGlobal('page') . ' ' . $page;
}

include NV_ROOTDIR . '/includes/header.php';
echo nv_site_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
