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

use NukeViet\Module\shop\Shared\Area;
use NukeViet\Module\shop\Shared\Shop;
use NukeViet\Module\shop\Shared\Xlsx;

// Xuất danh sách đơn ra Excel theo đúng bộ lọc đang xem ở trang Đơn hàng
[$filter, $where_sql, $params] = vs_admin_order_filter();
$t = $vs_table;
$back = $vs_admin_url;
foreach (['status', 'q', 'from', 'to'] as $k) {
    $filter[$k] !== '' && $back .= '&' . $k . '=' . urlencode($filter[$k]);
}

$stmt = $db->prepare('SELECT COUNT(*) FROM ' . $t . '_orders WHERE ' . $where_sql);
$stmt->execute($params);
if (!(int) $stmt->fetchColumn()) {
    vs_admin_redirect($back, $nv_Lang->getModule('export_empty'), 'warning');
}

set_time_limit(300);
nv_insert_logs(NV_LANG_DATA, $module_name, 'shop_export', http_build_query(array_filter($filter)), $admin_info['userid']);

$xls = new Xlsx();
$xls->addSheet('Đơn hàng', [
    ['Mã đơn', 'text', 14], ['Ngày đặt', 'text', 17], ['Trạng thái', 'text', 22], ['Khách hàng', 'text', 22], ['Loại khách', 'text', 13],
    ['Điện thoại', 'text', 14], ['Email', 'text', 24], ['Địa chỉ', 'text', 40], ['Ghi chú của khách', 'text', 30],
    ['Thanh toán', 'text', 24], ['Ngày thanh toán', 'text', 17], ['Giao hàng', 'text', 22], ['Mã vận đơn', 'text', 16], ['Ngày giao xong', 'text', 17],
    ['Số sản phẩm', 'int', 11], ['Tiền hàng', 'money', 13], ['Giảm thành viên', 'money', 14], ['Mã giảm giá', 'text', 13], ['Giảm theo mã', 'money', 13],
    ['Phí giao hàng', 'money', 13], ['Tổng tiền', 'money', 14], ['Đã thu', 'money', 13],
    ['Xuất VAT', 'text', 9], ['Tên công ty', 'text', 28], ['Mã số thuế', 'text', 14], ['Địa chỉ công ty', 'text', 36], ['Email nhận hóa đơn', 'text', 24],
    ['Lý do hủy, hoàn', 'text', 28], ['Ghi chú nội bộ', 'text', 30]
]);
$xls->addSheet('Chi tiết sản phẩm', [
    ['Mã đơn', 'text', 14], ['Ngày đặt', 'text', 17], ['Trạng thái', 'text', 22], ['Khách hàng', 'text', 22],
    ['Sản phẩm', 'text', 40], ['SKU', 'text', 14], ['Lựa chọn', 'text', 40], ['Đơn giá', 'money', 13], ['Số lượng', 'int', 9], ['Thành tiền', 'money', 14]
]);

$sum = ['qty' => 0, 'subtotal' => 0, 'group' => 0, 'coupon' => 0, 'ship' => 0, 'total' => 0, 'paid' => 0];
$count = 0;
$last_id = PHP_INT_MAX;
// Đọc theo từng phần 500 đơn để không tốn bộ nhớ khi có nhiều đơn
do {
    $stmt = $db->prepare('SELECT * FROM ' . $t . '_orders WHERE ' . $where_sql . ' AND id < ' . $last_id . ' ORDER BY id DESC LIMIT 500');
    $stmt->execute($params);
    $rows = $stmt->fetchAll();
    if (empty($rows)) {
        break;
    }
    $orders = [];
    foreach ($rows as $row) {
        $o = Shop::prepareOrder($module_name, $row);
        $orders[$o['id']] = $o;
        $last_id = $o['id'];
        ++$count;
        $sum['qty'] += (int) $o['items_count'];
        $sum['subtotal'] += $o['subtotal'];
        $sum['group'] += $o['group_discount'];
        $sum['coupon'] += $o['coupon_discount'];
        $sum['ship'] += $o['ship_fee'];
        $sum['total'] += $o['total'];
        $sum['paid'] += $o['paid'];
        $xls->select(0);
        $xls->addRow([
            $o['code'], Shop::date($o['add_time'], 'd/m/Y H:i'), $o['status_text'], $o['name'], $o['userid'] ? 'Thành viên' : 'Khách vãng lai',
            $o['phone'], $o['email'], trim($o['address'] . ', ' . Area::text((array) json_decode((string) $o['ship_area'], true)), ', '), $o['note'],
            $o['pay_text'], Shop::date($o['paid_time'], 'd/m/Y H:i'), $o['ship_title'], $o['tracking_code'], Shop::date($o['done_time'], 'd/m/Y H:i'),
            (int) $o['items_count'], $o['subtotal'], $o['group_discount'], $o['coupon_code'], $o['coupon_discount'],
            $o['ship_fee'], $o['total'], $o['paid'],
            $o['vat'] ? 'Có' : '', $o['company_name'], $o['company_tax'], $o['company_address'], $o['company_email'],
            $o['cancel_reason'], (string) $o['admin_note']
        ]);
    }
    // Chi tiết sản phẩm của các đơn trong phần này
    $xls->select(1);
    $items = $db->query('SELECT * FROM ' . $t . '_items WHERE order_id IN (' . implode(',', array_keys($orders)) . ') ORDER BY order_id DESC, id ASC');
    while ($it = $items->fetch()) {
        $o = $orders[(int) $it['order_id']];
        $opts = [];
        foreach ((array) json_decode((string) $it['options'], true) as $op_row) {
            isset($op_row['label']) && $opts[] = $op_row['label'] . ': ' . ($op_row['value'] ?? '');
        }
        $xls->addRow([
            $o['code'], Shop::date($o['add_time'], 'd/m/Y H:i'), $o['status_text'], $o['name'],
            $it['title'], $it['sku'], implode('; ', $opts), (int) $it['unit_price'], (int) $it['qty'], (int) $it['total']
        ]);
    }
} while (count($rows) === 500);

$xls->select(0);
$xls->addRow(['Tổng ' . $count . ' đơn', '', '', '', '', '', '', '', '', '', '', '', '', '', $sum['qty'], $sum['subtotal'], $sum['group'], '', $sum['coupon'], $sum['ship'], $sum['total'], $sum['paid']], 'bold');

$xls->download('don-hang-' . ($filter['from'] !== '' ? $filter['from'] : 'all') . ($filter['to'] !== '' ? '_' . $filter['to'] : '') . '-' . date('Ymd-His'));
