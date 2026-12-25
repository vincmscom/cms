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

$page_url = NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=' . $module_name . '&' . NV_OP_VARIABLE . '=cats';
$table = vote_table($module_data);

if ($nv_Request->isset_request('action', 'post')) {
    if (!csrf_check($nv_Request->get_string('checkss', 'post', ''), $csrf_key)) {
        nv_jsonOutput(['status' => 'error', 'mess' => $nv_Lang->getGlobal('error_checkss')]);
    }
    $id = $nv_Request->get_absint('id', 'post', 0);
    if ($nv_Request->get_title('action', 'post', '') === 'delete') {
        $db->query('DELETE FROM ' . $table . '_cat WHERE id = ' . $id);
        $db->query('UPDATE ' . $table . '_poll SET cat_id = 0 WHERE cat_id = ' . $id);
    } else {
        $data = [
            'title' => $nv_Request->get_title('title', 'post', '', 190),
            'weight' => min(65000, $nv_Request->get_absint('weight', 'post', 0)),
            'act' => 1
        ];
        if ($data['title'] === '') {
            nv_jsonOutput(['status' => 'error', 'mess' => $nv_Lang->getModule('error_title')]);
        }
        if ($id) {
            $db->prepare('UPDATE ' . $table . '_cat SET title = :title, weight = :weight, act = :act WHERE id = ' . $id)->execute($data);
        } else {
            $db->prepare('INSERT INTO ' . $table . '_cat (title, weight, act) VALUES (:title, :weight, :act)')->execute($data);
        }
    }
    nv_insert_logs(NV_LANG_DATA, $module_name, 'Change category', 'ID ' . $id, $admin_info['userid']);
    nv_jsonOutput(['status' => 'OK', 'mess' => $nv_Lang->getGlobal('save_success'), 'redirect' => nv_url_rewrite($page_url, true)]);
}

$page_title = $nv_Lang->getModule('cats');
$rows = $db->query('SELECT * FROM ' . $table . '_cat ORDER BY weight, id')->fetchAll();
$edit_id = $nv_Request->get_absint('id', 'get', 0);
$edit = ['id' => 0, 'title' => '', 'weight' => count($rows) + 1];
foreach ($rows as $row) {
    $row['id'] == $edit_id and $edit = $row;
}

$contents = vote_tpl('cats.tpl', $module_name, ['ROWS' => $rows, 'EDIT' => $edit, 'PAGE_URL' => $page_url, 'CHECKSS' => csrf_create($csrf_key)]);

include NV_ROOTDIR . '/includes/header.php';
echo nv_admin_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
