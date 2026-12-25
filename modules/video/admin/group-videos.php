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

$bid = $nv_Request->get_absint('bid', 'get,post', 0);
$group = $db->query('SELECT * FROM ' . $video_table . '_block_cat WHERE bid = ' . $bid)->fetch();
if (empty($group)) {
    nv_redirect_location($video_admin_url . '&' . NV_OP_VARIABLE . '=groups');
}
$page_title = $nv_Lang->getModule('group_videos', $group['title']);
$set_active_op = 'groups';

if ($nv_Request->isset_request('action', 'post')) {
    nv_video_check_csrf();
    $action = $nv_Request->get_title('action', 'post', '');
    $id = $nv_Request->get_absint('id', 'post', 0);

    if ($action == 'delete') {
        $db->query('DELETE FROM ' . $video_table . '_block WHERE bid = ' . $bid . ' AND id = ' . $id);
        nv_video_fix_block($bid);
    } elseif ($action == 'weight') {
        nv_video_fix_block($bid, $id, $nv_Request->get_absint('value', 'post', 0));
    } else {
        nv_video_error('Wrong action');
    }
    $nv_Cache->delMod($module_name);
    nv_jsonOutput([
        'status' => 'success',
        'mess' => $nv_Lang->getGlobal('save_success')
    ]);
}

$rows = [];
$result = $db->query('SELECT t1.id, t1.catid, t1.title, t1.image, t1.source, t1.source_id, t1.status, t1.publtime, t2.weight FROM ' . $video_table . '_rows t1 INNER JOIN ' . $video_table . '_block t2 ON t1.id = t2.id WHERE t2.bid = ' . $bid . ' ORDER BY t2.weight ASC');
while ($row = $result->fetch()) {
    $row['thumb'] = Videos::cover($row, $module_upload);
    $row['cat_title'] = $global_array_cat[$row['catid']]['title'] ?? '';
    $row['source_name'] = Videos::SOURCES[$row['source']] ?? '';
    $row['date'] = nv_datetime_format((int) $row['publtime'], 1);
    $rows[] = $row;
}

$tpl = new \NukeViet\Template\NVSmarty();
$tpl->setTemplateDir(get_module_tpl_dir('group-videos.tpl'));
$tpl->assign('LANG', $nv_Lang);
$tpl->assign('MODULE_NAME', $module_name);
$tpl->assign('LINK', str_replace('&', '&amp;', $video_admin_url) . '&amp;' . NV_OP_VARIABLE . '=');
$tpl->assign('CHECKSS', csrf_create($video_csrf));
$tpl->assign('GROUP', $group);
$tpl->assign('ROWS', $rows);

$contents = $tpl->fetch('group-videos.tpl');

include NV_ROOTDIR . '/includes/header.php';
echo nv_admin_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
