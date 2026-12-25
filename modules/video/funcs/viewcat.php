<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */

if (!defined('NV_IS_MOD_VIDEO')) {
    exit('Stop!!!');
}

use NukeViet\Module\video\Shared\Videos;

$cat = $global_array_cat[$catid];
$cat_url = $cat['link'];

$page_title = $cat['title'];
$key_words = $cat['keywords'];
$description = strip_tags((string) $cat['description']);
nv_video_breadcrumb($catid);

if (!$cat['allowed']) {
    $canonicalUrl = getCanonicalUrl($cat_url);
    $nv_BotManager->setPrivate();
    $contents = nv_theme_alert($nv_Lang->getModule('no_permission_title'), $nv_Lang->getModule('no_permission'), 'warning');
} else {
    $list = nv_video_page($cat_url, '/page-', nv_video_filter_where($cat['tree']));
    $canonicalUrl = getCanonicalUrl($list['page_url']);
    $subs = array_filter($global_array_cat, fn ($sub) => $sub['parentid'] == $catid and $sub['allowed']);

    if (!empty($cat['image'])) {
        $_img = Videos::thumb($cat['image'], $module_upload, true);
        $_img && $meta_property['og:image'] = NV_MY_DOMAIN . $_img;
    }

    if ($page > 1) {
        $page_title .= NV_TITLEBAR_DEFIS . $nv_Lang->getGlobal('page') . ' ' . $page;
    }
    $contents = nv_video_theme_list([
        'title' => $nv_Lang->getModule('cat_heading', $cat['title']),
        'description' => $cat['description'],
        'form' => $cat_url
    ], $subs, $list);
}

include NV_ROOTDIR . '/includes/header.php';
echo nv_site_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
