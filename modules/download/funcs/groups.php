<?php

/**
 * VinCMS - Module download
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_MOD_DOWNLOAD')) {
    exit('Stop!!!');
}

// $array_op[0] là chính tên hàm 'groups'
(empty($array_op[1]) or isset($array_op[3])) and nv_error404();
isset($array_op[2]) and $page = $dl_page($array_op[2]);

$sth = $db->prepare('SELECT * FROM ' . nv_download_table($module_data, 'groups') . ' WHERE alias = :alias AND status = 1');
$sth->execute([':alias' => $array_op[1]]);
$group = $sth->fetch();
$group or nv_error404();

$total = nv_download_query($module_data, $module_name, $module_upload, ['gid' => $group['gid'], 'count' => true]);
$items = nv_download_query($module_data, $module_name, $module_upload, ['gid' => $group['gid'], 'offset' => ($page - 1) * $per_page, 'limit' => $per_page]);
($page > 1 and empty($items)) and nv_error404();

$link = $dl_base . 'groups/' . $group['alias'];
$page_url = $link . ($page > 1 ? '/page-' . $page : '');
$canonicalUrl = getCanonicalUrl($page_url);
$page_title = $group['title'];
$description = $group['description'];
$generate_page = nv_alias_page($page_title, $link, $total, $per_page, $page);
if ($page > 1) {
    $page_title .= NV_TITLEBAR_DEFIS . $nv_Lang->getGlobal('page') . ' ' . $page;
}
$array_mod_title[] = ['catid' => 0, 'title' => $group['title'], 'link' => $link];
$items and $nv_schemas[] = nv_download_itemlist($items);

$contents = nv_download_list_page([
    'title' => $group['title'],
    'intro' => $group['description'],
    'base' => $link,
    'filters' => ['fmt' => '', 'sort' => 'new'],
    'q' => null,
    'items' => $items,
    'generate_page' => $generate_page,
    'sidebar' => nv_download_sidebar(['search', 'category', 'popular'])
]);

include NV_ROOTDIR . '/includes/header.php';
echo nv_site_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
