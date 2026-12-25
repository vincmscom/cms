<?php

/**
 * VinCMS - Module download
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_MOD_DOWNLOAD')) {
    exit('Stop!!!');
}

(isset($array_op[1])) and nv_error404();

$q = trim($nv_Request->get_title('q', 'get', '', 100));
$scat = $nv_Request->get_int('catid', 'get', 0);
isset($dl_cats[$scat]) or $scat = 0;
$page = max(1, min(100000, $nv_Request->get_int('page', 'get', 1)));

$filters = nv_download_filters();
$opt = $filters + ['q' => $q, 'catid' => $scat];
$total = nv_download_query($module_data, $module_name, $module_upload, $opt + ['count' => true]);
$items = nv_download_query($module_data, $module_name, $module_upload, $opt + ['offset' => ($page - 1) * $per_page, 'limit' => $per_page]);

$search_base = $dl_base . 'search&amp;q=' . urlencode(nv_unhtmlspecialchars($q)) . ($scat ? '&amp;catid=' . $scat : '');
$base = nv_download_filter_url($search_base, $filters);
$page_url = $base . ($page > 1 ? '&amp;page=' . $page : '');
$page_title = $nv_Lang->getModule('search_result') . ($q !== '' ? ': ' . $q : '');
$array_mod_title[] = ['catid' => 0, 'title' => $nv_Lang->getModule('search_result'), 'link' => $dl_base . 'search'];
// Trang kết quả tìm kiếm không cho lập chỉ mục
$nv_BotManager->setNoIndex()->setFollow();

$contents = nv_download_list_page([
    'title' => $page_title,
    'intro' => $nv_Lang->getModule('search_total') . ' ' . $total,
    'base' => $search_base,
    'filters' => $filters,
    'q' => $q,
    'items' => $items,
    'generate_page' => nv_generate_page($base, $total, $per_page, $page),
    'sidebar' => nv_download_sidebar(['search', 'category', 'popular'], $filters + ['q' => $q, 'catid' => $scat])
]);

include NV_ROOTDIR . '/includes/header.php';
echo nv_site_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
