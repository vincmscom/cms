<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */


if (!defined('NV_IS_MOD_SHOP')) {
    exit('Stop!!!');
}

use NukeViet\Module\shop\Shared\Shop;

// Gói mở rộng có trang ngoài site: index.php?nv={module}&addon={tên} chạy front.php của addon (addon tự in kết quả)
if ($nv_Request->isset_request('addon', 'get')) {
    $vs_addon = $nv_Request->get_title('addon', 'get', '');
    $vs_addon_info = \NukeViet\Module\shop\Shared\Addon::all($module_name)[$vs_addon] ?? [];
    if (empty($vs_addon_info['front']) or !is_file(\NukeViet\Module\shop\Shared\Addon::dir($vs_addon) . '/front.php')) {
        nv_redirect_location(Shop::url($module_name));
    }
    $vs_addon_config = \NukeViet\Module\shop\Shared\Addon::config($module_name, $vs_addon);
    require \NukeViet\Module\shop\Shared\Addon::dir($vs_addon) . '/front.php';
    exit();
}

$t = Shop::table($module_name);
$brands = Shop::brands($module_name);
$groups = Shop::groups($module_name);
$ranges = Shop::priceRanges($vs_config);

// Bộ lọc
$filter = [
    'q' => nv_substr(trim($nv_Request->get_title('q', 'get', '')), 0, 100),
    'cat' => array_values(array_filter(array_map('intval', $nv_Request->get_typed_array('cat', 'get', 'int', [])), fn ($id) => isset($vs_cats[$id]))),
    'brand' => array_values(array_filter(array_map('intval', $nv_Request->get_typed_array('brand', 'get', 'int', [])), fn ($id) => isset($brands[$id]))),
    'price' => array_values(array_intersect($nv_Request->get_typed_array('price', 'get', 'title', []), array_keys($ranges))),
    'rate' => array_values(array_filter(array_map('intval', $nv_Request->get_typed_array('rate', 'get', 'int', [])), fn ($r) => $r >= 1 and $r <= 5)),
    'sort' => $nv_Request->get_title('sort', 'get', 'popular'),
    'promo' => $nv_Request->get_int('promo', 'get', 0) ? 1 : 0,
    'group' => $nv_Request->get_title('group', 'get', '')
];
// Ô chọn đơn (thanh tìm kiếm ngang) gửi cat, brand, price dạng một giá trị
foreach (['cat' => 'int', 'brand' => 'int', 'price' => 'title'] as $_key => $_type) {
    if (empty($filter[$_key]) and ($_one = $nv_Request->get_title($_key, 'get', '')) !== '' and !is_array($_one)) {
        $_val = $_type == 'int' ? (int) $_one : $_one;
        if (($_key == 'cat' and isset($vs_cats[$_val])) or ($_key == 'brand' and isset($brands[$_val])) or ($_key == 'price' and isset($ranges[$_val]))) {
            $filter[$_key] = [$_val];
        }
    }
}
in_array($filter['sort'], Shop::SORTS, true) || $filter['sort'] = 'popular';
$group = [];
foreach ($groups as $_g) {
    $_g['alias'] === $filter['group'] && $group = $_g;
}
empty($group) && $filter['group'] = '';
$vs_catid && !in_array($vs_catid, $filter['cat'], true) && array_unshift($filter['cat'], $vs_catid);
$page = max(1, $nv_Request->get_page('page', 'get', 1));

$has_filter = ($filter['q'] !== '' or $filter['cat'] or $filter['brand'] or $filter['price'] or $filter['rate'] or $filter['promo'] or $filter['group'] !== '');
$view = $nv_Request->get_title('view', 'get', '');
if (!in_array($view, ['grid', 'list', 'cat'], true)) {
    $view = ($has_filter or $page > 1) ? ($vs_config['home_view'] == 'list' ? 'list' : 'grid') : $vs_config['home_view'];
}
// Trang chuyên mục và trang tìm kiếm không dùng dạng theo chuyên mục
($view == 'cat' and $has_filter) && $view = 'grid';

// Tiêu đề, đường dẫn
$cat = $vs_catid ? $vs_cats[$vs_catid] : [];
if (!empty($cat)) {
    $page_title = $cat['title'];
    $description = $cat['description'] !== '' ? strip_tags($cat['description']) : $module_info['description'];
    $key_words = $cat['keywords'] ?: $module_info['keywords'];
    $_chain = [];
    for ($_p = $vs_catid; $_p > 0 and isset($vs_cats[$_p]); $_p = $vs_cats[$_p]['parentid']) {
        array_unshift($_chain, $vs_cats[$_p]);
    }
    foreach ($_chain as $_c) {
        $array_mod_title[] = ['catid' => $_c['id'], 'title' => $_c['title'], 'link' => $_c['link']];
    }
} else {
    $page_title = $vs_config['shop_title'] !== '' ? $vs_config['shop_title'] : $module_info['site_title'];
    $description = $vs_config['shop_desc'] !== '' ? $vs_config['shop_desc'] : $module_info['description'];
    $key_words = $module_info['keywords'];
}
$page > 1 && $page_title .= ' - ' . $nv_Lang->getGlobal('page') . ' ' . $page;

// Điều kiện lọc
$where = [];
$params = [];
if ($filter['q'] !== '') {
    $where[] = '(p.title LIKE :q1 OR p.sku LIKE :q2 OR p.keywords LIKE :q3 OR p.hometext LIKE :q4)';
    foreach ([':q1', ':q2', ':q3', ':q4'] as $_k) {
        $params[$_k] = '%' . addcslashes($filter['q'], '%_\\') . '%';
    }
}
if ($filter['cat']) {
    $_ids = [];
    foreach ($filter['cat'] as $_id) {
        $_ids = array_merge($_ids, Shop::catTree($vs_cats, $_id));
    }
    $where[] = 'p.catid IN (' . implode(',', array_unique($_ids)) . ')';
}
$filter['brand'] && $where[] = 'p.brandid IN (' . implode(',', $filter['brand']) . ')';
if ($filter['price']) {
    $_or = [];
    foreach ($filter['price'] as $_k) {
        [$_min, $_max] = $ranges[$_k];
        $_or[] = '(p.price >= ' . $_min . ($_max > 0 ? ' AND p.price < ' . $_max : '') . ')';
    }
    $where[] = '(' . implode(' OR ', $_or) . ')';
}
$filter['rate'] && $where[] = '(p.rating_count > 0 AND p.rating_sum >= ' . min($filter['rate']) . ' * p.rating_count)';
$filter['promo'] && $where[] = 'p.price_old > p.price';
!empty($group) && $where[] = "p.group_ids LIKE '%," . (int) $group['id'] . ",%'";
$where_sql = implode(' AND ', $where);
$order_sql = match ($filter['sort']) {
    'newest' => 'p.add_time DESC, p.id DESC',
    'bestseller' => 'p.sold DESC, p.id DESC',
    'price_asc' => 'p.price ASC, p.id DESC',
    'price_desc' => 'p.price DESC, p.id DESC',
    'rating' => '(p.rating_sum / GREATEST(p.rating_count, 1)) DESC, p.rating_count DESC',
    default => 'p.weight ASC, p.sold DESC, p.rating_count DESC, p.id DESC'
};

// Lưu từ khóa để gợi ý xu hướng
if ($filter['q'] !== '' and $page == 1 and nv_strlen($filter['q']) >= 2) {
    $stmt = $db->prepare('INSERT INTO ' . $t . '_searches (keyword, hits, last_time) VALUES (:k, 1, ' . NV_CURRENTTIME . ') ON DUPLICATE KEY UPDATE hits = hits + 1, last_time = ' . NV_CURRENTTIME);
    $stmt->execute([':k' => nv_strtolower($filter['q'])]);
}

$query = [
    'q' => $filter['q'], 'cat' => $vs_catid ? array_values(array_diff($filter['cat'], [$vs_catid])) : $filter['cat'], 'brand' => $filter['brand'], 'price' => $filter['price'],
    'rate' => $filter['rate'], 'sort' => $filter['sort'] != 'popular' ? $filter['sort'] : '', 'promo' => $filter['promo'] ?: '', 'group' => $filter['group']
];
$base_op = $vs_catid ? $cat['alias'] : '';
$sections = [];
$products = [];
$total = 0;
$pages = '';

if ($view == 'cat') {
    // Mỗi chuyên mục cấp 1 một khối sản phẩm
    foreach ($vs_cats as $_c) {
        if ($_c['parentid'] or !$_c['status'] or !$_c['total']) {
            continue;
        }
        $_list = Shop::products($module_name, 'p.catid IN (' . implode(',', Shop::catTree($vs_cats, $_c['id'])) . ')', [], $order_sql, max(4, (int) $vs_config['cat_home_num']));
        $sections[] = ['cat' => $_c, 'products' => vs_with_member_price($_list)];
    }
} else {
    $stmt = $db->prepare('SELECT COUNT(*) FROM ' . $t . '_products p WHERE p.status = 1' . ($where_sql !== '' ? ' AND ' . $where_sql : ''));
    $stmt->execute($params);
    $total = (int) $stmt->fetchColumn();
    $per_page = (int) $vs_config['per_page'];
    if ($page > 1 and ($page - 1) * $per_page >= $total) {
        nv_redirect_location(Shop::url($module_name, $base_op, $query + ['view' => $view]));
    }
    $products = vs_with_member_price(Shop::products($module_name, $where_sql, $params, $order_sql, $per_page, ($page - 1) * $per_page));
    $pages = nv_generate_page(Shop::link($module_name, $base_op, $query + ['view' => $nv_Request->isset_request('view', 'get') ? $view : '']), $total, $per_page, $page);
}

$all_total = (int) $db->query('SELECT COUNT(*) FROM ' . $t . '_products WHERE status = 1')->fetchColumn();
$top_cats = array_filter($vs_cats, fn ($c) => !$c['parentid'] and $c['status']);
$view_links = [];
foreach (['grid', 'list', 'cat'] as $_v) {
    $view_links[$_v] = $_v == 'cat' ? Shop::link($module_name, '', ['view' => 'cat']) : Shop::link($module_name, $base_op, $query + ['view' => $_v]);
}
$sort_links = [];
foreach (Shop::SORTS as $_s) {
    $sort_links[$_s] = Shop::link($module_name, $base_op, array_merge($query, ['sort' => $_s != 'popular' ? $_s : '', 'view' => $view]));
}

$contents = vs_theme('main.tpl', [
    'VIEW' => $view,
    'FILTER' => $filter,
    'HAS_FILTER' => $has_filter,
    'CAT' => $cat,
    'GROUP' => $group,
    'CATS' => $vs_cats,
    'TOP_CATS' => $top_cats,
    'BRANDS' => $brands,
    'RANGES' => $ranges,
    'PRODUCTS' => $products,
    'SECTIONS' => $sections,
    'TOTAL' => $total,
    'ALL_TOTAL' => $all_total,
    'PAGES' => $pages,
    'SORTS' => Shop::SORTS,
    'SORT_LINKS' => $sort_links,
    'VIEW_LINKS' => $view_links,
    'FORM' => vs_form_action(Shop::link($module_name, $base_op)),
    'CLEAR_LINK' => Shop::link($module_name, $base_op, ['view' => $view == 'cat' ? 'grid' : $view]),
    'PAGE_TITLE' => $page_title
], $filter['promo'] ? 'promo' : ($has_filter || $nv_Request->isset_request('view', 'get') ? 'products' : 'main'));

vs_output($contents);
