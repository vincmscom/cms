<?php

/**
 * VinCMS - Module tin tức
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_MOD_NEWS')) {
    exit('Stop!!!');
}

isset($news_cats[$catid]) or nv_error404();
$cat = $news_cats[$catid];

$page_url = $cat['link'] . ($page > 1 ? '/page-' . $page : '');
$canonicalUrl = getCanonicalUrl($page_url);

// Gồm cả bài của chuyên mục con
$ids = array_merge([$catid], array_keys(nv_news_cat_tree($news_cats, $catid)));
[$items, $total] = nv_news_list(' AND r.catid IN (' . implode(',', array_map('intval', $ids)) . ')', [], $page, $per_page);
($page > 1 and empty($items)) and nv_error404();

$page_title = $cat['title'];
$key_words = $cat['keywords'];
$description = $cat['description'];
$generate_page = nv_alias_page($page_title, $cat['link'], $total, $per_page, $page);
if ($page > 1) {
    $page_title .= NV_TITLEBAR_DEFIS . $nv_Lang->getGlobal('page') . ' ' . $page;
}
$array_mod_title[] = ['catid' => $catid, 'title' => $cat['title'], 'link' => $cat['link']];

$contents = nv_news_tpl('main.tpl', ['TITLE' => $cat['title'], 'INTRO' => $cat['description'], 'VIEW' => 'list', 'ITEMS' => $items, 'GENERATE_PAGE' => $generate_page]);

include NV_ROOTDIR . '/includes/header.php';
echo nv_site_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
