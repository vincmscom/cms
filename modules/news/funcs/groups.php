<?php

/**
 * VinCMS - Module tin tức
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_MOD_NEWS')) {
    exit('Stop!!!');
}

$sth = $db->prepare('SELECT * FROM ' . nv_news_table($module_data, 'groups') . ' WHERE alias = :alias AND status = 1');
$sth->execute([':alias' => $group_alias]);
$group = $sth->fetch();
empty($group) and nv_error404();

$base = $news_base . '&amp;' . NV_OP_VARIABLE . '=groups/' . $group['alias'];
$page_url = $base . ($page > 1 ? '/page-' . $page : '');
$canonicalUrl = getCanonicalUrl($page_url);

[$items, $total] = nv_news_list(nv_news_visible() . ' AND g.gid = ' . (int) $group['gid'], [], $page, $per_page, 'INNER JOIN ' . nv_news_table($module_data, 'group_rows') . ' g ON g.id = r.id');
($page > 1 and empty($items)) and nv_error404();

$page_title = $group['title'];
$description = $group['description'];
$generate_page = nv_alias_page($page_title, $base, $total, $per_page, $page);
if ($page > 1) {
    $page_title .= NV_TITLEBAR_DEFIS . $nv_Lang->getGlobal('page') . ' ' . $page;
}

$contents = nv_news_tpl('main.tpl', ['TITLE' => $group['title'], 'INTRO' => $group['description'], 'VIEW' => 'list', 'TOOLBAR' => [], 'SUBNAV' => [], 'SWITCH_KEY' => '', 'CATS' => [], 'ITEMS' => $items, 'GENERATE_PAGE' => $generate_page]);

include NV_ROOTDIR . '/includes/header.php';
echo nv_site_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
