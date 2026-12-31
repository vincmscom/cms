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

$t = Shop::table($module_name);
$cart_url = Shop::url($module_name, Shop::op($module_name, 'cart'));

/**
 * Phần thân trang giỏ hàng (dùng lại khi cập nhật bằng JavaScript)
 */
function vs_cart_body(): string
{
    global $module_name, $vs_config;

    $lines = Shop::cartLines($module_name);
    $checked = array_values(array_filter($lines, fn ($l) => $l['checked']));
    $totals = Shop::totals($module_name, $checked, Shop::sessionCoupon($module_name));
    $all_checked = !empty($lines) && count($checked) == count($lines);
    $has_error = !empty(array_filter($checked, fn ($l) => $l['error'] !== ''));

    return vs_theme('cart_body.tpl', [
        'LINES' => $lines,
        'TOTALS' => $totals,
        'ALL_CHECKED' => $all_checked,
        'CHECKED_COUNT' => count($checked),
        'HAS_ERROR' => $has_error,
        'ACTION' => Shop::url($module_name, Shop::op($module_name, 'cart')),
        'MEMBER' => Shop::memberDiscount($module_name),
        'ADDON_HTML' => \NukeViet\Module\shop\Shared\Addon::html($module_name, 'cart_summary', ['totals' => $totals, 'lines' => $checked])
    ]);
}

/**
 * Giỏ hàng thu gọn cho block và nút giỏ hàng
 */
function vs_cart_mini(): array
{
    global $module_name;

    $lines = Shop::cartLines($module_name);
    $totals = Shop::totals($module_name, $lines);

    $out = [];
    foreach (array_slice($lines, 0, 5) as $l) {
        $l['error'] !== 'missing' && $out[] = ['title' => html_entity_decode($l['product']['title'], ENT_QUOTES, 'UTF-8'), 'qty' => $l['qty'], 'total' => Shop::money($l['total']), 'image' => $l['image']];
    }

    return ['count' => $totals['qty'], 'subtotal' => Shop::money($totals['subtotal'] - $totals['group_discount']), 'lines' => $out];
}

$action = $nv_Request->get_title('action', 'post', '');
if ($action !== '') {
    if (!vs_check_csrf()) {
        vs_respond(['status' => 'error', 'mess' => $nv_Lang->getGlobal('error_checkss')]);
    }
    $res = ['status' => 'success', 'mess' => ''];
    $back = '';
    switch ($action) {
        case 'add':
        case 'buy':
            $pid = $nv_Request->get_int('product_id', 'post', 0);
            $vid = $nv_Request->get_int('variant_id', 'post', 0);
            $product = Shop::product($module_name, $pid);
            // Tìm phiên bản theo giá trị hai trục khách chọn (đúng cả khi trình duyệt tắt JavaScript)
            $o1 = $nv_Request->get_title('opt1', 'post', '');
            $o2 = $nv_Request->get_title('opt2', 'post', '');
            if (!empty($product['variants']) and ($o1 !== '' or $o2 !== '')) {
                foreach ($product['variants'] as $v) {
                    if (($v['opt1'] === '' or $v['opt1'] === $o1) and ($v['opt2'] === '' or $v['opt2'] === $o2)) {
                        $vid = $v['id'];
                        break;
                    }
                }
            }
            $addon_ids = array_values(array_map('intval', $nv_Request->get_typed_array('addon', 'post', 'int', [])));
            $qty = max(1, $nv_Request->get_int('qty', 'post', 1));
            $back = !empty($product) ? Shop::url($module_name, ($product['cat']['alias'] ?? 'p') . '/' . $product['alias']) : '';
            $error = Shop::cartAdd($module_name, $pid, $vid, $addon_ids, $qty);
            if ($error !== '') {
                $res = ['status' => 'error', 'mess' => $error];
                break;
            }
            if ($action == 'buy') {
                // Mua ngay: chỉ thanh toán món này
                $owner = Shop::cartOwner();
                [, , , $picked] = Shop::unitPrice($product, $vid, $addon_ids);
                $stmt = $db->prepare('UPDATE ' . $t . '_cart SET checked = IF(product_id = :pid AND variant_id = :vid AND addons = :addons, 1, 0) WHERE owner = :owner');
                $stmt->execute([':pid' => $pid, ':vid' => $vid, ':addons' => implode(',', $picked['addons']), ':owner' => $owner]);
                $res['redirect'] = Shop::url($module_name, Shop::op($module_name, 'checkout'));
            } else {
                $res['mess'] = $nv_Lang->getModule('added_to_cart', $product['title']);
                $res['redirect'] = $nv_Request->get_int('go_cart', 'post', 0) ? $cart_url : $back;
            }
            break;

        case 'qty':
        case 'check':
        case 'remove':
            $id = $nv_Request->get_int('id', 'post', 0);
            $value = $action == 'qty' ? $nv_Request->get_int('qty', 'post', 1) : $nv_Request->get_int('value', 'post', 0);
            // Nút cộng trừ khi không có JavaScript
            $step = $nv_Request->get_title('step', 'post', '');
            $step === 'plus' && $value++;
            $step === 'minus' && $value--;
            $error = Shop::cartUpdate($module_name, $id, $action, $value);
            $error !== '' && $res = ['status' => 'error', 'mess' => $error];
            break;

        case 'check_all':
            Shop::cartUpdate($module_name, 0, 'check_all', $nv_Request->get_int('value', 'post', 0));
            break;

        case 'remove_checked':
            Shop::cartUpdate($module_name, 0, 'remove_checked');
            break;

        case 'coupon':
            $code = strtoupper(nv_substr(trim($nv_Request->get_title('coupon', 'post', '')), 0, 30));
            if ($code === '') {
                Shop::sessionCoupon($module_name, '');
                break;
            }
            $lines = array_values(array_filter(Shop::cartLines($module_name, true), fn ($l) => $l['error'] === ''));
            $totals = Shop::totals($module_name, $lines, $code);
            if ($totals['coupon_error'] !== '') {
                $res = ['status' => 'error', 'mess' => $totals['coupon_error']];
            } else {
                Shop::sessionCoupon($module_name, $code);
                $res['mess'] = $nv_Lang->getModule('coupon_applied', $code);
            }
            break;

        case 'coupon_remove':
            Shop::sessionCoupon($module_name, '');
            break;

        case 'addon':
            // Thao tác của addon trên giỏ hàng (dùng điểm...)
            $res = \NukeViet\Module\shop\Shared\Addon::cartAction($module_name, $nv_Request->get_title('addon', 'post', ''), $nv_Request->get_title('act', 'post', ''));
            break;

        case 'reorder':
            // Mua lại: thêm các món của đơn cũ vào giỏ
            $order = Shop::order($module_name, 0, $nv_Request->get_title('code', 'post', ''));
            if (!Shop::canView($order, $nv_Request->get_title('t', 'post', ''))) {
                $res = ['status' => 'error', 'mess' => $nv_Lang->getModule('err_order_missing')];
                break;
            }
            $db->query('UPDATE ' . $t . '_cart SET checked = 0 WHERE owner = ' . $db->quote(Shop::cartOwner()));
            $errors = [];
            foreach (Shop::items($module_name, $order['id']) as $item) {
                $p = Shop::product($module_name, (int) $item['product_id']);
                $addon_ids = [];
                foreach ($item['options'] as $opt) {
                    foreach ($p['addon_groups'] ?? [] as $g) {
                        foreach ($g['items'] as $a) {
                            if ($g['name'] === $opt['label'] and str_starts_with($opt['value'], $a['title'])) {
                                $addon_ids[] = $a['id'];
                            }
                        }
                    }
                }
                $err = Shop::cartAdd($module_name, (int) $item['product_id'], (int) $item['variant_id'], $addon_ids, (int) $item['qty']);
                $err !== '' && $errors[] = $item['title'] . ': ' . $err;
            }
            $res = ['status' => 'success', 'mess' => $errors ? implode('; ', $errors) : $nv_Lang->getModule('reorder_done'), 'redirect' => $cart_url];
            break;

        default:
            $res = ['status' => 'error', 'mess' => 'Unknown action'];
    }

    if (vs_is_ajax()) {
        $res += vs_cart_mini();
        $nv_Request->get_int('body', 'post', 0) && $res['html'] = vs_cart_body();
        nv_jsonOutput($res);
    }
    vs_respond($res, $back !== '' ? $back : $cart_url);
}

// Giỏ hàng thu gọn (block giỏ hàng làm mới sau khi thêm sản phẩm)
if ($nv_Request->isset_request('mini', 'get')) {
    nv_jsonOutput(['status' => 'success'] + vs_cart_mini());
}

$page_title = $nv_Lang->getModule('cart_title');
$array_mod_title[] = ['catid' => 0, 'title' => $page_title, 'link' => Shop::link($module_name, Shop::op($module_name, 'cart'))];

$contents = vs_theme('cart.tpl', ['BODY' => vs_cart_body()], 'cart');
vs_output($contents);
