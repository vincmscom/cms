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

use NukeViet\Module\album\Shared\Albums;

// Danh sách album trong một nhóm tin
$bid = $nv_Request->get_absint('bid', 'get,post', 0);
$group = $db->query('SELECT * FROM ' . NV_ALBUM_TABLE . '_block_cat WHERE bid = ' . $bid)->fetch();
if (empty($group)) {
    nv_redirect_location(nv_album_admin_url('groups'));
}

if ($nv_Request->isset_request('act', 'post')) {
    nv_album_check_token($csrf_key);

    $act = $nv_Request->get_title('act', 'post', '');
    $id = $nv_Request->get_absint('id', 'post', 0);
    if ($act == 'weight') {
        nv_album_fix_weight('_block', 'id', 'bid = ' . $bid, $id, $nv_Request->get_absint('value', 'post', 1));
    } elseif ($act == 'delete') {
        $db->query('DELETE FROM ' . NV_ALBUM_TABLE . '_block WHERE bid = ' . $bid . ' AND id = ' . $id);
        nv_album_fix_weight('_block', 'id', 'bid = ' . $bid);
    } else {
        nv_album_json('error', 'Wrong action');
    }
    $nv_Cache->delMod($module_name);
    nv_album_json('OK');
}

$page_title = $nv_Lang->getModule('group_albums', $group['title']);
$set_active_op = 'groups';

$rows = [];
$result = $db->query('SELECT a.id, a.title, a.num_images, b.weight, i.file, i.has_thumb FROM ' . NV_ALBUM_TABLE . '_block b
    INNER JOIN ' . NV_ALBUM_TABLE . '_rows a ON a.id = b.id
    LEFT JOIN ' . NV_ALBUM_TABLE . '_images i ON i.id = a.cover_id
    WHERE b.bid = ' . $bid . ' ORDER BY b.weight ASC');
while ($row = $result->fetch()) {
    $rows[] = $row + Albums::imageUrls($module_name, $row['file'], $row['has_thumb']);
}

$tpl = nv_album_tpl('block.tpl');
$tpl->assign('ROWS', $rows);
$tpl->assign('BID', $bid);
$contents = $tpl->fetch('block.tpl');

include NV_ROOTDIR . '/includes/header.php';
echo nv_admin_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
