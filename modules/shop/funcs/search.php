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

/*
 * Gợi ý tìm kiếm dạng Ajax: từ khóa xu hướng, chuyên mục gợi ý, sản phẩm gợi ý
 */
$q = nv_substr(trim($nv_Request->get_title('q', 'get', '')), 0, 100);
$catid = $nv_Request->get_int('cat', 'get', 0);
if (!vs_is_ajax() and !$nv_Request->isset_request('json', 'get')) {
    nv_redirect_location(Shop::url($module_name, '', ['q' => $q, 'cat' => $catid ?: '']));
}

$t = Shop::table($module_name);
// Từ khóa xu hướng: quản trị đặt sẵn, thiếu thì lấy từ khóa được tìm nhiều
$trending = Shop::lines(str_replace(',', "\n", $vs_config['trending']));
if (count($trending) < 5) {
    foreach ($db->query('SELECT keyword FROM ' . $t . '_searches WHERE hits >= 2 ORDER BY hits DESC, last_time DESC LIMIT 8')->fetchAll(PDO::FETCH_COLUMN) as $k) {
        count($trending) < 6 && !in_array($k, $trending, true) && $trending[] = $k;
    }
}
$res = ['status' => 'success', 'trending' => [], 'cats' => [], 'products' => [], 'total' => 0, 'all' => Shop::url($module_name, '', ['q' => $q, 'cat' => $catid ?: ''])];
foreach (array_slice($trending, 0, 6) as $k) {
    $res['trending'][] = ['text' => $k, 'url' => Shop::url($module_name, '', ['q' => $k])];
}

if (nv_strlen($q) >= 2) {
    $like = '%' . addcslashes($q, '%_\\') . '%';
    $where = '(p.title LIKE :q1 OR p.sku LIKE :q2 OR p.keywords LIKE :q3)';
    $params = array_fill_keys([':q1', ':q2', ':q3'], $like);
    if ($catid and isset($vs_cats[$catid])) {
        $where .= ' AND p.catid IN (' . implode(',', Shop::catTree($vs_cats, $catid)) . ')';
    }
    $stmt = $db->prepare('SELECT COUNT(*) FROM ' . $t . '_products p WHERE p.status = 1 AND ' . $where);
    $stmt->execute($params);
    $res['total'] = (int) $stmt->fetchColumn();
    // Chuyên mục có sản phẩm khớp
    $stmt = $db->prepare('SELECT p.catid, COUNT(*) n FROM ' . $t . '_products p WHERE p.status = 1 AND ' . $where . ' GROUP BY p.catid ORDER BY n DESC LIMIT 3');
    $stmt->execute($params);
    foreach ($stmt->fetchAll() as $r) {
        if (!isset($vs_cats[$r['catid']])) {
            continue;
        }
        $c = $vs_cats[$r['catid']];
        $parent = $c['parentid'] && isset($vs_cats[$c['parentid']]) ? $vs_cats[$c['parentid']]['title'] : '';
        $res['cats'][] = ['parent' => $parent, 'title' => $c['title'], 'count' => (int) $r['n'], 'url' => Shop::url($module_name, $c['alias'], ['q' => $q])];
    }
    [$pct] = Shop::memberDiscount($module_name);
    foreach (Shop::products($module_name, $where, $params, 'p.sold DESC, p.id DESC', 6) as $p) {
        $price = vs_member_price($p, $pct);
        $old = $p['price_old'] > $price ? $p['price_old'] : ($price < $p['price'] ? $p['price'] : 0);
        $res['products'][] = [
            'id' => $p['id'],
            'title' => $p['title'],
            'sku' => $p['sku'],
            'cat' => $p['cat_title'],
            'image' => $p['thumb_url'],
            'url' => str_replace('&amp;', '&', nv_url_rewrite($p['link'], true)),
            'price' => Shop::money($price),
            'old' => $old ? Shop::money($old) : '',
            'pct' => $old ? (int) round(($old - $price) * 100 / $old) : 0,
            'quick' => !$p['has_options'] && $p['in_stock']
        ];
    }
}

nv_jsonOutput($res);
