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

use NukeViet\Module\video\Shared\Videos;

$page_title = $nv_Lang->getModule('main');
$groups = $db->query('SELECT bid, title FROM ' . $video_table . '_block_cat ORDER BY weight ASC')->fetchAll(PDO::FETCH_KEY_PAIR);

// Thao tác với một hoặc nhiều video
if ($nv_Request->isset_request('action', 'post')) {
    nv_video_check_csrf();
    $action = $nv_Request->get_title('action', 'post', '');
    $ids = array_values(array_unique(array_filter($nv_Request->get_typed_array('ids', 'post', 'int', []), fn ($id) => $id > 0)));
    $ids = empty($ids) ? [] : array_map('intval', $db->query('SELECT id FROM ' . $video_table . '_rows WHERE id IN (' . implode(',', $ids) . ')')->fetchAll(PDO::FETCH_COLUMN));
    if (empty($ids)) {
        nv_video_error($nv_Lang->getModule('error_no_select'));
    }
    $in = implode(',', $ids);
    $target = $nv_Request->get_absint('target', 'post', 0);

    switch ($action) {
        case 'delete':
            nv_video_delete($ids);
            break;
        case 'publish':
        case 'stop':
            $db->query('UPDATE ' . $video_table . '_rows SET status = ' . ($action == 'publish' ? 1 : 0) . ' WHERE id IN (' . $in . ')');
            break;
        case 'move':
            if (!isset($global_array_cat[$target])) {
                nv_video_error($nv_Lang->getModule('error_cat'));
            }
            $db->query('UPDATE ' . $video_table . '_rows SET catid = ' . $target . ' WHERE id IN (' . $in . ')');
            break;
        case 'addgroup':
            if (!isset($groups[$target])) {
                nv_video_error($nv_Lang->getModule('error_group'));
            }
            nv_video_add_block($target, $ids);
            break;
        default:
            nv_video_error('Wrong action');
    }

    nv_insert_logs(NV_LANG_DATA, $module_name, 'video_' . $action, 'ID: ' . $in . ($target ? ' => ' . $target : ''), $admin_info['userid']);
    $nv_Cache->delMod($module_name);
    nv_jsonOutput([
        'status' => 'success',
        'mess' => $nv_Lang->getGlobal('save_success')
    ]);
}

// Bộ lọc
$search = [
    'q' => $nv_Request->get_title('q', 'get', '', 100),
    'catid' => $nv_Request->get_absint('catid', 'get', 0),
    'source' => $nv_Request->get_title('source', 'get', ''),
    'status' => $nv_Request->get_int('status', 'get', -1)
];
$per_page = 20;
$page = max(1, min(100000, $nv_Request->get_absint('page', 'get', 1)));
$base_url = str_replace('&', '&amp;', $video_admin_url);
$where = ['1=1'];
$params = [];
if ($search['q'] !== '') {
    $where[] = '(title LIKE :q1 OR hometext LIKE :q2)';
    $params[':q1'] = $params[':q2'] = '%' . addcslashes($search['q'], '%_\\') . '%';
    $base_url .= '&amp;q=' . urlencode(nv_unhtmlspecialchars($search['q']));
}
if (isset($global_array_cat[$search['catid']])) {
    $where[] = 'catid IN (' . implode(',', nv_video_cat_tree($search['catid'])) . ')';
    $base_url .= '&amp;catid=' . $search['catid'];
}
if (isset(Videos::SOURCES[$search['source']])) {
    $where[] = "source = '" . $search['source'] . "'";
    $base_url .= '&amp;source=' . $search['source'];
}
if (in_array($search['status'], [0, 1, 2], true)) {
    $where[] = [
        'status = 0',
        'status = 1 AND publtime <= ' . NV_CURRENTTIME,
        'status = 1 AND publtime > ' . NV_CURRENTTIME
    ][$search['status']];
    $base_url .= '&amp;status=' . $search['status'];
}
$where = implode(' AND ', $where);

$stmt = $db->prepare('SELECT COUNT(*) FROM ' . $video_table . '_rows WHERE ' . $where);
$stmt->execute($params);
$num_items = (int) $stmt->fetchColumn();
$stmt->closeCursor();

$stmt = $db->prepare('SELECT id, catid, title, alias, source, source_id, duration, image, hitstotal, status, publtime FROM ' . $video_table . '_rows WHERE ' . $where . ' ORDER BY publtime DESC, id DESC LIMIT ' . $per_page . ' OFFSET ' . (($page - 1) * $per_page));
$stmt->execute($params);
$rows = [];
while ($row = $stmt->fetch()) {
    $cat = $global_array_cat[$row['catid']] ?? ['title' => '', 'alias' => 'none'];
    $row['cat_title'] = $cat['title'];
    $row['link'] = Videos::baseUrl($module_name) . '&amp;' . NV_OP_VARIABLE . '=' . $cat['alias'] . '/' . $row['alias'] . '-' . $row['id'] . $global_config['rewrite_exturl'];
    $row['thumb'] = Videos::cover($row, $module_upload);
    $row['source_name'] = Videos::SOURCES[$row['source']] ?? '';
    $row['duration_text'] = Videos::duration((int) $row['duration']);
    $row['date'] = nv_datetime_format((int) $row['publtime'], 1);
    $row['is_waiting'] = $row['publtime'] > NV_CURRENTTIME;
    $row['views'] = nv_number_format((float) $row['hitstotal']);
    $rows[] = $row;
}

$tpl = new \NukeViet\Template\NVSmarty();
$tpl->setTemplateDir(get_module_tpl_dir('main.tpl'));
$tpl->assign('LANG', $nv_Lang);
$tpl->assign('MODULE_NAME', $module_name);
$tpl->assign('LINK', str_replace('&', '&amp;', $video_admin_url) . '&amp;' . NV_OP_VARIABLE . '=');
$tpl->assign('CHECKSS', csrf_create($video_csrf));
$tpl->assign('SEARCH', $search);
$tpl->assign('CATS', $global_array_cat);
$tpl->assign('GROUPS', $groups);
$tpl->assign('SOURCES', Videos::SOURCES);
$tpl->assign('ROWS', $rows);
$tpl->assign('NUM_ITEMS', nv_number_format((float) $num_items));
$tpl->assign('GENERATE_PAGE', nv_generate_page($base_url, $num_items, $per_page, $page));

$contents = $tpl->fetch('main.tpl');

include NV_ROOTDIR . '/includes/header.php';
echo nv_admin_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
