<?php

/**
 * VinCMS - Module tin tức
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_MOD_NEWS')) {
    exit('Stop!!!');
}

$sth = $db->prepare('SELECT title FROM ' . nv_news_table($module_data, 'tag_rows') . ' WHERE alias = :alias LIMIT 1');
$sth->execute([':alias' => $tag_alias]);
$tag = $sth->fetchColumn();
$tag === false and nv_error404();

$base = $news_base . '&amp;' . NV_OP_VARIABLE . '=tag/' . $tag_alias;
$page_url = $base . ($page > 1 ? '/page-' . $page : '');
$canonicalUrl = getCanonicalUrl($page_url);

[$items, $total] = nv_news_list(nv_news_visible() . ' AND t.alias = :tag', [':tag' => $tag_alias], $page, $per_page, 'INNER JOIN ' . nv_news_table($module_data, 'tag_rows') . ' t ON t.id = r.id');
($page > 1 and empty($items)) and nv_error404();

$page_title = $tag;
$key_words = $tag;
$generate_page = nv_alias_page($page_title, $base, $total, $per_page, $page);
if ($page > 1) {
    $page_title .= NV_TITLEBAR_DEFIS . $nv_Lang->getGlobal('page') . ' ' . $page;
}

$contents = nv_news_tpl('main.tpl', ['TITLE' => $tag, 'INTRO' => '', 'VIEW' => 'list', 'TOOLBAR' => [], 'SUBNAV' => [], 'SWITCH_KEY' => '', 'CATS' => [], 'ITEMS' => $items, 'GENERATE_PAGE' => $generate_page]);

include NV_ROOTDIR . '/includes/header.php';
echo nv_site_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
