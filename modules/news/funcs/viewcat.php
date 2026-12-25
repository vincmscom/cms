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

// Chuỗi chuyên mục cha, dùng cho đường dẫn điều hướng
$chain = [$catid => $cat];
for ($_p = $cat['parentid'], $_i = 0; isset($news_cats[$_p]) and $_i < 5; $_p = $news_cats[$_p]['parentid'], ++$_i) {
    $chain = [$_p => $news_cats[$_p]] + $chain;
}

$children = array_filter($news_cats, fn($c) => $c['parentid'] == $catid);
$view = NV_NEWS_CAT_VIEWS[(int) ($cat['view_type'] ?? 0)] ?? 'list';
($view == 'sub' and empty($children)) and $view = 'list';
// Chia theo chuyên mục con thì không phân trang
($view == 'sub' and $page > 1) and nv_error404();

// Thanh chuyên mục con; đang ở chuyên mục không có con thì hiện các chuyên mục cùng cấp
$sub_root = empty($children) ? ($news_cats[$cat['parentid']] ?? null) : $cat;
$subnav = [];
if ($sub_root) {
    $subnav[] = ['title' => $nv_Lang->getModule('all'), 'link' => $sub_root['link'], 'active' => $sub_root['alias'] === $cat['alias']];
    foreach ($news_cats as $_cid => $_c) {
        $_c['parentid'] == $sub_root['catid'] and $subnav[] = ['title' => $_c['title'], 'link' => $_c['link'], 'active' => $_cid == $catid];
    }
}

$page_url = $cat['link'] . ($page > 1 ? '/page-' . $page : '');
$canonicalUrl = getCanonicalUrl($page_url);

$page_title = $cat['title'];
$key_words = $cat['keywords'];
$description = $cat['description'];
foreach ($chain as $_cid => $_c) {
    $array_mod_title[] = ['catid' => $_cid, 'title' => $_c['title'], 'link' => $_c['link']];
}

if ($view == 'sub') {
    $num = max(1, min(12, (int) ($module_config[$module_name]['home_cat_num'] ?? 5)));
    // Bài đăng thẳng vào chuyên mục cha đứng đầu, rồi đến từng chuyên mục con
    $blocks = nv_news_home_blocks($num, [$catid => ['own' => 1] + $cat] + $children);
    $contents = nv_news_tpl('home_cat.tpl', ['BLOCKS' => $blocks, 'TITLE' => $cat['title'], 'INTRO' => $cat['description'], 'SUBNAV' => $subnav]);
} else {
    // Gồm cả bài của chuyên mục con
    $ids = array_merge([$catid], array_keys(nv_news_cat_tree($news_cats, $catid)));
    [$items, $total] = nv_news_list(' AND r.catid IN (' . implode(',', array_map('intval', $ids)) . ')', [], $page, $per_page);
    ($page > 1 and empty($items)) and nv_error404();
    $generate_page = nv_alias_page($page_title, $cat['link'], $total, $per_page, $page);
    if ($page > 1) {
        $page_title .= NV_TITLEBAR_DEFIS . $nv_Lang->getGlobal('page') . ' ' . $page;
    }
    $contents = nv_news_tpl('main.tpl', ['TITLE' => $cat['title'], 'INTRO' => $cat['description'], 'VIEW' => $view, 'ITEMS' => $items, 'GENERATE_PAGE' => $generate_page, 'TOOLBAR' => [], 'CATS' => [], 'SUBNAV' => $subnav, 'SWITCH_KEY' => 'c' . $catid]);
}

include NV_ROOTDIR . '/includes/header.php';
echo nv_site_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
