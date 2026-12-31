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
$page_title = $nv_Lang->getModule('myorders_title');
$array_mod_title[] = ['catid' => 0, 'title' => $page_title, 'link' => Shop::link($module_name, Shop::op($module_name, 'myorders'))];
$base = Shop::link($module_name, Shop::op($module_name, 'myorders'));

// Khách chưa đăng nhập: tra cứu đơn bằng mã đơn và số điện thoại hoặc email
if (!defined('NV_IS_USER')) {
    $lookup = ['code' => strtoupper($nv_Request->get_title('code', 'post', '')), 'contact' => $nv_Request->get_title('contact', 'post', '')];
    $error = '';
    if ($nv_Request->get_title('action', 'post', '') === 'lookup') {
        $order = Shop::order($module_name, 0, $lookup['code']);
        $contact = trim($lookup['contact']);
        if (!vs_check_csrf()) {
            $error = $nv_Lang->getGlobal('error_checkss');
        } elseif (!empty($order) and !$order['userid'] and $contact !== '' and (strcasecmp($order['email'], $contact) === 0 or preg_replace('/[^0-9]/', '', $order['phone']) === preg_replace('/[^0-9]/', '', $contact))) {
            vs_respond(['status' => 'success', 'redirect' => str_replace('&amp;', '&', nv_url_rewrite(Shop::orderLink($module_name, $order), true))]);
        } else {
            $error = $nv_Lang->getModule('lookup_not_found');
        }
        vs_is_ajax() && nv_jsonOutput(['status' => 'error', 'mess' => $error]);
    }
    // Đơn đã đặt trong phiên này
    $recent = [];
    foreach (array_filter(explode(',', $nv_Request->get_string('shop_guest_orders', 'session', ''))) as $pair) {
        [$c, $tk] = array_pad(explode(':', $pair, 2), 2, '');
        $o = Shop::order($module_name, 0, $c);
        if (Shop::canView($o, $tk)) {
            $o['link'] = Shop::orderLink($module_name, $o);
            $recent[] = $o;
        }
    }
    $contents = vs_theme('lookup.tpl', [
        'LOOKUP' => $lookup,
        'ERROR' => $error,
        'RECENT' => array_reverse($recent),
        'ACTION' => Shop::url($module_name, Shop::op($module_name, 'myorders')),
        'LOGIN_LINK' => NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=users&amp;' . NV_OP_VARIABLE . '=login&amp;nv_redirect=' . nv_redirect_encrypt(NV_MY_DOMAIN . Shop::url($module_name, Shop::op($module_name, 'myorders')))
    ], 'myorders');
    vs_output($contents);
}

$uid = (int) $user_info['userid'];
// Đồng bộ các đơn đang chờ trả qua cổng thanh toán (addon), phòng khi báo tự động của cổng chưa tới
foreach ($db->query('SELECT * FROM ' . $t . "_orders WHERE userid = " . $uid . " AND status = 'pending' AND pay_method NOT IN ('cod', 'bank') LIMIT 20")->fetchAll() as $_row) {
    Shop::syncPayment($module_name, Shop::prepareOrder($module_name, $_row));
}

$tabs = [
    'all' => [],
    'pending' => ['pending'],
    'processing' => ['paid', 'processing'],
    'shipping' => ['shipping'],
    'completed' => ['completed'],
    'cancelled' => ['cancelled', 'refunded']
];
$tab = $nv_Request->get_title('tab', 'get', 'all');
isset($tabs[$tab]) || $tab = 'all';
$q = nv_substr(trim($nv_Request->get_title('q', 'get', '')), 0, 100);
$page = max(1, $nv_Request->get_page('page', 'get', 1));
$per_page = 10;

// Thống kê
$counts = $db->query('SELECT status, COUNT(*) n, SUM(total) s FROM ' . $t . '_orders WHERE userid = ' . $uid . ' GROUP BY status')->fetchAll(PDO::FETCH_UNIQUE);
$tab_counts = [];
foreach ($tabs as $k => $sts) {
    $tab_counts[$k] = $k == 'all' ? array_sum(array_map(fn ($r) => (int) $r['n'], $counts)) : array_sum(array_map(fn ($s) => (int) ($counts[$s]['n'] ?? 0), $sts));
}
$spent = 0;
foreach (['paid', 'processing', 'shipping', 'completed'] as $_s) {
    $spent += (int) ($counts[$_s]['s'] ?? 0);
}
$stats = [
    'bought' => $tab_counts['all'] - $tab_counts['cancelled'],
    'shipping' => $tab_counts['shipping'],
    'completed' => $tab_counts['completed'],
    'spent' => $spent
];

$where = 'o.userid = ' . $uid;
$params = [];
$tabs[$tab] && $where .= " AND o.status IN ('" . implode("','", $tabs[$tab]) . "')";
if ($q !== '') {
    $where .= ' AND (o.code LIKE :q1 OR EXISTS (SELECT 1 FROM ' . $t . '_items i WHERE i.order_id = o.id AND i.title LIKE :q2))';
    foreach ([':q1', ':q2'] as $_k) {
        $params[$_k] = '%' . addcslashes($q, '%_\\') . '%';
    }
}
$stmt = $db->prepare('SELECT COUNT(*) FROM ' . $t . '_orders o WHERE ' . $where);
$stmt->execute($params);
$total = (int) $stmt->fetchColumn();
$stmt = $db->prepare('SELECT o.* FROM ' . $t . '_orders o WHERE ' . $where . ' ORDER BY o.id DESC LIMIT ' . (($page - 1) * $per_page) . ', ' . $per_page);
$stmt->execute($params);
$orders = [];
while ($row = $stmt->fetch()) {
    $o = Shop::prepareOrder($module_name, $row);
    $o['items'] = Shop::items($module_name, $o['id']);
    $o['link'] = Shop::orderLink($module_name, $o);
    $o['invoice_link'] = Shop::link($module_name, Shop::op($module_name, 'invoice'), ['code' => $o['code']]);
    $orders[] = $o;
}

$tab_links = [];
foreach (array_keys($tabs) as $k) {
    $tab_links[$k] = Shop::link($module_name, Shop::op($module_name, 'myorders'), ['tab' => $k != 'all' ? $k : '', 'q' => $q]);
}

$contents = vs_theme('myorders.tpl', [
    'ORDERS' => $orders,
    'STATS' => $stats,
    'TAB' => $tab,
    'TAB_COUNTS' => $tab_counts,
    'TAB_LINKS' => $tab_links,
    'Q' => $q,
    'FORM' => vs_form_action($base),
    'PAGES' => nv_generate_page(Shop::link($module_name, Shop::op($module_name, 'myorders'), ['tab' => $tab != 'all' ? $tab : '', 'q' => $q]), $total, $per_page, $page),
    'CART_ACTION' => Shop::url($module_name, Shop::op($module_name, 'cart')),
    'ADDON_HTML' => \NukeViet\Module\shop\Shared\Addon::html($module_name, 'myorders_top')
], 'myorders');

vs_output($contents);
