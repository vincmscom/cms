<?php

/**
 * VinCMS - Module liên kết website (weblinks)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_MOD_WEBLINKS')) {
    exit('Stop!!!');
}

isset($wl_cats[$catid]) or nv_error404();
$cat = $wl_cats[$catid];

$page_url = $cat['link'] . ($page > 1 ? '/page-' . $page : '');
$canonicalUrl = getCanonicalUrl($page_url);

// Gồm cả liên kết của chuyên mục con
$total = nv_weblinks_query($module_data, $module_name, $module_upload, ['catid' => $catid, 'count' => 1]);
$items = nv_weblinks_query($module_data, $module_name, $module_upload, ['catid' => $catid, 'offset' => ($page - 1) * $per_page, 'limit' => $per_page]);
($page > 1 and empty($items)) and nv_error404();

$page_title = $cat['title'];
$key_words = $cat['keywords'];
$description = $cat['description'];
$generate_page = nv_alias_page($page_title, $cat['link'], $total, $per_page, $page);
if ($page > 1) {
    $page_title .= NV_TITLEBAR_DEFIS . $nv_Lang->getGlobal('page') . ' ' . $page;
}
$array_mod_title[] = ['catid' => $catid, 'title' => $cat['title'], 'link' => $cat['link']];

if (!empty($cat['image'])) {
    $_img = nv_weblinks_image($module_upload, $cat['image']);
    $meta_property['og:image'] = nv_is_url($_img) ? $_img : NV_MY_DOMAIN . $_img;
}
empty($items) or $nv_schemas[] = nv_weblinks_schema_list($items);

$subcats = [];
foreach ($wl_cats as $_cat) {
    $_cat['parentid'] == $catid and $subcats[] = ['title' => $_cat['title'], 'link' => $_cat['link']];
}
$view = ($module_config[$module_name]['home_layout'] ?? 'list') == 'grid' ? 'grid' : 'list';
$contents = nv_weblinks_tpl('main.tpl', [
    'TITLE' => $cat['title'], 'INTRO' => $cat['description'], 'CAT' => $cat, 'SUBCATS' => $subcats, 'GENERATE_PAGE' => $generate_page,
    'BLOCKS' => [], 'TOTAL' => $total, 'BAR' => nv_weblinks_toolbar($view, $catid), 'VIEW' => $view, 'ITEMS' => $items
]);

include NV_ROOTDIR . '/includes/header.php';
echo nv_site_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
