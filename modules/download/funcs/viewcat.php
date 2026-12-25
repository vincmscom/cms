<?php

/**
 * VinCMS - Module download
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_MOD_DOWNLOAD')) {
    exit('Stop!!!');
}

isset($dl_cats[$catid]) or nv_error404();
$cat = $dl_cats[$catid];
$filters = nv_download_filters();
$filtered = ($filters['fmt'] !== '' or $filters['sort'] !== 'new');
if ($filtered) {
    $page = max(1, min(100000, $nv_Request->get_int('page', 'get', 1)));
    $nv_BotManager->setNoIndex()->setFollow();
}

$total = nv_download_query($module_data, $module_name, $module_upload, $filters + ['catid' => $catid, 'count' => true]);
$items = nv_download_query($module_data, $module_name, $module_upload, $filters + ['catid' => $catid, 'offset' => ($page - 1) * $per_page, 'limit' => $per_page]);
($page > 1 and empty($items)) and nv_error404();

$canonicalUrl = getCanonicalUrl($cat['link'] . ($page > 1 ? '/page-' . $page : ''));
$page_title = $cat['seo_title'] ?: $cat['title'];
$description = $cat['description'];
$key_words = $cat['keywords'];
$generate_page = $filtered ? nv_generate_page(nv_download_filter_url($cat['link'], $filters), $total, $per_page, $page) : nv_alias_page($page_title, $cat['link'], $total, $per_page, $page);
$page > 1 and $page_title .= NV_TITLEBAR_DEFIS . $nv_Lang->getGlobal('page') . ' ' . $page;

// Đường dẫn phân cấp: từ chuyên mục gốc đến chuyên mục đang xem
$path = [];
for ($_id = $catid; isset($dl_cats[$_id]) and count($path) < 5; $_id = $dl_cats[$_id]['parentid']) {
    array_unshift($path, ['catid' => $_id, 'title' => $dl_cats[$_id]['title'], 'link' => $dl_cats[$_id]['link']]);
}
foreach ($path as $_p) {
    $array_mod_title[] = $_p;
}
$cat['image'] !== '' and $meta_property['og:image'] = NV_MY_DOMAIN . nv_download_image($module_upload, $cat['image'], 'l');
$items and $nv_schemas[] = nv_download_itemlist($items);

// Tab chuyên mục con; chuyên mục không có con thì hiện các chuyên mục cùng cấp
$counts = nv_download_cat_counts($module_data, $module_name);
$children = array_filter($dl_cats, fn($c) => $c['parentid'] == $catid);
$parent = $children ? $catid : $cat['parentid'];
$siblings = $children ?: ($parent ? array_filter($dl_cats, fn($c) => $c['parentid'] == $parent) : []);
$tabs = [];
if ($siblings) {
    $tabs[] = ['title' => $nv_Lang->getModule('all'), 'link' => $dl_cats[$parent]['link'], 'num' => $counts[$parent], 'active' => $parent == $catid];
    foreach ($siblings as $_id => $_c) {
        $tabs[] = ['title' => $_c['title'], 'link' => $_c['link'], 'num' => $counts[$_id], 'active' => $_id == $catid];
    }
}

$contents = nv_download_list_page([
    'title' => $cat['title'],
    'intro' => $cat['description'],
    'stats' => nv_download_stats($module_data, $module_name, $catid),
    'base' => $cat['link'],
    'filters' => $filters,
    'tabs' => $tabs,
    'items' => $items,
    'generate_page' => $generate_page,
    'sidebar' => nv_download_sidebar(['category', 'formats', 'popular'], ['catid' => $catid, 'fmt' => $filters['fmt'], 'base' => $cat['link']])
]);

include NV_ROOTDIR . '/includes/header.php';
echo nv_site_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
