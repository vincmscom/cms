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

$cats = nv_album_all_cats();

// Đổi thứ tự, ẩn hiện, xóa
if ($nv_Request->isset_request('act', 'post')) {
    nv_album_check_token($csrf_key);

    $act = $nv_Request->get_title('act', 'post', '');
    $catid = $nv_Request->get_absint('id', 'post', 0);
    if (!isset($cats[$catid])) {
        nv_album_json('error', $nv_Lang->getModule('error_cat'));
    }

    if ($act == 'weight') {
        nv_album_fix_weight('_cat', 'catid', 'parentid = ' . (int) $cats[$catid]['parentid'], $catid, $nv_Request->get_absint('value', 'post', 1));
        nv_album_fix_cat();
    } elseif ($act == 'status') {
        $db->query('UPDATE ' . NV_ALBUM_TABLE . '_cat SET status = 1 - status WHERE catid = ' . $catid);
    } elseif ($act == 'delete') {
        if (count(Albums::childIds($cats, $catid)) > 1) {
            nv_album_json('error', $nv_Lang->getModule('error_cat_sub'));
        }
        $num = (int) $db->query('SELECT COUNT(*) FROM ' . NV_ALBUM_TABLE . '_rows WHERE catid = ' . $catid)->fetchColumn();
        if ($num > 0) {
            nv_album_json('error', $nv_Lang->getModule('error_cat_album', $num));
        }
        $db->query('DELETE FROM ' . NV_ALBUM_TABLE . '_cat WHERE catid = ' . $catid);
        nv_album_fix_cat();
    } else {
        nv_album_json('error', 'Wrong action');
    }

    nv_insert_logs(NV_LANG_DATA, $module_name, 'Category: ' . $act, 'ID: ' . $catid, $admin_info['userid']);
    $nv_Cache->delMod($module_name);
    nv_album_json('OK');
}

$catid = $nv_Request->get_absint('id', 'get,post', 0);
if ($catid and !isset($cats[$catid])) {
    nv_redirect_location(nv_album_admin_url($op));
}
$row = $cats[$catid] ?? [
    'catid' => 0,
    'parentid' => $nv_Request->get_absint('parentid', 'get', 0),
    'title' => '',
    'alias' => '',
    'description' => '',
    'keywords' => '',
    'icon' => '',
    'layout' => ''
];

// Không cho chọn chính nó hoặc chuyên mục con làm chuyên mục cha
$parents = $catid ? array_diff_key($cats, array_flip(Albums::childIds($cats, $catid))) : $cats;

if ($nv_Request->isset_request('save', 'post')) {
    nv_album_check_token($csrf_key);

    $old_parentid = (int) $row['parentid'];
    $row['title'] = $nv_Request->get_title('title', 'post', '', 250);
    $row['alias'] = $nv_Request->get_title('alias', 'post', '', 250);
    $row['parentid'] = $nv_Request->get_absint('parentid', 'post', 0);
    $row['description'] = $nv_Request->get_textarea('description', '', 'br', 1);
    $row['keywords'] = $nv_Request->get_title('keywords', 'post', '', 250);
    $row['icon'] = trim(preg_replace('/[^a-z0-9\- ]/', '', strtolower($nv_Request->get_title('icon', 'post', '', 60))));
    $row['layout'] = $nv_Request->get_title('layout', 'post', '');
    in_array($row['layout'], Albums::VIEWS, true) || $row['layout'] = '';
    if ($row['title'] === '') {
        nv_album_json('error', $nv_Lang->getModule('error_title'), ['input' => 'title']);
    }
    if (!isset($parents[$row['parentid']])) {
        $row['parentid'] = 0;
    }
    $row['alias'] = nv_album_alias($row['alias'] !== '' ? $row['alias'] : $row['title'], 'cat', $catid);

    $set = 'parentid = :parentid, title = :title, alias = :alias, description = :description, keywords = :keywords, icon = :icon, layout = :layout, edit_time = ' . NV_CURRENTTIME;
    if (!$catid or $old_parentid != $row['parentid']) {
        // Đứng cuối danh sách của chuyên mục cha
        $set .= ', weight = 65535';
    }
    $stmt = $db->prepare($catid
        ? 'UPDATE ' . NV_ALBUM_TABLE . '_cat SET ' . $set . ' WHERE catid = ' . $catid
        : 'INSERT INTO ' . NV_ALBUM_TABLE . '_cat SET ' . $set . ', add_time = ' . NV_CURRENTTIME);
    $stmt->bindValue(':parentid', $row['parentid'], PDO::PARAM_INT);
    foreach (['title', 'alias', 'description', 'keywords', 'icon', 'layout'] as $field) {
        $stmt->bindValue(':' . $field, $row[$field], PDO::PARAM_STR);
    }
    $stmt->execute();
    nv_album_fix_cat();

    nv_insert_logs(NV_LANG_DATA, $module_name, $catid ? 'Edit category' : 'Add category', $row['title'], $admin_info['userid']);
    $nv_Cache->delMod($module_name);
    nv_album_json('OK', $nv_Lang->getGlobal('save_success'), ['redirect' => nv_album_admin_url($op)]);
}

$page_title = $nv_Lang->getModule('cats');

$counts = $db->query('SELECT catid, COUNT(*) FROM ' . NV_ALBUM_TABLE . '_rows GROUP BY catid')->fetchAll(PDO::FETCH_KEY_PAIR);
$siblings = array_count_values(array_column($cats, 'parentid'));
foreach ($cats as $key => $cat) {
    $cats[$key]['num'] = $counts[$key] ?? 0;
    $cats[$key]['siblings'] = $siblings[$cat['parentid']];
}
$row['description'] = nv_br2nl((string) $row['description']);

$tpl = nv_album_tpl('cat.tpl');
$tpl->assign('ROWS', $cats);
$tpl->assign('PARENTS', $parents);
$tpl->assign('DATA', $row);
$contents = $tpl->fetch('cat.tpl');

include NV_ROOTDIR . '/includes/header.php';
echo nv_admin_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
