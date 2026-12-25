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

// Ô tìm, lọc và sắp xếp (chỉ ở kiểu danh sách, lưới)
$filter = ['q' => '', 'catid' => 0, 'sort' => 'new'];
if ($view != 'cat') {
    $filter['q'] = trim($nv_Request->get_title('vq', 'get', '', 100));
    $_catid = $nv_Request->get_absint('vc', 'get', 0);
    isset($news_cats[$_catid]) and $filter['catid'] = $_catid;
    $nv_Request->get_title('vs', 'get', '') === 'hot' and $filter['sort'] = 'hot';
}
$filtered = ($filter['q'] !== '' or $filter['catid'] or $filter['sort'] != 'new');
if ($filtered) {
    $page = max(1, $nv_Request->get_absint('page', 'get', 1));
}

$page_url = $news_base . ((!$filtered and $page > 1) ? '&amp;' . NV_OP_VARIABLE . '=page-' . $page : '');
$canonicalUrl = getCanonicalUrl($page_url);

$page_title = $module_info['site_title'];
$key_words = $module_info['keywords'];
$description = $module_info['description'] ?? '';

if ($view == 'cat') {
    $num = max(1, min(12, (int) ($module_config[$module_name]['home_cat_num'] ?? 5)));
    $contents = nv_news_tpl('home_cat.tpl', ['BLOCKS' => nv_news_home_blocks($num), 'TITLE' => '', 'INTRO' => '', 'SUBNAV' => []]);
} else {
    $where = nv_news_visible();
    $params = [];
    if ($filter['q'] !== '') {
        $where .= ' AND r.title LIKE :q';
        $params[':q'] = '%' . addcslashes($filter['q'], '_%\\') . '%';
    }
    if ($filter['catid']) {
        $where .= ' AND r.catid IN (' . implode(',', array_map('intval', array_merge([$filter['catid']], array_keys(nv_news_cat_tree($news_cats, $filter['catid']))))) . ')';
    }
    [$items, $total] = nv_news_list($where, $params, $page, $per_page, '', $filter['sort'] == 'hot');
    ($page > 1 and empty($items)) and nv_error404();

    // Địa chỉ gửi form GET: phần tham số có sẵn phải chuyển thành ô ẩn
    $action = $home ? NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA : $news_base;
    $action = nv_url_rewrite($action, true);
    $hidden = [];
    parse_str((string) parse_url($action, PHP_URL_QUERY), $hidden);
    $action = preg_replace('/\?.*$/', '', $action);

    if ($filtered) {
        $query = http_build_query($hidden + array_filter(['vq' => nv_unhtmlspecialchars($filter['q']), 'vc' => $filter['catid'], 'vs' => $filter['sort'] == 'hot' ? 'hot' : '']), '', '&amp;');
        $generate_page = nv_generate_page($action . '?' . $query, $total, $per_page, $page);
    } else {
        $generate_page = nv_alias_page($page_title, $news_base, $total, $per_page, $page);
    }
    if ($page > 1) {
        $page_title .= NV_TITLEBAR_DEFIS . $nv_Lang->getGlobal('page') . ' ' . $page;
    }
    $contents = nv_news_tpl('main.tpl', [
        'TITLE' => '', 'INTRO' => '', 'VIEW' => $view, 'ITEMS' => $items, 'GENERATE_PAGE' => $generate_page,
        'TOOLBAR' => ['action' => $action, 'hidden' => $hidden, 'filtered' => $filtered, 'reset' => $action . (empty($hidden) ? '' : '?' . http_build_query($hidden, '', '&amp;'))] + $filter,
        'SUBNAV' => [], 'SWITCH_KEY' => '', 'CATS' => nv_news_cat_tree($news_cats)
    ]);
}

include NV_ROOTDIR . '/includes/header.php';
echo nv_site_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
