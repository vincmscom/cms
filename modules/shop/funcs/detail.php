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

$product = $vs_product_alias !== '' ? Shop::product($module_name, 0, $vs_product_alias) : [];
if (empty($product)) {
    nv_error404();
}
$t = Shop::table($module_name);
$product_link = Shop::url($module_name, ($product['cat']['alias'] ?? 'p') . '/' . $product['alias']);

// Gửi đánh giá
if ($nv_Request->get_title('action', 'post', '') === 'review') {
    $res = ['status' => 'error', 'mess' => ''];
    $rating = max(1, min(5, $nv_Request->get_int('rating', 'post', 5)));
    $content = nv_substr(trim($nv_Request->get_textarea('content', '', NV_ALLOWED_HTML_TAGS)), 0, 2000);
    $content = nv_nl2br(strip_tags($content));
    if (!vs_check_csrf()) {
        $res['mess'] = $nv_Lang->getGlobal('error_checkss');
    } elseif (!defined('NV_IS_USER')) {
        $res['mess'] = $nv_Lang->getModule('review_login');
    } elseif (nv_strlen(strip_tags($content)) < 5) {
        $res['mess'] = $nv_Lang->getModule('review_short');
    } else {
        $bought = (int) $db->query('SELECT o.id FROM ' . $t . '_orders o INNER JOIN ' . $t . '_items i ON i.order_id = o.id WHERE o.userid = ' . (int) $user_info['userid'] . ' AND i.product_id = ' . $product['id'] . " AND o.status = 'completed' ORDER BY o.id DESC LIMIT 1")->fetchColumn();
        if ($vs_config['reviews_buyer_only'] and !$bought) {
            $res['mess'] = $nv_Lang->getModule('review_buyer_only');
        } else {
            try {
                $stmt = $db->prepare('INSERT INTO ' . $t . '_reviews (product_id, order_id, userid, name, rating, content, status, add_time) VALUES (:pid, :oid, :uid, :name, :rating, :content, :status, :time)');
                $stmt->execute([
                    ':pid' => $product['id'], ':oid' => $bought, ':uid' => (int) $user_info['userid'], ':name' => nv_substr($user_info['full_name'] ?? $user_info['username'], 0, 100),
                    ':rating' => $rating, ':content' => $content, ':status' => $vs_config['reviews_auto'] ? 1 : 0, ':time' => NV_CURRENTTIME
                ]);
                Shop::updateRating($module_name, $product['id']);
                $res = ['status' => 'success', 'mess' => $nv_Lang->getModule($vs_config['reviews_auto'] ? 'review_thanks' : 'review_pending'), 'redirect' => $product_link . '#vs-tab-reviews'];
            } catch (PDOException $e) {
                $res['mess'] = $nv_Lang->getModule('review_dup');
            }
        }
    }
    vs_respond($res, $product_link . '#vs-tab-reviews');
}

// Đếm lượt xem mỗi phiên một lần
$_seen = $nv_Request->get_string('shop_seen', 'session', '');
if (!str_contains(',' . $_seen . ',', ',' . $product['id'] . ',')) {
    $db->query('UPDATE ' . $t . '_products SET views = views + 1 WHERE id = ' . $product['id']);
    $nv_Request->set_Session('shop_seen', nv_substr(trim($_seen . ',' . $product['id'], ','), 0, 500));
}

[$member_pct, $member_label] = Shop::memberDiscount($module_name);
$member_pct = empty($product['no_group_discount']) ? $member_pct : 0;

// Phiên bản: các giá trị của từng trục, chọn sẵn phiên bản còn hàng đầu tiên
$opt1 = [];
$opt2 = [];
$default_variant = 0;
foreach ($product['variants'] as $v) {
    $v['opt1'] !== '' && $opt1[$v['opt1']] = true;
    $v['opt2'] !== '' && $opt2[$v['opt2']] = true;
    if (!$default_variant and (!$product['track_stock'] or $v['stock'] > 0)) {
        $default_variant = $v['id'];
    }
}
!$default_variant && !empty($product['variants']) && $default_variant = array_key_first($product['variants']);
$base_price = (int) $product['price'];
$min_add = 0;
if (!empty($product['variants'])) {
    $min_add = min(array_map(fn ($v) => $v['price_add'], $product['variants']));
}
// Giá cộng thêm của từng giá trị trục so với phiên bản rẻ nhất, để ghi "(+4.200.000 đ)"
$opt1_list = [];
foreach (array_keys($opt1) as $val) {
    $adds = array_map(fn ($v) => $v['price_add'], array_filter($product['variants'], fn ($v) => $v['opt1'] === $val));
    $opt1_list[] = ['value' => $val, 'add' => min($adds) - $min_add];
}
$opt2_list = array_map(fn ($val) => ['value' => $val], array_keys($opt2));
[$unit] = Shop::unitPrice($product, $default_variant, []);
$sel = ($product['variants'][$default_variant] ?? []) + ['id' => 0, 'sku' => '', 'opt1' => '', 'opt2' => '', 'stock' => 0, 'price_add' => 0, 'image' => ''];

// Đánh giá
$reviews = $db->query('SELECT * FROM ' . $t . '_reviews WHERE product_id = ' . $product['id'] . ' AND status = 1 ORDER BY add_time DESC LIMIT 30')->fetchAll();
$dist = array_fill(1, 5, 0);
foreach ($db->query('SELECT rating, COUNT(*) n FROM ' . $t . '_reviews WHERE product_id = ' . $product['id'] . ' AND status = 1 GROUP BY rating') as $r) {
    $dist[(int) $r['rating']] = (int) $r['n'];
}
$can_review = false;
if (defined('NV_IS_USER')) {
    $can_review = !$vs_config['reviews_buyer_only'] || (bool) $db->query('SELECT COUNT(*) FROM ' . $t . '_orders o INNER JOIN ' . $t . '_items i ON i.order_id = o.id WHERE o.userid = ' . (int) $user_info['userid'] . ' AND i.product_id = ' . $product['id'] . " AND o.status = 'completed'")->fetchColumn();
}

$related = vs_with_member_price(Shop::products($module_name, 'p.catid = :c AND p.id != :id', [':c' => $product['catid'], ':id' => $product['id']], 'p.sold DESC, p.id DESC', 4));

$page_title = $product['title'];
$description = $product['hometext'] !== '' ? $product['hometext'] : nv_clean60(strip_tags((string) $product['bodyhtml']), 160);
$key_words = $product['keywords'] ?: $module_info['keywords'];
$meta_property['og:type'] = 'product';
$meta_property['og:image'] = NV_MY_DOMAIN . $product['image_url'];
if (!empty($product['cat'])) {
    $_chain = [];
    for ($_p = $product['catid']; $_p > 0 and isset($vs_cats[$_p]); $_p = $vs_cats[$_p]['parentid']) {
        array_unshift($_chain, $vs_cats[$_p]);
    }
    foreach ($_chain as $_c) {
        $array_mod_title[] = ['catid' => $_c['id'], 'title' => $_c['title'], 'link' => $_c['link']];
    }
}
$array_mod_title[] = ['catid' => 0, 'title' => $product['title'], 'link' => $product['link']];

$js_data = [
    'base' => $base_price,
    'pct' => $member_pct,
    'track' => (int) $product['track_stock'],
    'stock' => (int) $product['stock'],
    'variants' => array_values(array_map(fn ($v) => ['id' => $v['id'], 'o1' => $v['opt1'], 'o2' => $v['opt2'], 'add' => $v['price_add'], 'stock' => $v['stock'], 'sku' => $v['sku'], 'img' => $v['image'] !== '' ? Shop::imageUrl($module_name, $v['image']) : ''], $product['variants'])),
    'addons' => array_merge([], ...array_map(fn ($g) => array_map(fn ($a) => ['id' => $a['id'], 'price' => $a['price']], $g['items']), $product['addon_groups'])),
    'min' => max(1, (int) $product['min_qty']),
    'max' => (int) $vs_config['max_qty']
];

// Dữ liệu có cấu trúc schema.org (JSON-LD) cho Google: sản phẩm, giá, tình trạng kho, thương hiệu, đánh giá
$_abs = fn (string $url) => preg_match('#^https?://#', $url) ? $url : NV_MY_DOMAIN . (str_starts_with($url, '/') ? '' : '/') . $url;
$_avail = fn (bool $in) => 'https://schema.org/' . ($in ? 'InStock' : 'OutOfStock');
// Chữ thuần từ HTML: bỏ thẻ, xuống dòng thành dấu cách
$_text = fn (string $html, int $len) => nv_clean60(trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(preg_replace('/<(br|\/p|\/li|\/div|\/h[1-6])\b[^>]*>/i', ' ', $html)), ENT_QUOTES, 'UTF-8'))), $len);
$schema = [
    '@context' => 'https://schema.org',
    '@type' => 'Product',
    'name' => $product['title'],
    'url' => Shop::absLink($module_name, ($product['cat']['alias'] ?? 'p') . '/' . $product['alias']),
    'image' => array_values(array_map($_abs, array_slice($product['images'] ?: [$product['image_url']], 0, 6)))
];
$_desc = $_text((string) ($product['bodyhtml'] ?: $product['hometext']), 5000);
$_desc !== '' && $schema['description'] = $_desc;
$product['sku'] !== '' && $schema['sku'] = $product['sku'];
$product['brand_title'] !== '' && $schema['brand'] = ['@type' => 'Brand', 'name' => $product['brand_title']];
$product['cat_title'] !== '' && $schema['category'] = $product['cat_title'];
$_offer = ['@type' => 'Offer', 'priceCurrency' => 'VND', 'itemCondition' => 'https://schema.org/NewCondition', 'url' => $schema['url']];
if (!empty($product['variants'])) {
    // Nhiều phiên bản: khoảng giá từ phiên bản rẻ nhất đến đắt nhất (đã gồm lựa chọn thêm mặc định)
    $_prices = [];
    $_in = false;
    foreach ($product['variants'] as $v) {
        [$_p] = Shop::unitPrice($product, $v['id'], []);
        $_prices[] = $_p;
        $_in = $_in || !$product['track_stock'] || $v['stock'] > 0;
    }
    $schema['offers'] = ['@type' => 'AggregateOffer', 'priceCurrency' => 'VND', 'lowPrice' => min($_prices), 'highPrice' => max($_prices), 'offerCount' => count($_prices), 'availability' => $_avail($_in), 'url' => $schema['url']];
} else {
    $schema['offers'] = $_offer + ['price' => $unit, 'availability' => $_avail($product['in_stock'])];
}
if ($product['rating_count'] > 0) {
    $schema['aggregateRating'] = ['@type' => 'AggregateRating', 'ratingValue' => $product['rating'], 'reviewCount' => $product['rating_count'], 'bestRating' => 5, 'worstRating' => 1];
    $schema['review'] = [];
    foreach (array_slice($reviews, 0, 5) as $r) {
        $schema['review'][] = [
            '@type' => 'Review',
            'author' => ['@type' => 'Person', 'name' => $r['name'] !== '' ? $r['name'] : 'Khách hàng'],
            'datePublished' => date('Y-m-d', (int) $r['add_time']),
            'reviewRating' => ['@type' => 'Rating', 'ratingValue' => (int) $r['rating'], 'bestRating' => 5, 'worstRating' => 1],
            'reviewBody' => $_text((string) $r['content'], 1000)
        ];
    }
    if (empty($schema['review'])) {
        unset($schema['review']);
    }
}
unset($_abs, $_avail, $_text, $_desc, $_offer, $_prices, $_in, $_p);

$contents = vs_theme('detail.tpl', [
    'SCHEMA' => (string) json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_INVALID_UTF8_SUBSTITUTE),
    'P' => $product,
    'OPT1' => $opt1_list,
    'OPT2' => $opt2_list,
    'SEL' => $sel,
    'DEFAULT_VARIANT' => $default_variant,
    'UNIT' => $unit,
    'PCT' => $member_pct,
    'PCT_LABEL' => $member_label,
    'DISCOUNT' => $discount = ($member_pct > 0 ? (int) round($unit * $member_pct / 100) : 0),
    'START_TOTAL' => ($unit - $discount) * max(1, (int) $product['min_qty']),
    'REVIEWS' => $reviews,
    'DIST' => $dist,
    'CAN_REVIEW' => $can_review,
    'RELATED' => $related,
    'JS_DATA' => json_encode($js_data, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP),
    'ADD_ACTION' => Shop::url($module_name, Shop::op($module_name, 'cart')),
    'REVIEW_ACTION' => $product_link,
    'LOGIN_LINK' => NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=users&amp;' . NV_OP_VARIABLE . '=login&amp;nv_redirect=' . nv_redirect_encrypt(NV_MY_DOMAIN . $product_link)
], 'products');

vs_output($contents);
