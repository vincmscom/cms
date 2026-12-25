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

$page_title = $nv_Lang->getModule('groups');
$self_url = $video_admin_url . '&' . NV_OP_VARIABLE . '=groups';

$groups = [];
$result = $db->query('SELECT t1.*, (SELECT COUNT(*) FROM ' . $video_table . '_block t2 WHERE t2.bid = t1.bid) AS num FROM ' . $video_table . '_block_cat t1 ORDER BY t1.weight ASC');
while ($row = $result->fetch()) {
    $groups[(int) $row['bid']] = $row;
}

/**
 * @param array $ids
 */
function nv_video_fix_groups(array $ids): void
{
    global $db, $video_table;

    foreach (array_values($ids) as $weight => $bid) {
        $db->query('UPDATE ' . $video_table . '_block_cat SET weight = ' . ($weight + 1) . ' WHERE bid = ' . (int) $bid);
    }
}

if ($nv_Request->isset_request('action', 'post')) {
    nv_video_check_csrf();
    $action = $nv_Request->get_title('action', 'post', '');
    $bid = $nv_Request->get_absint('id', 'post', 0);
    if (!isset($groups[$bid])) {
        nv_video_error($nv_Lang->getModule('error_group'));
    }

    if ($action == 'delete') {
        $db->query('DELETE FROM ' . $video_table . '_block WHERE bid = ' . $bid);
        $db->query('DELETE FROM ' . $video_table . '_block_cat WHERE bid = ' . $bid);
        nv_video_fix_groups(array_diff(array_keys($groups), [$bid]));
    } elseif ($action == 'weight') {
        nv_video_fix_groups(nv_video_reorder(array_keys($groups), $bid, $nv_Request->get_absint('value', 'post', 0)));
    } elseif ($action == 'adddefault') {
        $db->query('UPDATE ' . $video_table . '_block_cat SET adddefault = ' . ($nv_Request->get_int('value', 'post', 0) ? 1 : 0) . ' WHERE bid = ' . $bid);
    } else {
        nv_video_error('Wrong action');
    }

    nv_insert_logs(NV_LANG_DATA, $module_name, 'video_group_' . $action, 'ID: ' . $bid, $admin_info['userid']);
    $nv_Cache->delMod($module_name);
    nv_jsonOutput([
        'status' => 'success',
        'mess' => $nv_Lang->getGlobal('save_success')
    ]);
}

$bid = $nv_Request->get_absint('bid', 'get,post', 0);
$item = $groups[$bid] ?? [
    'bid' => 0,
    'title' => '',
    'alias' => '',
    'description' => '',
    'keywords' => '',
    'image' => '',
    'adddefault' => 0
];
$bid = (int) $item['bid'];

if ($nv_Request->isset_request('save', 'post')) {
    nv_video_check_csrf();

    $item['title'] = $nv_Request->get_title('title', 'post', '', 250);
    $item['alias'] = $nv_Request->get_title('alias', 'post', '', 230);
    $item['description'] = $nv_Request->get_textarea('description', '', 'br', 1);
    $item['keywords'] = $nv_Request->get_title('keywords', 'post', '', 250);
    $item['image'] = nv_video_upload_path($nv_Request->get_string('image', 'post', ''));
    $item['adddefault'] = $nv_Request->get_int('adddefault', 'post', 0) ? 1 : 0;
    $item['edit_time'] = NV_CURRENTTIME;

    if ($item['title'] === '') {
        nv_video_error($nv_Lang->getModule('error_title'), 'title');
    }
    $item['alias'] = nv_video_alias($item['alias'] ?: $item['title'], 'block_cat', $bid);
    if ($item['alias'] === '') {
        nv_video_error($nv_Lang->getModule('error_alias'), 'alias');
    }

    $fields = ['title', 'alias', 'description', 'keywords', 'image', 'adddefault', 'edit_time'];
    if (!$bid) {
        array_push($fields, 'weight', 'add_time');
        $item['weight'] = count($groups) + 1;
        $item['add_time'] = NV_CURRENTTIME;
        $sql = 'INSERT INTO ' . $video_table . '_block_cat (' . implode(', ', $fields) . ') VALUES (:' . implode(', :', $fields) . ')';
    } else {
        $sql = 'UPDATE ' . $video_table . '_block_cat SET ' . implode(', ', array_map(fn ($f) => $f . ' = :' . $f, $fields)) . ' WHERE bid = ' . $bid;
    }
    try {
        $stmt = $db->prepare($sql);
        foreach ($fields as $field) {
            $stmt->bindValue(':' . $field, $item[$field], is_int($item[$field]) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmt->execute();
    } catch (Throwable $e) {
        trigger_error($e);
        nv_video_error($nv_Lang->getModule('error_save'));
    }

    nv_insert_logs(NV_LANG_DATA, $module_name, $bid ? 'video_group_edit' : 'video_group_add', $item['title'], $admin_info['userid']);
    $nv_Cache->delMod($module_name);
    nv_jsonOutput([
        'status' => 'success',
        'mess' => $nv_Lang->getGlobal('save_success'),
        'timeout' => 1000,
        'redirect' => $self_url
    ]);
}

$item['description'] = nv_htmlspecialchars(nv_br2nl((string) $item['description']));
$item['image'] !== '' && $item['image'] = NV_BASE_SITEURL . NV_UPLOADS_DIR . '/' . $module_upload . '/' . $item['image'];

$tpl = new \NukeViet\Template\NVSmarty();
$tpl->setTemplateDir(get_module_tpl_dir('groups.tpl'));
$tpl->assign('LANG', $nv_Lang);
$tpl->assign('MODULE_NAME', $module_name);
$tpl->assign('LINK', str_replace('&', '&amp;', $video_admin_url) . '&amp;' . NV_OP_VARIABLE . '=');
$tpl->assign('CHECKSS', csrf_create($video_csrf));
$tpl->assign('GROUPS', $groups);
$tpl->assign('ITEM', $item);
$tpl->assign('UPLOAD_DIR', NV_UPLOADS_DIR . '/' . $module_upload);

$contents = $tpl->fetch('groups.tpl');

include NV_ROOTDIR . '/includes/header.php';
echo nv_admin_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
