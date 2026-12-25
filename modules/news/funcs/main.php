<?php

/**
 * VinCMS - Module tin tức
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_MOD_NEWS')) {
    exit('Stop!!!');
}

$view = $module_config[$module_name]['home_view'] ?? 'list';
in_array($view, NV_NEWS_HOME_VIEWS, true) or $view = 'list';
// Xem theo chuyên mục thì không phân trang
($view == 'cat' and $page > 1) and nv_error404();

$page_url = $news_base . ($page > 1 ? '&amp;' . NV_OP_VARIABLE . '=page-' . $page : '');
$canonicalUrl = getCanonicalUrl($page_url);

$page_title = $module_info['site_title'];
$key_words = $module_info['keywords'];
$description = $module_info['description'] ?? '';

if ($view == 'cat') {
    $num = max(1, min(12, (int) ($module_config[$module_name]['home_cat_num'] ?? 5)));
    $contents = nv_news_tpl('home_cat.tpl', ['BLOCKS' => nv_news_home_blocks($num)]);
} else {
    [$items, $total] = nv_news_list(nv_news_visible(), [], $page, $per_page);
    ($page > 1 and empty($items)) and nv_error404();

    $generate_page = nv_alias_page($page_title, $news_base, $total, $per_page, $page);
    if ($page > 1) {
        $page_title .= NV_TITLEBAR_DEFIS . $nv_Lang->getGlobal('page') . ' ' . $page;
    }
    $contents = nv_news_tpl('main.tpl', ['TITLE' => '', 'INTRO' => '', 'VIEW' => $view, 'ITEMS' => $items, 'GENERATE_PAGE' => $generate_page]);
}

include NV_ROOTDIR . '/includes/header.php';
echo nv_site_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
