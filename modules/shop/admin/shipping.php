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
use NukeViet\Module\shop\Shared\Shipping;

$page_title = $nv_Lang->getModule('shipping');
$table = $vs_table . '_shipping';
$self = $vs_admin_url . '&' . NV_OP_VARIABLE . '=shipping';

$action = $nv_Request->get_title('action', 'post', '');
if ($action !== '') {
    if (!vs_admin_check_csrf()) {
        vs_admin_redirect($self, $nv_Lang->getGlobal('error_checkss'), 'danger');
    }
    $id = $nv_Request->get_absint('id', 'post', 0);
    // Danh sách địa chỉ 2 cấp chung: lấy từ API một hãng đang bật, hoặc tệp JSON [{"name": tỉnh, "wards": [tên phường xã]}]
    if ($action === 'area_carrier' or $action === 'area_file') {
        defined('NV_IS_SPADMIN') || vs_admin_redirect($self, $nv_Lang->getModule('no_permission'), 'danger');
        try {
            if ($action === 'area_carrier') {
                $c = Shipping::apiCarriers($module_name)[$nv_Request->get_title('carrier', 'post', '')] ?? null;
                $c || throw new RuntimeException('Hãng chưa bật hoặc chưa nhập thông tin kết nối.');
                [$np, $nw] = Area::importFrom($module_name, $c);
            } else {
                $f = $_FILES['area_json'] ?? [];
                (empty($f['tmp_name']) or !is_uploaded_file($f['tmp_name']) or $f['size'] > 5242880) && throw new RuntimeException('Chọn tệp JSON dưới 5 MB.');
                $data = json_decode((string) file_get_contents($f['tmp_name']), true);
                is_array($data) || throw new RuntimeException('Tệp không phải JSON hợp lệ.');
                [$np, $nw] = Area::import($module_name, $data);
            }
            vs_admin_redirect($self, 'Đã nạp ' . $np . ' tỉnh thành, ' . $nw . ' phường xã.');
        } catch (Throwable $e) {
            vs_admin_redirect($self, $e->getMessage(), 'danger');
        }
    }
    if ($action == 'save') {
        $carrier = $nv_Request->get_title('carrier', 'post', 'manual');
        $row = [
            'title' => nv_substr($nv_Request->get_title('title', 'post', ''), 0, 150),
            'note' => nv_substr($nv_Request->get_title('note', 'post', ''), 0, 255),
            'fee' => vs_admin_money('fee'),
            'free_over' => vs_admin_money('free_over'),
            'carrier' => isset(Shipping::carriers($module_name)[$carrier]) ? $carrier : 'manual',
            'status' => $nv_Request->get_int('status', 'post', 0) ? 1 : 0
        ];
        if ($row['title'] === '') {
            vs_admin_redirect($self . ($id ? '&id=' . $id : ''), $nv_Lang->getModule('err_title'), 'danger');
        }
        $cols = array_keys($row);
        $params = array_combine(array_map(fn ($c) => ':' . $c, $cols), array_values($row));
        if ($id) {
            $db->prepare('UPDATE ' . $table . ' SET ' . implode(', ', array_map(fn ($c) => $c . ' = :' . $c, $cols)) . ' WHERE id = ' . $id)->execute($params);
        } else {
            $cols[] = 'weight';
            $params[':weight'] = (int) $db->query('SELECT COALESCE(MAX(weight), 0) + 1 FROM ' . $table)->fetchColumn();
            $db->prepare('INSERT INTO ' . $table . ' (' . implode(', ', $cols) . ') VALUES (:' . implode(', :', $cols) . ')')->execute($params);
        }
    } elseif ($action == 'delete' and $id) {
        $db->query('DELETE FROM ' . $table . ' WHERE id = ' . $id);
    } elseif ($action == 'status' and $id) {
        $db->query('UPDATE ' . $table . ' SET status = 1 - status WHERE id = ' . $id);
    } elseif ($action == 'weight' and $id) {
        vs_admin_reorder($table, '1', $id, $nv_Request->get_absint('value', 'post', 0));
    }
    $nv_Cache->delMod($module_name);
    nv_insert_logs(NV_LANG_DATA, $module_name, 'shop_shipping_' . $action, 'ID: ' . $id, $admin_info['userid']);
    vs_admin_redirect($self, $nv_Lang->getGlobal('save_success'));
}

$id = $nv_Request->get_absint('id', 'get', 0);
$item = $id ? $db->query('SELECT * FROM ' . $table . ' WHERE id = ' . $id)->fetch() : [];
empty($item) && $item = ['id' => 0, 'title' => '', 'note' => '', 'fee' => 0, 'free_over' => 0, 'carrier' => 'manual', 'status' => 1];

$tpl = vs_admin_tpl('shipping.tpl');
$tpl->assign('LIST', $db->query('SELECT * FROM ' . $table . ' ORDER BY weight ASC, id ASC')->fetchAll());
$tpl->assign('ITEM', $item);
$tpl->assign('CARRIERS', Shipping::carriers($module_name));
$tpl->assign('AREA_COUNT', Area::count($module_name));
$tpl->assign('AREA_SOURCES', array_map(fn ($c) => $c->title(), Shipping::apiCarriers($module_name)));
$tpl->assign('IS_SPADMIN', defined('NV_IS_SPADMIN'));
$tpl->assign('ACTION', str_replace('&', '&amp;', $self));
vs_admin_output($tpl->fetch('shipping.tpl'));
