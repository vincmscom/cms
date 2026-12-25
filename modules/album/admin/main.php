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

// Thao tác nhanh trên danh sách
if ($nv_Request->isset_request('act', 'post')) {
    nv_album_check_token($csrf_key);

    $act = $nv_Request->get_title('act', 'post', '');
    $ids = $nv_Request->get_typed_array('ids', 'post', 'int', []);
    if (empty($ids)) {
        $ids = [$nv_Request->get_absint('id', 'post', 0)];
    }
    $ids = array_filter(array_unique($ids), fn ($id) => $id > 0);
    if (!empty($ids)) {
        $ids = array_map('intval', $db->query('SELECT id FROM ' . NV_ALBUM_TABLE . '_rows WHERE id IN (' . implode(',', $ids) . ')')->fetchAll(PDO::FETCH_COLUMN));
    }
    if (empty($ids)) {
        nv_album_json('error', $nv_Lang->getModule('error_no_album'));
    }

    if ($act == 'status') {
        $db->query('UPDATE ' . NV_ALBUM_TABLE . '_rows SET status = 1 - status WHERE id = ' . reset($ids));
    } elseif ($act == 'delete') {
        foreach ($ids as $id) {
            nv_album_delete($id);
        }
    } else {
        nv_album_json('error', 'Wrong action');
    }

    nv_insert_logs(NV_LANG_DATA, $module_name, 'Album: ' . $act, 'ID: ' . implode(', ', $ids), $admin_info['userid']);
    $nv_Cache->delMod($module_name);
    nv_album_json('OK');
}

$page_title = $nv_Lang->getModule('albums');
$cats = nv_album_all_cats();
$visible_cats = Albums::cats($module_name);

$search = [
    'q' => $nv_Request->get_title('q', 'get', '', 100),
    'catid' => $nv_Request->get_absint('catid', 'get', 0)
];
$page = $nv_Request->get_page('page', 'get', 1);
$per_page = 20;
$base_url = nv_album_admin_url();

$where = [];
if ($search['q'] !== '') {
    $where[] = "a.title LIKE '%" . $db->dblikeescape($search['q']) . "%'";
    $base_url .= '&q=' . urlencode(nv_unhtmlspecialchars($search['q']));
}
if (isset($cats[$search['catid']])) {
    $where[] = 'a.catid IN (' . implode(',', Albums::childIds($cats, $search['catid'])) . ')';
    $base_url .= '&catid=' . $search['catid'];
}
$where = empty($where) ? '' : ' WHERE ' . implode(' AND ', $where);

$num_items = (int) $db->query('SELECT COUNT(*) FROM ' . NV_ALBUM_TABLE . '_rows a' . $where)->fetchColumn();
$result = $db->query('SELECT a.*, i.file, i.has_thumb FROM ' . NV_ALBUM_TABLE . '_rows a
    LEFT JOIN ' . NV_ALBUM_TABLE . '_images i ON i.id = a.cover_id' . $where . '
    ORDER BY a.add_time DESC, a.id DESC LIMIT ' . (($page - 1) * $per_page) . ', ' . $per_page);
$rows = [];
while ($row = $result->fetch()) {
    $row += Albums::imageUrls($module_name, $row['file'], $row['has_thumb']);
    $row['cat_title'] = $cats[$row['catid']]['title'] ?? '';
    $row['link'] = isset($visible_cats[$row['catid']]) ? Albums::albumLink($module_name, $visible_cats, $row) : '';
    $rows[] = $row;
}

$tpl = nv_album_tpl('main.tpl');
$tpl->assign('ROWS', $rows);
$tpl->assign('CATS', $cats);
$tpl->assign('SEARCH', $search);
$tpl->assign('PAGES', nv_generate_page($base_url, $num_items, $per_page, $page));
$contents = $tpl->fetch('main.tpl');

include NV_ROOTDIR . '/includes/header.php';
echo nv_admin_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
