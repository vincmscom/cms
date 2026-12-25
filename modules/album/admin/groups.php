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

$groups = [];
$result = $db->query('SELECT g.*, (SELECT COUNT(*) FROM ' . NV_ALBUM_TABLE . '_block b WHERE b.bid = g.bid) AS num FROM ' . NV_ALBUM_TABLE . '_block_cat g ORDER BY g.weight ASC');
while ($_row = $result->fetch()) {
    $groups[(int) $_row['bid']] = $_row;
}

// Đổi thứ tự, đặt mặc định, xóa
if ($nv_Request->isset_request('act', 'post')) {
    nv_album_check_token($csrf_key);

    $act = $nv_Request->get_title('act', 'post', '');
    $bid = $nv_Request->get_absint('id', 'post', 0);
    if (!isset($groups[$bid])) {
        nv_album_json('error', $nv_Lang->getModule('error_group'));
    }

    if ($act == 'weight') {
        nv_album_fix_weight('_block_cat', 'bid', '1', $bid, $nv_Request->get_absint('value', 'post', 1));
    } elseif ($act == 'default') {
        $db->query('UPDATE ' . NV_ALBUM_TABLE . '_block_cat SET adddefault = 1 - adddefault WHERE bid = ' . $bid);
    } elseif ($act == 'delete') {
        // Chỉ xóa nhóm, album trong nhóm vẫn còn
        $db->query('DELETE FROM ' . NV_ALBUM_TABLE . '_block_cat WHERE bid = ' . $bid);
        $db->query('DELETE FROM ' . NV_ALBUM_TABLE . '_block WHERE bid = ' . $bid);
        nv_album_fix_weight('_block_cat', 'bid');
    } else {
        nv_album_json('error', 'Wrong action');
    }

    nv_insert_logs(NV_LANG_DATA, $module_name, 'Group: ' . $act, 'ID: ' . $bid, $admin_info['userid']);
    $nv_Cache->delMod($module_name);
    nv_album_json('OK');
}

$bid = $nv_Request->get_absint('id', 'get,post', 0);
if ($bid and !isset($groups[$bid])) {
    nv_redirect_location(nv_album_admin_url($op));
}
$row = $groups[$bid] ?? [
    'bid' => 0,
    'title' => '',
    'alias' => '',
    'description' => '',
    'keywords' => ''
];

if ($nv_Request->isset_request('save', 'post')) {
    nv_album_check_token($csrf_key);

    $row['title'] = $nv_Request->get_title('title', 'post', '', 250);
    $row['alias'] = $nv_Request->get_title('alias', 'post', '', 250);
    $row['description'] = $nv_Request->get_textarea('description', '', 'br', 1);
    $row['keywords'] = $nv_Request->get_title('keywords', 'post', '', 250);
    if ($row['title'] === '') {
        nv_album_json('error', $nv_Lang->getModule('error_title'), ['input' => 'title']);
    }
    $row['alias'] = nv_album_alias($row['alias'] !== '' ? $row['alias'] : $row['title'], 'group', $bid);

    $set = 'title = :title, alias = :alias, description = :description, keywords = :keywords, edit_time = ' . NV_CURRENTTIME;
    $stmt = $db->prepare($bid
        ? 'UPDATE ' . NV_ALBUM_TABLE . '_block_cat SET ' . $set . ' WHERE bid = ' . $bid
        : 'INSERT INTO ' . NV_ALBUM_TABLE . '_block_cat SET ' . $set . ', add_time = ' . NV_CURRENTTIME . ', weight = ' . (count($groups) + 1));
    foreach (['title', 'alias', 'description', 'keywords'] as $field) {
        $stmt->bindValue(':' . $field, $row[$field], PDO::PARAM_STR);
    }
    $stmt->execute();

    nv_insert_logs(NV_LANG_DATA, $module_name, $bid ? 'Edit group' : 'Add group', $row['title'], $admin_info['userid']);
    $nv_Cache->delMod($module_name);
    nv_album_json('OK', $nv_Lang->getGlobal('save_success'), ['redirect' => nv_album_admin_url($op)]);
}

$page_title = $nv_Lang->getModule('groups');
$row['description'] = nv_br2nl((string) $row['description']);

$tpl = nv_album_tpl('groups.tpl');
$tpl->assign('ROWS', $groups);
$tpl->assign('DATA', $row);
$contents = $tpl->fetch('groups.tpl');

include NV_ROOTDIR . '/includes/header.php';
echo nv_admin_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
