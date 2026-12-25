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

$page_title = $nv_Lang->getModule('categories');
$self_url = $video_admin_url . '&' . NV_OP_VARIABLE . '=cat';
$groups_list = nv_groups_list();

if ($nv_Request->isset_request('action', 'post')) {
    nv_video_check_csrf();
    $action = $nv_Request->get_title('action', 'post', '');
    $catid = $nv_Request->get_absint('id', 'post', 0);
    if (!isset($global_array_cat[$catid])) {
        nv_video_error($nv_Lang->getModule('error_cat'));
    }

    if ($action == 'delete') {
        if (count(nv_video_cat_tree($catid)) > 1) {
            nv_video_error($nv_Lang->getModule('error_cat_has_sub'));
        }
        $num = (int) $db->query('SELECT COUNT(*) FROM ' . $video_table . '_rows WHERE catid = ' . $catid)->fetchColumn();
        if ($num) {
            nv_video_error($nv_Lang->getModule('error_cat_has_video', $num));
        }
        $db->query('DELETE FROM ' . $video_table . '_cat WHERE catid = ' . $catid);
        nv_video_fix_cat();
    } elseif ($action == 'weight') {
        $parentid = (int) $global_array_cat[$catid]['parentid'];
        $ids = array_map('intval', $db->query('SELECT catid FROM ' . $video_table . '_cat WHERE parentid = ' . $parentid . ' ORDER BY weight ASC')->fetchAll(PDO::FETCH_COLUMN));
        foreach (nv_video_reorder($ids, $catid, $nv_Request->get_absint('value', 'post', 0)) as $weight => $_id) {
            $db->query('UPDATE ' . $video_table . '_cat SET weight = ' . ($weight + 1) . ' WHERE catid = ' . $_id);
        }
        nv_video_fix_cat();
    } elseif ($action == 'status' or $action == 'inhome') {
        $db->query('UPDATE ' . $video_table . '_cat SET ' . $action . ' = ' . ($nv_Request->get_int('value', 'post', 0) ? 1 : 0) . ' WHERE catid = ' . $catid);
    } else {
        nv_video_error('Wrong action');
    }

    nv_insert_logs(NV_LANG_DATA, $module_name, 'video_cat_' . $action, 'ID: ' . $catid, $admin_info['userid']);
    $nv_Cache->delMod($module_name);
    nv_jsonOutput([
        'status' => 'success',
        'mess' => $nv_Lang->getGlobal('save_success')
    ]);
}

$catid = $nv_Request->get_absint('catid', 'get,post', 0);
$item = $global_array_cat[$catid] ?? [
    'catid' => 0,
    'parentid' => $nv_Request->get_absint('parentid', 'get', 0),
    'title' => '',
    'alias' => '',
    'description' => '',
    'keywords' => '',
    'image' => '',
    'inhome' => 1,
    'numlinks' => 6,
    'groups_view' => '6'
];
$catid = (int) $item['catid'];
$disabled = $catid ? nv_video_cat_tree($catid) : [];

if ($nv_Request->isset_request('save', 'post')) {
    nv_video_check_csrf();

    $parent_old = (int) $item['parentid'];
    $item['parentid'] = $nv_Request->get_absint('parentid', 'post', 0);
    $item['title'] = $nv_Request->get_title('title', 'post', '', 250);
    $item['alias'] = $nv_Request->get_title('alias', 'post', '', 230);
    $item['description'] = $nv_Request->get_textarea('description', '', 'br', 1);
    $item['keywords'] = $nv_Request->get_title('keywords', 'post', '', 250);
    $item['image'] = nv_video_upload_path($nv_Request->get_string('image', 'post', ''));
    $item['inhome'] = $nv_Request->get_int('inhome', 'post', 0) ? 1 : 0;
    $item['numlinks'] = min(30, max(1, $nv_Request->get_absint('numlinks', 'post', 6)));
    $_groups_post = $nv_Request->get_typed_array('groups_view', 'post', 'int', []);
    $item['groups_view'] = !empty($_groups_post) ? implode(',', nv_groups_post(array_intersect($_groups_post, array_keys($groups_list)))) : '1';

    if ($item['title'] === '') {
        nv_video_error($nv_Lang->getModule('error_title'), 'title');
    }
    if ($item['parentid'] and (!isset($global_array_cat[$item['parentid']]) or in_array($item['parentid'], $disabled, true))) {
        nv_video_error($nv_Lang->getModule('error_cat'), 'parentid');
    }
    $item['alias'] = nv_video_alias($item['alias'] ?: $item['title'], 'cat', $catid);
    if ($item['alias'] === '') {
        nv_video_error($nv_Lang->getModule('error_alias'), 'alias');
    }

    $fields = ['parentid', 'title', 'alias', 'description', 'keywords', 'image', 'inhome', 'numlinks', 'groups_view', 'edit_time'];
    $item['edit_time'] = NV_CURRENTTIME;
    if (!$catid or $parent_old != $item['parentid']) {
        $fields[] = 'weight';
        $item['weight'] = (int) $db->query('SELECT MAX(weight) FROM ' . $video_table . '_cat WHERE parentid = ' . $item['parentid'])->fetchColumn() + 1;
    }
    if (!$catid) {
        $fields[] = 'add_time';
        $item['add_time'] = NV_CURRENTTIME;
        $sql = 'INSERT INTO ' . $video_table . '_cat (' . implode(', ', $fields) . ') VALUES (:' . implode(', :', $fields) . ')';
    } else {
        $sql = 'UPDATE ' . $video_table . '_cat SET ' . implode(', ', array_map(fn ($f) => $f . ' = :' . $f, $fields)) . ' WHERE catid = ' . $catid;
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
    nv_video_fix_cat();

    nv_insert_logs(NV_LANG_DATA, $module_name, $catid ? 'video_cat_edit' : 'video_cat_add', $item['title'], $admin_info['userid']);
    $nv_Cache->delMod($module_name);
    nv_jsonOutput([
        'status' => 'success',
        'mess' => $nv_Lang->getGlobal('save_success'),
        'timeout' => 1000,
        'redirect' => $self_url
    ]);
}

$counts = $db->query('SELECT catid, COUNT(*) FROM ' . $video_table . '_rows GROUP BY catid')->fetchAll(PDO::FETCH_KEY_PAIR);
$siblings = array_count_values(array_map(fn ($c) => (int) $c['parentid'], $global_array_cat));
$cats = [];
foreach ($global_array_cat as $_id => $cat) {
    $cat['num'] = (int) ($counts[$_id] ?? 0);
    $cat['max'] = $siblings[(int) $cat['parentid']];
    $cat['link'] = NukeViet\Module\video\Shared\Videos::baseUrl($module_name) . '&amp;' . NV_OP_VARIABLE . '=' . $cat['alias'];
    $cats[] = $cat;
}
$item['description'] = nv_htmlspecialchars(nv_br2nl((string) $item['description']));
$item['image'] !== '' && $item['image'] = NV_BASE_SITEURL . NV_UPLOADS_DIR . '/' . $module_upload . '/' . $item['image'];
$item['groups_view'] = array_map('intval', explode(',', $item['groups_view']));

$tpl = new \NukeViet\Template\NVSmarty();
$tpl->setTemplateDir(get_module_tpl_dir('cat.tpl'));
$tpl->assign('LANG', $nv_Lang);
$tpl->assign('MODULE_NAME', $module_name);
$tpl->assign('LINK', str_replace('&', '&amp;', $video_admin_url) . '&amp;' . NV_OP_VARIABLE . '=');
$tpl->assign('CHECKSS', csrf_create($video_csrf));
$tpl->assign('CATS', $cats);
$tpl->assign('ITEM', $item);
$tpl->assign('DISABLED', $disabled);
$tpl->assign('GROUPS_LIST', $groups_list);
$tpl->assign('UPLOAD_DIR', NV_UPLOADS_DIR . '/' . $module_upload);

$contents = $tpl->fetch('cat.tpl');

include NV_ROOTDIR . '/includes/header.php';
echo nv_admin_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
