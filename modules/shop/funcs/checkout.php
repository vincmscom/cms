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

use NukeViet\Module\shop\Shared\Area;
use NukeViet\Module\shop\Shared\CarrierApiInterface;
use NukeViet\Module\shop\Shared\Payment;
use NukeViet\Module\shop\Shared\Shipping;
use NukeViet\Module\shop\Shared\Shop;

$t = Shop::table($module_name);
$checkout_url = Shop::url($module_name, Shop::op($module_name, 'checkout'));
$cart_url = Shop::url($module_name, Shop::op($module_name, 'cart'));
$is_user = defined('NV_IS_USER');

// Khách chưa đăng nhập: chỉ mua được khi cửa hàng cho phép
if (!$is_user and !$vs_config['guest_checkout']) {
    nv_redirect_location(NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=users&' . NV_OP_VARIABLE . '=login&nv_redirect=' . nv_redirect_encrypt(NV_MY_DOMAIN . $checkout_url));
}

$lines = Shop::cartLines($module_name, true);
if (empty($lines)) {
    vs_respond(['status' => 'error', 'mess' => $nv_Lang->getModule('cart_empty_checkout')], $cart_url);
}
foreach ($lines as $line) {
    if ($line['error'] !== '') {
        vs_respond(['status' => 'error', 'mess' => $nv_Lang->getModule('cart_has_error')], $cart_url);
    }
}

$ships = Shop::shippingMethods($module_name);
// Phương thức của hãng có API (GHN...): khách chọn tỉnh, quận huyện, phường xã để hãng báo giá
foreach ($ships as $id => $s) {
    $c = Shipping::carrier($module_name, $s['carrier']);
    $ships[$id]['api'] = ($c instanceof CarrierApiInterface and $c->ready()) ? 1 : 0;
}

// Danh sách địa chỉ 2 cấp dùng chung (Quản trị → Vận chuyển nạp từ hãng). Có danh sách thì khách chọn tỉnh/thành, phường/xã
$area_ready = Area::count($module_name) > 0;

// Gọi bằng JavaScript: phường xã của một tỉnh, phí và thời gian giao của mọi phương thức theo địa chỉ đã chọn
$ajax_action = $nv_Request->get_title('action', 'get', '');
if (vs_is_ajax() and in_array($ajax_action, ['areas', 'quote'], true)) {
    $area = Area::pick($module_name, $nv_Request->get_int('p', 'get', 0), $nv_Request->get_int('w', 'get', 0));
    $out = ['status' => 'success', 'wards' => Area::wards($module_name, (int) ($area['province_id'] ?? 0)), 'complete' => Area::complete($area), 'methods' => []];
    foreach ($ships as $id => $s) {
        $tt = Shop::totals($module_name, $lines, Shop::sessionCoupon($module_name), $s, ['ship_area' => $area]);
        $out['methods'][$id] = ['fee' => $tt['ship_fee'], 'total' => $tt['total'], 'ok' => $tt['ship_quote']['ok'] ?? true, 'eta' => $tt['ship_quote']['eta'] ?? ''];
    }
    nv_jsonOutput($out);
}
$pay_objects = Payment::methods($module_name, $is_user);
$methods = array_keys($pay_objects);
$pay_list = [];
foreach ($pay_objects as $code => $p) {
    $pay_list[] = ['code' => $code, 'title' => $p->title(), 'note' => $p->note($module_name, $is_user)];
}

// Thông tin điền sẵn: tài khoản và đơn gần nhất
$form = [
    'name' => '', 'phone' => '', 'email' => '', 'address' => '', 'note' => '', 'area_province' => 0, 'area_ward' => 0, 'ship' => (int) array_key_first($ships),
    'vat' => 0, 'company_name' => '', 'company_tax' => '', 'company_address' => '', 'company_email' => '', 'pay_method' => $methods[0] ?? ''
];
if ($is_user) {
    $form['name'] = $user_info['full_name'] ?? $user_info['username'];
    $form['email'] = $user_info['email'];
    try {
        $form['phone'] = (string) $db->query('SELECT phone FROM ' . NV_USERS_GLOBALTABLE . '_info WHERE userid = ' . (int) $user_info['userid'])->fetchColumn();
    } catch (Throwable $e) {
        $form['phone'] = '';
    }
    $last = $db->query('SELECT name, phone, email, address, ship_area, vat, company_name, company_tax, company_address, company_email FROM ' . $t . '_orders WHERE userid = ' . (int) $user_info['userid'] . ' ORDER BY id DESC LIMIT 1')->fetch();
    if (!empty($last)) {
        $la = (array) json_decode((string) $last['ship_area'], true);
        unset($last['ship_area']);
        $form['area_province'] = (int) ($la['province_id'] ?? 0);
        $form['area_ward'] = (int) ($la['ward_id'] ?? 0);
        foreach ($last as $k => $v) {
            if ($v !== '' and $v !== null and $k !== 'vat') {
                $form[$k] = $v;
            }
        }
    }
}

$errors = [];
if ($nv_Request->get_title('action', 'post', '') === 'place') {
    $form['name'] = nv_substr($nv_Request->get_title('name', 'post', ''), 0, 100);
    $form['phone'] = preg_replace('/[^0-9+]/', '', $nv_Request->get_title('phone', 'post', ''));
    $form['email'] = nv_substr($nv_Request->get_title('email', 'post', ''), 0, 100);
    $form['address'] = nv_substr($nv_Request->get_title('address', 'post', ''), 0, 255);
    $form['note'] = nv_substr($nv_Request->get_title('note', 'post', ''), 0, 500);
    $form['ship'] = $nv_Request->get_int('ship', 'post', 0);
    $form['area_province'] = $nv_Request->get_int('area_province', 'post', 0);
    $form['area_ward'] = $nv_Request->get_int('area_ward', 'post', 0);
    $form['vat'] = $nv_Request->get_int('vat', 'post', 0) ? 1 : 0;
    foreach (['company_name' => 250, 'company_tax' => 30, 'company_address' => 255, 'company_email' => 100] as $k => $len) {
        $form[$k] = nv_substr($nv_Request->get_title($k, 'post', ''), 0, $len);
    }
    $form['pay_method'] = $nv_Request->get_title('pay_method', 'post', '');

    if (!vs_check_csrf()) {
        $errors['form'] = $nv_Lang->getGlobal('error_checkss');
    }
    nv_strlen($form['name']) < 2 && $errors['name'] = $nv_Lang->getModule('err_name');
    !preg_match('/^\+?[0-9]{9,15}$/', $form['phone']) && $errors['phone'] = $nv_Lang->getModule('err_phone');
    if ($form['email'] !== '' or !$is_user) {
        nv_check_valid_email($form['email']) !== '' && $errors['email'] = $nv_Lang->getModule('err_email');
    }
    nv_strlen($form['address']) < 8 && $errors['address'] = $nv_Lang->getModule('err_address');
    !isset($ships[$form['ship']]) && $errors['ship'] = $nv_Lang->getModule('err_ship');
    $ship_area = $area_ready ? Area::pick($module_name, $form['area_province'], $form['area_ward']) : [];
    // Hãng có API cần đủ tỉnh/thành và phường/xã để báo giá, tạo vận đơn
    if (isset($ships[$form['ship']]) and $ships[$form['ship']]['api'] and $area_ready and !Area::complete($ship_area)) {
        $errors['area'] = $nv_Lang->getModule('err_area');
    }
    if ($form['vat']) {
        nv_strlen($form['company_name']) < 3 && $errors['company_name'] = $nv_Lang->getModule('err_company_name');
        !preg_match('/^[0-9]{10}(\-[0-9]{3})?$|^[0-9]{12,13}$/', $form['company_tax']) && $errors['company_tax'] = $nv_Lang->getModule('err_company_tax');
        nv_strlen($form['company_address']) < 8 && $errors['company_address'] = $nv_Lang->getModule('err_address');
        $form['company_email'] !== '' && nv_check_valid_email($form['company_email']) !== '' && $errors['company_email'] = $nv_Lang->getModule('err_email');
    }
    if (!in_array($form['pay_method'], $methods, true)) {
        $errors['pay_method'] = $nv_Lang->getModule(empty($methods) ? 'err_no_pay_method' : 'err_pay_method');
    }

    if (empty($errors)) {
        $ship = $ships[$form['ship']];
        $totals = Shop::totals($module_name, $lines, Shop::sessionCoupon($module_name), $ship, ['address' => $form['address'], 'ship_area' => $ship_area]);
        // Mã giảm giá hết hiệu lực lúc đặt thì bỏ mã, báo khách xem lại tổng tiền
        if ($totals['coupon_input'] !== '' and $totals['coupon_error'] !== '') {
            Shop::sessionCoupon($module_name, '');
            $errors['form'] = $totals['coupon_error'];
        }
        // Hãng báo không giao tới địa chỉ này (phương thức đã ẩn ở trang thanh toán): không nhận đơn với phí tạm tính
        if (isset($totals['ship_quote']['ok']) and !$totals['ship_quote']['ok']) {
            $errors['ship'] = $nv_Lang->getModule('err_ship_area') . ($totals['ship_quote']['note'] !== '' ? ' (' . nv_htmlspecialchars(strip_tags((string) $totals['ship_quote']['note'])) . ')' : '');
            $errors['form'] = $errors['ship'];
        }
    }

    if (empty($errors)) {
        try {
            $order = Shop::createOrder($module_name, array_merge($form, ['userid' => $is_user ? (int) $user_info['userid'] : 0, 'ship' => $ship, 'ship_area' => $ship_area]), $lines, $totals);
            Shop::sessionCoupon($module_name, '');
            // Khách chưa đăng nhập: nhớ các đơn trong phiên để xem lại
            if (!$is_user) {
                $mine = array_filter(explode(',', $nv_Request->get_string('shop_guest_orders', 'session', '')));
                $mine[] = $order['code'] . ':' . $order['token'];
                $nv_Request->set_Session('shop_guest_orders', implode(',', array_slice($mine, -10)));
            }
            $order_url = str_replace('&amp;', '&', nv_url_rewrite(Shop::orderLink($module_name, $order), true));
            $redirect = $order_url;
            try {
                if ($order['total'] <= 0) {
                    $order = Shop::setStatus($module_name, $order, Shop::PAID, $nv_Lang->getModule('log_zero_total'));
                } elseif ($form['pay_method'] === 'cod') {
                    // Thanh toán khi nhận hàng: chuyển ngay sang xử lý, không chờ trả trước
                    $order = Shop::setStatus($module_name, $order, Shop::PROCESSING, $nv_Lang->getModule('log_cod'));
                } else {
                    // Cổng thanh toán quyết định: trả ngay (ví dụ trừ số dư), sang trang thanh toán, hoặc ở lại trang đơn
                    $redirect = Shop::payUrl($module_name, $order) ?: $order_url;
                }
            } catch (Throwable $e) {
                trigger_error('shop pay: ' . $e->getMessage());
                $nv_Request->set_Session('shop_flash', json_encode(['type' => 'warning', 'mess' => $nv_Lang->getModule('err_pay_later')], JSON_UNESCAPED_UNICODE));
            }
            vs_respond(['status' => 'success', 'redirect' => $redirect], $order_url);
        } catch (PDOException $e) {
            // Lỗi cơ sở dữ liệu: ghi nhật ký, không đưa chi tiết kỹ thuật ra cho khách
            trigger_error('shop order: ' . $e->getMessage());
            $errors['form'] = $nv_Lang->getModule('err_order_failed');
        } catch (RuntimeException $e) {
            $errors['form'] = $e->getMessage();
        }
    }
    if (vs_is_ajax()) {
        nv_jsonOutput(['status' => 'error', 'mess' => $errors['form'] ?? reset($errors), 'errors' => $errors]);
    }
}

$current_ship = $ships[$form['ship']] ?? (reset($ships) ?: []);
// Danh sách tỉnh, huyện, xã: hiện sẵn cho phương thức đang chọn (dùng được cả khi tắt JavaScript)
$cur_area = $area_ready ? Area::pick($module_name, $form['area_province'], $form['area_ward']) : [];
$totals = Shop::totals($module_name, $lines, Shop::sessionCoupon($module_name), $current_ship, ['ship_area' => $cur_area]);
$ship_quotes = [];
$ship_info = [];
foreach ($ships as $id => $s) {
    $q = Shop::totals($module_name, $lines, Shop::sessionCoupon($module_name), $s, ['ship_area' => $cur_area]);
    $ship_quotes[$id] = $q['ship_fee'];
    $ship_info[$id] = ['ok' => $q['ship_quote']['ok'] ?? true, 'eta' => $q['ship_quote']['eta'] ?? ''];
}

$page_title = $nv_Lang->getModule('checkout_title');
$array_mod_title[] = ['catid' => 0, 'title' => $nv_Lang->getModule('cart_title'), 'link' => Shop::link($module_name, Shop::op($module_name, 'cart'))];
$array_mod_title[] = ['catid' => 0, 'title' => $page_title, 'link' => Shop::link($module_name, Shop::op($module_name, 'checkout'))];

$contents = vs_theme('checkout.tpl', [
    'LINES' => $lines,
    'TOTALS' => $totals,
    'FORM' => $form,
    'ERRORS' => $errors,
    'SHIPS' => $ships,
    'SHIP_QUOTES' => $ship_quotes,
    'SHIP_INFO' => $ship_info,
    'AREA_READY' => $area_ready,
    'PROVINCES' => $area_ready ? Area::provinces($module_name) : [],
    'WARDS' => $area_ready ? Area::wards($module_name, (int) ($cur_area['province_id'] ?? 0)) : [],
    'AREA_URL' => str_replace('&amp;', '&', $checkout_url),
    'PAY_LIST' => $pay_list,
    'ACTION' => $checkout_url,
    'BASE_TOTAL' => $totals['total'] - $totals['ship_fee'],
    'ADDON_HTML' => \NukeViet\Module\shop\Shared\Addon::html($module_name, 'checkout_summary', ['totals' => $totals, 'lines' => $lines]),
    'LOGIN_LINK' => NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=users&amp;' . NV_OP_VARIABLE . '=login&amp;nv_redirect=' . nv_redirect_encrypt(NV_MY_DOMAIN . $checkout_url)
], 'cart');

vs_output($contents);
