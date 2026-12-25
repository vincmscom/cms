<?php

/**
 * VinCMS - Module download
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_MOD_DOWNLOAD')) {
    exit('Stop!!!');
}

$view = $module_config[$module_name]['home_view'] ?? 'cat';
in_array($view, NV_DOWNLOAD_HOME_VIEWS, true) or $view = 'cat';
$filters = nv_download_filters();
$filtered = ($filters['fmt'] !== '' or $filters['sort'] !== 'new');
$main_url = NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name;
// Đang lọc hoặc sắp xếp thì hiện một danh sách chung
$by_cat = ($view == 'cat' and !$filtered);
($by_cat and $page > 1) and nv_error404();
$filtered and $page = max(1, min(100000, $nv_Request->get_int('page', 'get', 1)));

$canonicalUrl = getCanonicalUrl($page > 1 ? $dl_base . 'page-' . $page : $main_url);
$page_title = $module_info['site_title'];
$key_words = $module_info['keywords'];
$description = $module_info['description'] ?? '';
$filtered and $nv_BotManager->setNoIndex()->setFollow();

$o = [
    'title' => $module_info['custom_title'],
    'intro' => $description,
    'stats' => nv_download_stats($module_data, $module_name),
    'base' => $main_url,
    'filters' => $filters,
    'sidebar' => nv_download_sidebar(['search', 'category', 'latest'])
];
if ($by_cat) {
    $num = max(1, min(12, (int) ($module_config[$module_name]['home_cat_num'] ?? 5)));
    $counts = nv_download_cat_counts($module_data, $module_name);
    $o['sections'] = [];
    foreach ($dl_cats as $_catid => $cat) {
        if ($cat['parentid'] == 0 and $counts[$_catid]) {
            $o['sections'][] = ['title' => $cat['title'], 'link' => $cat['link'], 'icon' => $cat['icon'] ?: 'folder-open', 'num' => $counts[$_catid], 'items' => nv_download_query($module_data, $module_name, $module_upload, ['catid' => $_catid, 'limit' => $num])];
        }
    }
} else {
    $total = nv_download_query($module_data, $module_name, $module_upload, $filters + ['count' => true]);
    $o['items'] = nv_download_query($module_data, $module_name, $module_upload, $filters + ['offset' => ($page - 1) * $per_page, 'limit' => $per_page]);
    ($page > 1 and empty($o['items'])) and nv_error404();
    $o['generate_page'] = $filtered ? nv_generate_page(nv_download_filter_url($main_url, $filters), $total, $per_page, $page) : nv_alias_page($page_title, $main_url, $total, $per_page, $page);
    $o['items'] and $nv_schemas[] = nv_download_itemlist($o['items']);
}
$page > 1 and $page_title .= NV_TITLEBAR_DEFIS . $nv_Lang->getGlobal('page') . ' ' . $page;

$contents = nv_download_list_page($o);

include NV_ROOTDIR . '/includes/header.php';
echo nv_site_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
