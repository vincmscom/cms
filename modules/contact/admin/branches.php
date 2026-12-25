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

$page_url = NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=' . $module_name . '&' . NV_OP_VARIABLE . '=' . $op;
$table = NV_MOD_TABLE . '_branch';

if ($nv_Request->isset_request('action', 'post')) {
    if (!csrf_check($nv_Request->get_string('checkss', 'post', ''), $csrf_key)) {
        nv_jsonOutput(['status' => 'error', 'mess' => $nv_Lang->getGlobal('error_checkss')]);
    }
    $id = $nv_Request->get_absint('id', 'post', 0);

    if ($nv_Request->get_title('action', 'post', '') === 'delete') {
        $db->query('DELETE FROM ' . $table . ' WHERE id = ' . $id);
        nv_insert_logs(NV_LANG_DATA, $module_name, 'Delete branch', 'ID ' . $id, $admin_info['userid']);
    } else {
        $data = [
            'title' => $nv_Request->get_title('title', 'post', '', 190),
            'weight' => min(65000, $nv_Request->get_absint('weight', 'post', 0)),
            'act' => (int) $nv_Request->get_bool('act', 'post', false)
        ];
        if ($data['title'] === '') {
            nv_jsonOutput(['status' => 'error', 'mess' => $nv_Lang->getModule('error_title')]);
        }
        $data['address'] = $nv_Request->get_title('address', 'post', '', 250);
        // Nhận cả mã <iframe> hoặc đường dẫn, chỉ giữ đường dẫn nhúng của Google Maps
        $raw = is_string($_POST['map_url'] ?? null) ? trim($_POST['map_url']) : '';
        $data['map_url'] = '';
        if ($raw !== '') {
            if (!preg_match('#https://(?:www\.google\.com/maps/embed|www\.google\.com/maps/d/embed|maps\.google\.com/maps)\?[^"\'<>\s]+#', $raw, $m)) {
                nv_jsonOutput(['status' => 'error', 'mess' => $nv_Lang->getModule('error_map')]);
            }
            $data['map_url'] = htmlspecialchars(html_entity_decode($m[0], ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8');
        }

        if ($id) {
            $set = implode(', ', array_map(static fn ($k) => $k . ' = :' . $k, array_keys($data)));
            $sth = $db->prepare('UPDATE ' . $table . ' SET ' . $set . ' WHERE id = ' . $id);
        } else {
            $sth = $db->prepare('INSERT INTO ' . $table . ' (' . implode(', ', array_keys($data)) . ') VALUES (:' . implode(', :', array_keys($data)) . ')');
        }
        $sth->execute($data);
        nv_insert_logs(NV_LANG_DATA, $module_name, 'Save branch', $data['title'], $admin_info['userid']);
    }
    $nv_Cache->delMod($module_name);
    nv_jsonOutput(['status' => 'OK', 'mess' => $nv_Lang->getGlobal('save_success'), 'redirect' => nv_url_rewrite($page_url, true)]);
}

$page_title = $nv_Lang->getModule('branches');
$rows = $db->query('SELECT * FROM ' . $table . ' ORDER BY weight, id')->fetchAll();
$edit_id = $nv_Request->get_absint('id', 'get', 0);
$edit = ['id' => 0, 'title' => '', 'address' => '', 'map_url' => '', 'weight' => count($rows) + 1, 'act' => 1];
foreach ($rows as $row) {
    if ($row['id'] == $edit_id) {
        $edit = $row;
    }
}

$tpl = new \NukeViet\Template\NVSmarty();
$tpl->setTemplateDir(get_module_tpl_dir('branches.tpl'));
$tpl->assign('LANG', $nv_Lang);
$tpl->assign('CHECKSS', csrf_create($csrf_key));
$tpl->assign('PAGE_URL', $page_url);
$tpl->assign('ROWS', $rows);
$tpl->assign('EDIT', $edit);
$contents = $tpl->fetch('branches.tpl');

include NV_ROOTDIR . '/includes/header.php';
echo nv_admin_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
