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

/**
 * Dựng giao diện từ một tệp tpl của module, kèm các biến dùng chung
 */
function vs_theme(string $file, array $data, string $active = ''): string
{
    global $module_name, $vs_config, $vs_cats, $user_info, $op;

    $tpl = Shop::tpl($module_name, $file);
    [$pct, $label] = Shop::memberDiscount($module_name);
    $tpl->assign('CONFIG', $vs_config);
    $tpl->assign('IS_USER', defined('NV_IS_USER'));
    $tpl->assign('USER', defined('NV_IS_USER') ? ['name' => $user_info['full_name'] ?? $user_info['username'], 'email' => $user_info['email']] : []);
    $tpl->assign('MEMBER_PCT', $pct);
    $tpl->assign('MEMBER_LABEL', $label);
    $tpl->assign('CHECKSS', csrf_create($module_name . '_shop'));
    $tpl->assign('HOME_LINK', Shop::link($module_name));
    $tpl->assign('CART_LINK', Shop::link($module_name, Shop::op($module_name, 'cart')));
    $tpl->assign('CART_URL', Shop::url($module_name, Shop::op($module_name, 'cart')));
    $tpl->assign('CHECKOUT_LINK', Shop::link($module_name, Shop::op($module_name, 'checkout')));
    $tpl->assign('MYORDERS_LINK', Shop::link($module_name, Shop::op($module_name, 'myorders')));
    $tpl->assign('WISH_LINK', Shop::link($module_name, Shop::op($module_name, 'wishlist')));
    $tpl->assign('WISH_URL', Shop::url($module_name, Shop::op($module_name, 'wishlist')));
    $tpl->assign('SEARCH_URL', Shop::url($module_name, 'search'));
    $tpl->assign('PROMO_LINK', Shop::link($module_name, '', ['promo' => 1]));
    $tpl->assign('ALL_LINK', Shop::link($module_name, '', ['view' => 'grid']));
    $tpl->assign('FLASH', vs_flash());
    if ($file !== 'nav.tpl' and $file !== 'card.tpl') {
        $tpl->assign('NAV', vs_nav($active ?: $op));
        $tpl->assign('FOOTER', vs_theme_part('footer_strip.tpl'));
    }
    foreach ($data as $key => $value) {
        $tpl->assign($key, $value);
    }

    return $tpl->fetch($file);
}

/**
 * Phần nhỏ không có thanh điều hướng
 */
function vs_theme_part(string $file, array $data = []): string
{
    global $module_name, $vs_config;

    $tpl = Shop::tpl($module_name, $file);
    $tpl->assign('CONFIG', $vs_config);
    foreach ($data as $key => $value) {
        $tpl->assign($key, $value);
    }

    return $tpl->fetch($file);
}

/**
 * Thanh điều hướng của cửa hàng: trang chủ, sản phẩm, ưu đãi, đơn hàng, giỏ hàng
 */
function vs_nav(string $active): string
{
    global $module_name, $nv_Request;

    if ($active == 'main') {
        $active = $nv_Request->get_int('promo', 'get', 0) ? 'promo' : ($nv_Request->isset_request('view', 'get') || $nv_Request->isset_request('q', 'get') ? 'products' : 'main');
    }

    return vs_theme_part('nav.tpl', [
        'ACTIVE' => $active,
        'HOME_LINK' => Shop::link($module_name),
        'ALL_LINK' => Shop::link($module_name, '', ['view' => 'grid']),
        'PROMO_LINK' => Shop::link($module_name, '', ['promo' => 1]),
        'MYORDERS_LINK' => Shop::link($module_name, Shop::op($module_name, 'myorders')),
        'CART_LINK' => Shop::link($module_name, Shop::op($module_name, 'cart')),
        'CART_COUNT' => Shop::cartCount($module_name),
        'IS_USER' => defined('NV_IS_USER'),
        'WISH_LINK' => Shop::link($module_name, Shop::op($module_name, 'wishlist')),
        'WISH_COUNT' => count(Shop::wishIds($module_name)),
        'SEARCH_URL' => Shop::url($module_name, 'search'),
        'ACTION' => vs_form_action(Shop::link($module_name))
    ]);
}

/**
 * Tách địa chỉ form GET: [đường dẫn, các ô ẩn] để form chạy cả khi tắt rewrite
 */
function vs_form_action(string $link): array
{
    $action = explode('?', str_replace('&amp;', '&', nv_url_rewrite($link, true)), 2);
    parse_str($action[1] ?? '', $hidden);

    return ['url' => $action[0], 'hidden' => $hidden];
}

/**
 * Giá hiển thị cho thành viên có giảm giá nhóm
 */
function vs_member_price(array $product, float $pct): int
{
    if ($pct <= 0 or !empty($product['no_group_discount'])) {
        return (int) $product['price'];
    }

    return (int) round($product['price'] * (100 - $pct) / 100);
}

/**
 * Thêm giá thành viên cho danh sách sản phẩm
 */
function vs_with_member_price(array $list): array
{
    global $module_name;

    return Shop::withMemberPrice($module_name, $list);
}
