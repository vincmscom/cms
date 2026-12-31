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

use NukeViet\Module\shop\Shared\Shop;

/*
 * Chuyên mục, thương hiệu, nhóm sản phẩm dùng chung một trang quản lý.
 * Tệp này được gọi từ cats.php, brands.php, groups.php với biến $vs_kind
 */
$kinds = [
    'cats' => ['table' => $vs_table . '_cats', 'fields' => ['parentid', 'title', 'alias', 'icon', 'image', 'description', 'keywords', 'status'], 'title' => 'cats'],
    'brands' => ['table' => $vs_table . '_brands', 'fields' => ['title', 'alias', 'logo', 'status'], 'title' => 'brands'],
    'groups' => ['table' => $vs_table . '_groups', 'fields' => ['title', 'alias', 'description', 'status'], 'title' => 'groups']
];
$kind = $kinds[$vs_kind];
$table = $kind['table'];
$page_title = $nv_Lang->getModule($kind['title']);
$self = $vs_admin_url . '&' . NV_OP_VARIABLE . '=' . $vs_kind;
$fk = ['cats' => 'catid', 'brands' => 'brandid'];

$action = $nv_Request->get_title('action', 'post', '');
if ($action !== '') {
    if (!vs_admin_check_csrf()) {
        vs_admin_redirect($self, $nv_Lang->getGlobal('error_checkss'), 'danger');
    }
    $id = $nv_Request->get_absint('id', 'post', 0);
    if ($action == 'save') {
        $row = [
            'title' => nv_substr($nv_Request->get_title('title', 'post', ''), 0, 150),
            'alias' => $nv_Request->get_title('alias', 'post', ''),
            'status' => $nv_Request->get_int('status', 'post', 0) ? 1 : 0
        ];
        if ($row['title'] === '') {
            vs_admin_redirect($self . ($id ? '&id=' . $id : ''), $nv_Lang->getModule('err_title'), 'danger');
        }
        $row['alias'] = vs_admin_alias($table, $row['title'], $id, $row['alias']);
        if ($vs_kind == 'cats') {
            $row['parentid'] = $nv_Request->get_absint('parentid', 'post', 0);
            // Không cho chọn chính nó hoặc chuyên mục con làm cha
            if ($id and in_array($row['parentid'], Shop::catTree(Shop::cats($module_name), $id), true)) {
                $row['parentid'] = 0;
            }
            $row['icon'] = nv_substr(preg_replace('/[^a-z0-9\- ]/', '', $nv_Request->get_title('icon', 'post', '')), 0, 100);
            $row['image'] = vs_admin_upload_path($nv_Request->get_title('image', 'post', ''));
            $row['description'] = nv_substr($nv_Request->get_textarea('description', '', ''), 0, 2000);
            $row['keywords'] = nv_substr($nv_Request->get_title('keywords', 'post', ''), 0, 255);
        } elseif ($vs_kind == 'brands') {
            $row['logo'] = vs_admin_upload_path($nv_Request->get_title('logo', 'post', ''));
        } else {
            $row['description'] = nv_substr($nv_Request->get_title('description', 'post', ''), 0, 255);
        }
        $cols = array_keys($row);
        $params = array_combine(array_map(fn ($c) => ':' . $c, $cols), array_values($row));
        if ($id) {
            $db->prepare('UPDATE ' . $table . ' SET ' . implode(', ', array_map(fn ($c) => $c . ' = :' . $c, $cols)) . ' WHERE id = ' . $id)->execute($params);
        } else {
            $cols[] = 'weight';
            $params[':weight'] = (int) $db->query('SELECT COALESCE(MAX(weight), 0) + 1 FROM ' . $table)->fetchColumn();
            if ($vs_kind == 'cats') {
                $cols[] = 'add_time';
                $params[':add_time'] = NV_CURRENTTIME;
            }
            $db->prepare('INSERT INTO ' . $table . ' (' . implode(', ', $cols) . ') VALUES (:' . implode(', :', $cols) . ')')->execute($params);
        }
    } elseif ($action == 'delete' and $id) {
        if (isset($fk[$vs_kind])) {
            $num = (int) $db->query('SELECT COUNT(*) FROM ' . $vs_table . '_products WHERE ' . $fk[$vs_kind] . ' = ' . $id)->fetchColumn();
            $num && vs_admin_redirect($self, $nv_Lang->getModule('err_in_use', $num), 'danger');
        }
        if ($vs_kind == 'cats' and $db->query('SELECT COUNT(*) FROM ' . $table . ' WHERE parentid = ' . $id)->fetchColumn()) {
            vs_admin_redirect($self, $nv_Lang->getModule('err_has_sub'), 'danger');
        }
        $db->query('DELETE FROM ' . $table . ' WHERE id = ' . $id);
        if ($vs_kind == 'groups') {
            $db->query('UPDATE ' . $vs_table . "_products SET group_ids = REPLACE(group_ids, '," . $id . ",', ',') WHERE group_ids LIKE '%," . $id . ",%'");
            $db->query('UPDATE ' . $vs_table . "_products SET group_ids = '' WHERE group_ids = ','");
        }
    } elseif ($action == 'status' and $id) {
        $db->query('UPDATE ' . $table . ' SET status = 1 - status WHERE id = ' . $id);
    } elseif ($action == 'weight' and $id) {
        $where = $vs_kind == 'cats' ? 'parentid = ' . (int) $db->query('SELECT parentid FROM ' . $table . ' WHERE id = ' . $id)->fetchColumn() : '1';
        vs_admin_reorder($table, $where, $id, $nv_Request->get_absint('value', 'post', 0));
    }
    nv_insert_logs(NV_LANG_DATA, $module_name, 'shop_' . $vs_kind . '_' . $action, 'ID: ' . $id, $admin_info['userid']);
    $nv_Cache->delMod($module_name);
    vs_admin_redirect($self, $nv_Lang->getGlobal('save_success'));
}

$id = $nv_Request->get_absint('id', 'get', 0);
$item = $id ? $db->query('SELECT * FROM ' . $table . ' WHERE id = ' . $id)->fetch() : [];
empty($item) && $item = ['id' => 0, 'parentid' => $nv_Request->get_absint('parentid', 'get', 0), 'title' => '', 'alias' => '', 'icon' => '', 'image' => '', 'logo' => '', 'description' => '', 'keywords' => '', 'status' => 1];
$item['image_url'] = !empty($item['image']) ? Shop::imageUrl($module_name, $item['image']) : '';
$item['logo_url'] = !empty($item['logo']) ? Shop::imageUrl($module_name, $item['logo']) : '';

if ($vs_kind == 'cats') {
    $list = Shop::cats($module_name);
    // Số con cùng cấp để chọn thứ tự
    $siblings = [];
    foreach ($list as $c) {
        $siblings[$c['parentid']] = ($siblings[$c['parentid']] ?? 0) + 1;
    }
    foreach ($list as $i => $c) {
        $list[$i]['siblings'] = $siblings[$c['parentid']];
    }
} else {
    $list = $db->query('SELECT t.*' . (isset($fk[$vs_kind]) ? ', (SELECT COUNT(*) FROM ' . $vs_table . '_products p WHERE p.' . $fk[$vs_kind] . ' = t.id) num' : ", (SELECT COUNT(*) FROM " . $vs_table . "_products p WHERE p.group_ids LIKE CONCAT('%,', t.id, ',%')) num") . ' FROM ' . $table . ' t ORDER BY t.weight ASC, t.id ASC')->fetchAll();
    foreach ($list as $i => $r) {
        $list[$i]['siblings'] = count($list);
        $list[$i]['logo_url'] = !empty($r['logo']) ? Shop::imageUrl($module_name, $r['logo']) : '';
    }
}

$tpl = vs_admin_tpl('taxonomy.tpl');
$tpl->assign('KIND', $vs_kind);
$tpl->assign('LIST', $list);
$tpl->assign('ITEM', $item);
$tpl->assign('CATS', $vs_kind == 'cats' ? $list : []);
$tpl->assign('ACTION', str_replace('&', '&amp;', $self));
$tpl->assign('UPLOAD_CAT', $vs_upload . '/cats');
vs_admin_output($tpl->fetch('taxonomy.tpl'));
