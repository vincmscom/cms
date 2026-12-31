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

use NukeViet\Module\shop\Shared\Payment;
use NukeViet\Module\shop\Shared\Shop;

$code = $nv_Request->get_title('code', 'get,post', '');
$token = $nv_Request->get_title('t', 'get,post', '');
$order = $code !== '' ? Shop::order($module_name, 0, $code) : [];
if (!Shop::canView($order, $token)) {
    // Thành viên chưa đăng nhập mở link đơn: mời đăng nhập
    if (!empty($order) and $order['userid'] and !defined('NV_IS_USER')) {
        nv_redirect_location(NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=users&' . NV_OP_VARIABLE . '=login&nv_redirect=' . nv_redirect_encrypt(NV_MY_DOMAIN . $_SERVER['REQUEST_URI']));
    }
    nv_error404();
}
$order_url = str_replace('&amp;', '&', nv_url_rewrite(Shop::orderLink($module_name, $order), true));
$order = Shop::syncPayment($module_name, $order);

// Trang hỏi định kỳ khi đang chờ thanh toán
if ($nv_Request->isset_request('check', 'get')) {
    nv_jsonOutput(['status' => $order['status'], 'paid' => $order['is_paid']]);
}

$action = $nv_Request->get_title('action', 'post', '');
if ($action !== '') {
    if (!vs_check_csrf()) {
        vs_respond(['status' => 'error', 'mess' => $nv_Lang->getGlobal('error_checkss')], $order_url);
    }
    if ($action == 'cancel') {
        try {
            Shop::cancelByCustomer($module_name, $order, nv_substr($nv_Request->get_title('reason', 'post', ''), 0, 200));
            vs_respond(['status' => 'success', 'mess' => $nv_Lang->getModule('order_cancelled'), 'redirect' => $order_url]);
        } catch (RuntimeException $e) {
            vs_respond(['status' => 'error', 'mess' => $e->getMessage()], $order_url);
        }
    }
    if ($action == 'pay') {
        try {
            vs_respond(['status' => 'success', 'redirect' => Shop::payUrl($module_name, $order) ?: $order_url]);
        } catch (Throwable $e) {
            vs_respond(['status' => 'error', 'mess' => $e->getMessage()], $order_url);
        }
    }
    vs_respond(['status' => 'error', 'mess' => 'Unknown action'], $order_url);
}

$items = Shop::items($module_name, $order['id']);
$logs = Shop::logs($module_name, $order['id']);

$page_title = $nv_Lang->getModule('order_title', $order['code']);
$array_mod_title[] = ['catid' => 0, 'title' => $nv_Lang->getModule('myorders_title'), 'link' => Shop::link($module_name, Shop::op($module_name, 'myorders'))];
$array_mod_title[] = ['catid' => 0, 'title' => $order['code'], 'link' => Shop::orderLink($module_name, $order)];

$query = ['code' => $order['code']] + ($order['userid'] ? [] : ['t' => $order['token']]);
$contents = vs_theme('order.tpl', [
    'ORDER' => $order,
    'ITEMS' => $items,
    'ADDON_HTML' => \NukeViet\Module\shop\Shared\Addon::html($module_name, 'order_summary', ['order' => $order]),
    'TIMELINE' => Shop::timeline($order, $logs),
    'LOGS' => $logs,
    'ACTION' => $order_url,
    'INVOICE_LINK' => Shop::link($module_name, Shop::op($module_name, 'invoice'), $query),
    'CHECK_URL' => Shop::url($module_name, Shop::op($module_name, 'order'), $query + ['check' => 1]),
    'CART_ACTION' => Shop::url($module_name, Shop::op($module_name, 'cart')),
    'EXPIRE_TEXT' => ($order['can_pay'] and $order['pay_expire']) ? nv_date('H:i d/m/Y', $order['pay_expire']) : '',
    // Hướng dẫn trả tiền của hình thức thanh toán (số tài khoản, mã QR...) khi đơn còn chờ trả
    'PAY_INFO' => $order['can_pay'] ? Payment::of($module_name, $order['pay_method'])->orderInfo($module_name, $order) : '',
    // Có cổng thanh toán trực tuyến để bấm "Thanh toán ngay" (chuyển khoản tay thì không)
    // Cổng trả ngay trên trang đơn (mã QR chuyển khoản) khai báo inline() = true: không hiện nút "Thanh toán ngay"
    'CAN_START' => $order['can_pay'] && !in_array($order['pay_method'], ['cod', 'bank'], true) && !(method_exists($vs_pay = Payment::of($module_name, $order['pay_method']), 'inline') && $vs_pay->inline()),
    'JUST_PLACED' => $order['add_time'] > NV_CURRENTTIME - 1800,
    'STEP' => ($order['is_paid'] or $order['is_cod']) ? 4 : 3,
    'STEP_NOTE' => ($order['is_paid'] or $order['is_cod']) ? $nv_Lang->getModule('step_done') : $nv_Lang->getModule('step_doing')
], 'myorders');

vs_output($contents);
