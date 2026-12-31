<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */


if (!defined('NV_IS_FILE_ADMIN')) {
    exit('Stop!!!');
}

use NukeViet\Module\shop\Shared\Payment;
use NukeViet\Module\shop\Shared\Shop;

$page_title = $nv_Lang->getModule('orders');
$t = $vs_table;

[$filter, $where_sql, $params] = vs_admin_order_filter();
$page = max(1, $nv_Request->get_page('page', 'get', 1));
$per_page = 30;
$stmt = $db->prepare('SELECT COUNT(*) FROM ' . $t . '_orders WHERE ' . $where_sql);
$stmt->execute($params);
$total = (int) $stmt->fetchColumn();
$stmt = $db->prepare('SELECT * FROM ' . $t . '_orders WHERE ' . $where_sql . ' ORDER BY id DESC LIMIT ' . (($page - 1) * $per_page) . ', ' . $per_page);
$stmt->execute($params);
$orders = [];
while ($row = $stmt->fetch()) {
    $orders[] = Shop::prepareOrder($module_name, $row);
}

// Thống kê nhanh
// Doanh thu tính như trang Báo cáo doanh thu: lúc thanh toán, đơn COD lúc giao thành công
$paid_list = "'" . implode("','", Shop::REVENUE_STATUSES) . "'";
$today = strtotime('today');
$month = strtotime(date('Y-m-01'));
$stats = [
    'today' => (int) $db->query('SELECT COALESCE(SUM(total), 0) FROM ' . $t . '_orders WHERE status IN (' . $paid_list . ') AND ' . Shop::REVENUE_TIME . ' >= ' . $today)->fetchColumn(),
    'month' => (int) $db->query('SELECT COALESCE(SUM(total), 0) FROM ' . $t . '_orders WHERE status IN (' . $paid_list . ') AND ' . Shop::REVENUE_TIME . ' >= ' . $month)->fetchColumn(),
    'to_ship' => (int) $db->query('SELECT COUNT(*) FROM ' . $t . "_orders WHERE status IN ('paid','processing')")->fetchColumn(),
    'pending' => (int) $db->query('SELECT COUNT(*) FROM ' . $t . "_orders WHERE status = 'pending'")->fetchColumn(),
    'low_stock' => (int) $db->query('SELECT COUNT(*) FROM ' . $t . '_products p WHERE p.status = 1 AND p.track_stock = 1 AND ((NOT EXISTS (SELECT 1 FROM ' . $t . '_variants v WHERE v.product_id = p.id) AND p.stock <= ' . (int) $vs_config['low_stock'] . ') OR EXISTS (SELECT 1 FROM ' . $t . '_variants v WHERE v.product_id = p.id AND v.status = 1 AND v.stock <= ' . (int) $vs_config['low_stock'] . '))')->fetchColumn()
];
$counts = $db->query('SELECT status, COUNT(*) FROM ' . $t . '_orders GROUP BY status')->fetchAll(PDO::FETCH_KEY_PAIR);

$base = $vs_admin_url;
foreach (['status', 'q', 'from', 'to'] as $k) {
    $filter[$k] !== '' && $base .= '&' . $k . '=' . urlencode($filter[$k]);
}

$tpl = vs_admin_tpl('main.tpl');
$tpl->assign('ORDERS', $orders);
$tpl->assign('FILTER', $filter);
$tpl->assign('STATS', $stats);
$tpl->assign('COUNTS', $counts);
$tpl->assign('STATUSES', Shop::STATUSES);
$tpl->assign('TOTAL', $total);
$tpl->assign('PAY_READY', !empty(Payment::all($module_name)));
$tpl->assign('EXPORT_LINK', str_replace('&', '&amp;', str_replace($vs_admin_url, $vs_admin_url . '&' . NV_OP_VARIABLE . '=export', $base)));
$tpl->assign('PAGES', nv_generate_page(str_replace('&', '&amp;', $base), $total, $per_page, $page));
vs_admin_output($tpl->fetch('main.tpl'));
