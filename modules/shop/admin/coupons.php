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

$page_title = $nv_Lang->getModule('coupons');
$table = $vs_table . '_coupons';
$self = $vs_admin_url . '&' . NV_OP_VARIABLE . '=coupons';

$date = function (string $name) use ($nv_Request): int {
    $v = $nv_Request->get_title($name, 'post', '');

    return preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $v) ? (int) strtotime($v . ($name == 'end_time' ? ' 23:59:59' : ' 00:00:00')) : 0;
};

$action = $nv_Request->get_title('action', 'post', '');
if ($action !== '') {
    if (!vs_admin_check_csrf()) {
        vs_admin_redirect($self, $nv_Lang->getGlobal('error_checkss'), 'danger');
    }
    $id = $nv_Request->get_absint('id', 'post', 0);
    if ($action == 'save') {
        $row = [
            'code' => strtoupper(preg_replace('/[^A-Za-z0-9_\-]/', '', $nv_Request->get_title('code', 'post', ''))),
            'title' => nv_substr($nv_Request->get_title('title', 'post', ''), 0, 250),
            'type' => $nv_Request->get_title('type', 'post', '') === 'pct' ? 'pct' : 'fixed',
            'value' => (float) str_replace(',', '.', $nv_Request->get_title('value', 'post', '0')),
            'min_order' => vs_admin_money('min_order'),
            'max_discount' => vs_admin_money('max_discount'),
            'start_time' => $date('start_time'),
            'end_time' => $date('end_time'),
            'max_uses' => max(0, $nv_Request->get_int('max_uses', 'post', 0)),
            'per_user' => max(0, $nv_Request->get_int('per_user', 'post', 0)),
            'status' => $nv_Request->get_int('status', 'post', 0) ? 1 : 0
        ];
        $row['type'] == 'fixed' && $row['value'] = (float) vs_admin_money('value');
        $back = $self . ($id ? '&id=' . $id : '');
        if (strlen($row['code']) < 3 or strlen($row['code']) > 30) {
            vs_admin_redirect($back, $nv_Lang->getModule('err_coupon_code'), 'danger');
        }
        if ($row['value'] <= 0 or ($row['type'] == 'pct' and $row['value'] > 100)) {
            vs_admin_redirect($back, $nv_Lang->getModule('err_coupon_value'), 'danger');
        }
        $dup = $db->prepare('SELECT COUNT(*) FROM ' . $table . ' WHERE code = :c AND id != ' . $id);
        $dup->execute([':c' => $row['code']]);
        if ($dup->fetchColumn()) {
            vs_admin_redirect($back, $nv_Lang->getModule('err_coupon_dup'), 'danger');
        }
        $cols = array_keys($row);
        $params = array_combine(array_map(fn ($c) => ':' . $c, $cols), array_values($row));
        if ($id) {
            $db->prepare('UPDATE ' . $table . ' SET ' . implode(', ', array_map(fn ($c) => $c . ' = :' . $c, $cols)) . ' WHERE id = ' . $id)->execute($params);
        } else {
            $cols[] = 'add_time';
            $params[':add_time'] = NV_CURRENTTIME;
            $db->prepare('INSERT INTO ' . $table . ' (' . implode(', ', $cols) . ') VALUES (:' . implode(', :', $cols) . ')')->execute($params);
        }
    } elseif ($action == 'delete' and $id) {
        $db->query('DELETE FROM ' . $table . ' WHERE id = ' . $id);
    } elseif ($action == 'status' and $id) {
        $db->query('UPDATE ' . $table . ' SET status = 1 - status WHERE id = ' . $id);
    }
    nv_insert_logs(NV_LANG_DATA, $module_name, 'shop_coupon_' . $action, 'ID: ' . $id, $admin_info['userid']);
    vs_admin_redirect($self, $nv_Lang->getGlobal('save_success'));
}

$id = $nv_Request->get_absint('id', 'get', 0);
$item = $id ? $db->query('SELECT * FROM ' . $table . ' WHERE id = ' . $id)->fetch() : [];
empty($item) && $item = ['id' => 0, 'code' => '', 'title' => '', 'type' => 'fixed', 'value' => 0, 'min_order' => 0, 'max_discount' => 0, 'start_time' => 0, 'end_time' => 0, 'max_uses' => 0, 'per_user' => 1, 'status' => 1];
$item['start_date'] = $item['start_time'] ? date('Y-m-d', (int) $item['start_time']) : '';
$item['end_date'] = $item['end_time'] ? date('Y-m-d', (int) $item['end_time']) : '';
$item['value'] = $item['type'] == 'pct' ? rtrim(rtrim(number_format((float) $item['value'], 2, '.', ''), '0'), '.') : (int) $item['value'];

$tpl = vs_admin_tpl('coupons.tpl');
$tpl->assign('LIST', $db->query('SELECT * FROM ' . $table . ' ORDER BY id DESC')->fetchAll());
$tpl->assign('ITEM', $item);
$tpl->assign('ACTION', str_replace('&', '&amp;', $self));
vs_admin_output($tpl->fetch('coupons.tpl'));
