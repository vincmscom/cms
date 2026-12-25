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

$page_url = NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=' . $module_name;

if ($nv_Request->isset_request('action', 'post')) {
    if (!csrf_check($nv_Request->get_string('checkss', 'post', ''), $csrf_key)) {
        nv_jsonOutput(['status' => 'error', 'mess' => $nv_Lang->getGlobal('error_checkss')]);
    }
    $action = $nv_Request->get_title('action', 'post', '');
    $id = $nv_Request->get_absint('id', 'post', 0);
    $row = $db->query('SELECT * FROM ' . NV_MOD_TABLE . '_send WHERE id = ' . $id)->fetch();
    if (empty($row)) {
        nv_jsonOutput(['status' => 'error', 'mess' => $nv_Lang->getModule('not_found')]);
    }

    if ($action === 'delete') {
        $db->query('DELETE FROM ' . NV_MOD_TABLE . '_reply WHERE id = ' . $id);
        $db->query('DELETE FROM ' . NV_MOD_TABLE . '_send WHERE id = ' . $id);
        nv_insert_logs(NV_LANG_DATA, $module_name, 'Delete contact', 'ID ' . $id, $admin_info['userid']);
        nv_jsonOutput(['status' => 'OK', 'mess' => $nv_Lang->getGlobal('save_success'), 'redirect' => nv_url_rewrite($page_url, true)]);
    }

    if ($action === 'reply') {
        $content = $nv_Request->get_textarea('content', '', NV_ALLOWED_HTML_TAGS, true);
        if (trim(strip_tags($content)) === '') {
            nv_jsonOutput(['status' => 'error', 'mess' => $nv_Lang->getModule('error_content')]);
        }
        $sent = nv_sendmail([$global_config['site_name'], $global_config['site_email']], $row['sender_email'], 'Re: ' . ($row['topic'] ?: $global_config['site_name']), $content . '<hr />' . $row['content']);
        if (!$sent) {
            nv_jsonOutput(['status' => 'error', 'mess' => $nv_Lang->getModule('error_mail')]);
        }
        $sth = $db->prepare('INSERT INTO ' . NV_MOD_TABLE . '_reply (id, reply_content, reply_time, reply_aid) VALUES (' . $id . ', :content, ' . NV_CURRENTTIME . ', ' . (int) $admin_info['admin_id'] . ')');
        $sth->execute([':content' => $content]);
        $db->query('UPDATE ' . NV_MOD_TABLE . '_send SET status = 2 WHERE id = ' . $id);
        nv_insert_logs(NV_LANG_DATA, $module_name, 'Reply contact', 'ID ' . $id, $admin_info['userid']);
        nv_jsonOutput(['status' => 'OK', 'mess' => $nv_Lang->getModule('reply_ok'), 'redirect' => nv_url_rewrite($page_url . '&id=' . $id, true)]);
    }

    nv_jsonOutput(['status' => 'error', 'mess' => $nv_Lang->getModule('not_found')]);
}

$tpl = new \NukeViet\Template\NVSmarty();
$tpl->registerPlugin('modifier', 'ddatetime', 'nv_datetime_format');
$tpl->assign('LANG', $nv_Lang);
$tpl->assign('CHECKSS', csrf_create($csrf_key));
$tpl->assign('PAGE_URL', $page_url);

$id = $nv_Request->get_absint('id', 'get', 0);
$row = $id ? $db->query('SELECT * FROM ' . NV_MOD_TABLE . '_send WHERE id = ' . $id)->fetch() : [];

if (!empty($row)) {
    if ($row['status'] == 0) {
        $db->query('UPDATE ' . NV_MOD_TABLE . '_send SET status = 1 WHERE id = ' . $id);
        $row['status'] = 1;
    }
    $page_title = $nv_Lang->getModule('detail');
    $tpl->setTemplateDir(get_module_tpl_dir('view.tpl'));
    $tpl->assign('ROW', $row);
    $tpl->assign('REPLIES', $db->query('SELECT * FROM ' . NV_MOD_TABLE . '_reply WHERE id = ' . $id . ' ORDER BY rid')->fetchAll());
    $contents = $tpl->fetch('view.tpl');
} else {
    $page_title = $nv_Lang->getModule('inbox');
    $status = $nv_Request->get_int('status', 'get', -1);
    $page = max(1, $nv_Request->get_int('page', 'get', 1));
    $per_page = 20;
    $where = '';
    $base_url = $page_url;
    if (in_array($status, [0, 1, 2], true)) {
        $where = ' WHERE status = ' . $status;
        $base_url .= '&status=' . $status;
    }
    $total = (int) $db->query('SELECT COUNT(*) FROM ' . NV_MOD_TABLE . '_send' . $where)->fetchColumn();
    $rows = $db->query('SELECT * FROM ' . NV_MOD_TABLE . '_send' . $where . ' ORDER BY id DESC LIMIT ' . $per_page . ' OFFSET ' . (($page - 1) * $per_page))->fetchAll();
    $tpl->setTemplateDir(get_module_tpl_dir('main.tpl'));
    $tpl->assign('ROWS', $rows);
    $tpl->assign('STATUS', $status);
    $tpl->assign('PAGINATION', nv_generate_page($base_url, $total, $per_page, $page));
    $contents = $tpl->fetch('main.tpl');
}

include NV_ROOTDIR . '/includes/header.php';
echo nv_admin_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
