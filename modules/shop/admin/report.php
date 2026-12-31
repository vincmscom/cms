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
use NukeViet\Module\shop\Shared\Xlsx;

// Báo cáo doanh thu: đơn đã thanh toán, đang xử lý, đang giao, đã giao; không tính đơn hủy, hoàn tiền.
// Mốc ngày là lúc thanh toán, đơn COD là lúc giao thành công (Shop::REVENUE_TIME)
$page_title = $nv_Lang->getModule('report_title');
$t = $vs_table;

$from = $nv_Request->get_title('from', 'get', '');
$to = $nv_Request->get_title('to', 'get', '');
preg_match('/^\d{4}-\d{2}-\d{2}$/', $from) || $from = date('Y-m-01');
preg_match('/^\d{4}-\d{2}-\d{2}$/', $to) || $to = date('Y-m-d');
$from_time = strtotime($from . ' 00:00:00');
$to_time = strtotime($to . ' 23:59:59');
if ($from_time === false or $to_time === false) {
    $from_time = strtotime(date('Y-m-01'));
    $to_time = strtotime('tomorrow') - 1;
}
if ($to_time < $from_time) {
    [$from_time, $to_time] = [strtotime(date('Y-m-d', $to_time) . ' 00:00:00'), strtotime(date('Y-m-d', $from_time) . ' 23:59:59')];
}
// Tối đa 3 năm mỗi lần xem
$from_time = max($from_time, $to_time - 3 * 366 * 86400);
$from = date('Y-m-d', $from_time);
$to = date('Y-m-d', $to_time);
$days = (int) round(($to_time - $from_time) / 86400);
$group = $nv_Request->get_title('group', 'get', '');
in_array($group, ['day', 'month'], true) || $group = $days > 62 ? 'month' : 'day';

$status_in = "'" . implode("','", Shop::REVENUE_STATUSES) . "'";
$where = 'status IN (' . $status_in . ') AND ' . Shop::REVENUE_TIME . ' BETWEEN ' . $from_time . ' AND ' . $to_time;

// Các kỳ trong khoảng ngày, kỳ không có đơn vẫn hiện số 0
$fmt = $group === 'month' ? 'Y-m' : 'Y-m-d';
$periods = [];
for ($ts = $from_time; $ts <= $to_time; $ts = $group === 'month' ? strtotime('first day of next month', strtotime(date('Y-m-01', $ts))) : strtotime('+1 day', $ts)) {
    $key = date($fmt, $ts);
    $periods[$key] ??= ['key' => $key, 'label' => $group === 'month' ? date('m/Y', $ts) : date('d/m/Y', $ts), 'weekday' => $group === 'day' ? (int) date('N', $ts) : 0, 'orders' => 0, 'subtotal' => 0, 'discount' => 0, 'ship' => 0, 'revenue' => 0];
}

$sum = ['orders' => 0, 'subtotal' => 0, 'discount' => 0, 'ship' => 0, 'revenue' => 0];
$by_pay = [];
$result = $db->query('SELECT pay_method, subtotal, group_discount, coupon_discount, extra_discount, ship_fee, total, ' . Shop::REVENUE_TIME . ' rt FROM ' . $t . '_orders WHERE ' . $where);
while ($row = $result->fetch()) {
    $key = date($fmt, (int) $row['rt']);
    if (!isset($periods[$key])) {
        continue;
    }
    $discount = (int) $row['group_discount'] + (int) $row['coupon_discount'] + (int) $row['extra_discount'];
    foreach (['orders' => 1, 'subtotal' => (int) $row['subtotal'], 'discount' => $discount, 'ship' => (int) $row['ship_fee'], 'revenue' => (int) $row['total']] as $k => $v) {
        $periods[$key][$k] += $v;
        $sum[$k] += $v;
    }
    $pm = (string) $row['pay_method'];
    $by_pay[$pm] ??= ['title' => Payment::title($module_name, $pm), 'orders' => 0, 'revenue' => 0];
    ++$by_pay[$pm]['orders'];
    $by_pay[$pm]['revenue'] += (int) $row['total'];
}
uasort($by_pay, fn ($a, $b) => $b['revenue'] <=> $a['revenue']);
$max = max(1, (int) max(array_column($periods, 'revenue') ?: [0]));
foreach ($periods as $k => $p) {
    $periods[$k]['bar'] = round($p['revenue'] * 100 / $max, 1);
}

// Sản phẩm bán chạy trong kỳ (tiền hàng trước giảm giá đơn)
$top = $db->query('SELECT i.product_id, MAX(i.title) title, SUM(i.qty) qty, SUM(i.total) amount, COUNT(DISTINCT i.order_id) orders FROM ' . $t . '_items i INNER JOIN (SELECT id FROM ' . $t . '_orders WHERE ' . $where . ') o ON o.id = i.order_id GROUP BY i.product_id ORDER BY amount DESC LIMIT 10')->fetchAll();

// Đơn mới đặt, đơn hủy và hoàn tiền trong kỳ để đối chiếu
$placed = (int) $db->query('SELECT COUNT(*) FROM ' . $t . '_orders WHERE add_time BETWEEN ' . $from_time . ' AND ' . $to_time)->fetchColumn();
$lost = $db->query('SELECT status, COUNT(*) num, COALESCE(SUM(total), 0) amount FROM ' . $t . "_orders WHERE status IN ('" . Shop::CANCELLED . "', '" . Shop::REFUNDED . "') AND cancel_time BETWEEN " . $from_time . ' AND ' . $to_time . ' GROUP BY status')->fetchAll(PDO::FETCH_UNIQUE);

// Tải về Excel
if ($nv_Request->get_int('export', 'get', 0) == 1) {
    $xls = new Xlsx();
    $xls->addSheet('Doanh thu', [[$group === 'month' ? 'Tháng' : 'Ngày', 'text', 13], ['Số đơn', 'int', 9], ['Tiền hàng', 'money', 15], ['Giảm giá', 'money', 14], ['Phí giao hàng', 'money', 14], ['Doanh thu', 'money', 16]]);
    foreach ($periods as $p) {
        $xls->addRow([$p['label'], $p['orders'], $p['subtotal'], $p['discount'], $p['ship'], $p['revenue']]);
    }
    $xls->addRow(['Tổng', $sum['orders'], $sum['subtotal'], $sum['discount'], $sum['ship'], $sum['revenue']], 'bold');
    $xls->addSheet('Sản phẩm bán chạy', [['Sản phẩm', 'text', 44], ['Số lượng', 'int', 10], ['Số đơn', 'int', 9], ['Tiền hàng', 'money', 16]]);
    foreach ($top as $r) {
        $xls->addRow([$r['title'], (int) $r['qty'], (int) $r['orders'], (int) $r['amount']]);
    }
    $xls->addSheet('Theo thanh toán', [['Hình thức', 'text', 34], ['Số đơn', 'int', 9], ['Doanh thu', 'money', 16]]);
    foreach ($by_pay as $r) {
        $xls->addRow([$r['title'], $r['orders'], $r['revenue']]);
    }
    $xls->download('doanh-thu-' . $from . '_' . $to);
}

$query = '&' . NV_OP_VARIABLE . '=report&from=' . $from . '&to=' . $to . '&group=' . $group;
$tpl = vs_admin_tpl('report.tpl');
$tpl->assign('FROM', $from);
$tpl->assign('TO', $to);
$tpl->assign('GROUP', $group);
$tpl->assign('PERIODS', array_reverse($periods));
$tpl->assign('SUM', $sum);
$tpl->assign('AVG', $sum['orders'] ? (int) round($sum['revenue'] / $sum['orders']) : 0);
$tpl->assign('BY_PAY', $by_pay);
$tpl->assign('TOP', $top);
$tpl->assign('PLACED', $placed);
$tpl->assign('LOST', $lost);
$tpl->assign('EXPORT_LINK', str_replace('&', '&amp;', $vs_admin_url . $query . '&export=1'));
$tpl->assign('PRESETS', [
    ['label' => 'Hôm nay', 'from' => date('Y-m-d'), 'to' => date('Y-m-d')],
    ['label' => '7 ngày', 'from' => date('Y-m-d', strtotime('-6 days')), 'to' => date('Y-m-d')],
    ['label' => '30 ngày', 'from' => date('Y-m-d', strtotime('-29 days')), 'to' => date('Y-m-d')],
    ['label' => 'Tháng này', 'from' => date('Y-m-01'), 'to' => date('Y-m-d')],
    ['label' => 'Tháng trước', 'from' => date('Y-m-01', strtotime('first day of last month')), 'to' => date('Y-m-t', strtotime('first day of last month'))],
    ['label' => 'Năm nay', 'from' => date('Y-01-01'), 'to' => date('Y-m-d')]
]);
vs_admin_output($tpl->fetch('report.tpl'));
