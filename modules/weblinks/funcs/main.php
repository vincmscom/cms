<?php

/**
 * VinCMS - Module liên kết website (weblinks)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_MOD_WEBLINKS')) {
    exit('Stop!!!');
}

$config = $module_config[$module_name];
$layout = ($config['home_layout'] ?? 'list') == 'grid' ? 'grid' : 'list';
$default = ($config['home_view'] ?? 'all') == 'cat' ? 'cat' : $layout;
$view = $nv_Request->get_title('view', 'get', '');
in_array($view, ['cat', 'grid', 'list'], true) or $view = $default;
$q = trim(nv_unhtmlspecialchars($nv_Request->get_title('q', 'get', '', 100)));
($q !== '' and $view == 'cat') and $view = $layout;
// Xem theo chuyên mục thì không phân trang
($view == 'cat' and $page > 1) and nv_error404();

$page_url = $wl_base . ($page > 1 ? '&amp;' . NV_OP_VARIABLE . '=page-' . $page : '');
$canonicalUrl = getCanonicalUrl($page_url);
$page_title = $module_info['site_title'];
$key_words = $module_info['keywords'];
$description = $module_info['description'] ?? '';

$items = [];
$data = ['TITLE' => $module_info['custom_title'], 'INTRO' => '', 'CAT' => [], 'SUBCATS' => [], 'GENERATE_PAGE' => '', 'BLOCKS' => [], 'TOTAL' => 0];

if ($view == 'cat') {
    $chosen = array_map('intval', array_filter(explode(',', $config['home_cats'] ?? '')));
    $num = max(1, (int) ($config['home_cat_num'] ?? 4));
    $counts = nv_weblinks_counts($module_data, $module_name, $wl_cats);
    foreach (nv_weblinks_tree($wl_cats) as $_catid => $_cat) {
        // Không chọn gì thì hiện các chuyên mục gốc
        if ($chosen ? in_array($_catid, $chosen, true) : $_cat['parentid'] == 0) {
            $_items = nv_weblinks_query($module_data, $module_name, $module_upload, ['catid' => $_catid, 'limit' => $num]);
            if (!empty($_items)) {
                $data['BLOCKS'][] = $wl_cats[$_catid] + ['num' => $counts[$_catid], 'items' => $_items];
                $items = array_merge($items, $_items);
            }
        }
    }
} else {
    $opt = ['q' => $q];
    $total = nv_weblinks_query($module_data, $module_name, $module_upload, $opt + ['count' => 1]);
    $items = nv_weblinks_query($module_data, $module_name, $module_upload, $opt + ['offset' => ($page - 1) * $per_page, 'limit' => $per_page]);
    ($page > 1 and empty($items)) and nv_error404();
    // nv_alias_page nối /page-N vào cuối địa chỉ nên tham số phải gắn thêm sau
    $query = ($view == $default ? '' : '&amp;view=' . $view) . ($q === '' ? '' : '&amp;q=' . rawurlencode($q));
    $data['GENERATE_PAGE'] = nv_alias_page($page_title, $wl_base, $total, $per_page, $page);
    $query === '' or $data['GENERATE_PAGE'] = preg_replace_callback('/href="(index\.php[^"#]*|' . preg_quote(NV_BASE_SITEURL, '/') . 'index\.php[^"#]*)"/', fn($m) => 'href="' . $m[1] . $query . '"', $data['GENERATE_PAGE']);
    $data['TOTAL'] = $total;
    if ($page > 1) {
        $page_title .= NV_TITLEBAR_DEFIS . $nv_Lang->getGlobal('page') . ' ' . $page;
    }
}

// Trang tìm kiếm không cho lập chỉ mục
$q === '' or header('X-Robots-Tag: noindex');

$contents = nv_weblinks_tpl('main.tpl', $data + ['BAR' => nv_weblinks_toolbar($view, 0, $q), 'VIEW' => $view, 'ITEMS' => $items]);

($q === '' and !empty($items)) and $nv_schemas[] = nv_weblinks_schema_list($items);

include NV_ROOTDIR . '/includes/header.php';
echo nv_site_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
