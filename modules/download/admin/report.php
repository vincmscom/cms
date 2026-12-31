<?php

/**
 * VinCMS - Module download
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_FILE_ADMIN')) {
    exit('Stop!!!');
}

$table = nv_download_table($module_data, 'report');

if ($nv_Request->isset_request('checkss', 'post')) {
    nv_download_check_post();
    $rid = $nv_Request->get_int('rid', 'post', 0);
    $action = $nv_Request->get_title('action', 'post', '');
    if ($action == 'done') {
        $db->query('UPDATE ' . $table . ' SET status = 1 WHERE rid = ' . $rid);
        nv_status_notification(NV_LANG_DATA, $module_name, 'report_new', $rid);
    } elseif ($action == 'delete') {
        $db->query('DELETE FROM ' . $table . ' WHERE rid = ' . $rid);
        nv_delete_notification(NV_LANG_DATA, $module_name, 'report_new', $rid);
    } else {
        nv_download_reply('error', 'Invalid action');
    }
    nv_download_reply('success');
}

$status = $nv_Request->get_int('status', 'get', 0) ? 1 : 0;
$page = max(1, min(100000, $nv_Request->get_int('page', 'get', 1)));
$per_page = 20;
$total = (int) $db->query('SELECT COUNT(*) FROM ' . $table . ' WHERE status = ' . $status)->fetchColumn();

$result = $db->query('SELECT p.*, r.title AS item_title, f.title AS file_title FROM ' . $table . ' p LEFT JOIN ' . nv_download_table($module_data, 'rows') . ' r ON r.id = p.id LEFT JOIN ' . nv_download_table($module_data, 'files') . ' f ON f.fid = p.fid WHERE p.status = ' . $status . ' ORDER BY p.addtime DESC, p.rid DESC LIMIT ' . (($page - 1) * $per_page) . ', ' . $per_page);
$items = [];
while ($row = $result->fetch()) {
    $row['reason_text'] = $nv_Lang->getModule('report_reason_' . $row['reason']);
    $row['date'] = nv_datetime_format($row['addtime'], 1, 0);
    $items[] = $row;
}

$page_title = $nv_Lang->getModule('reports');
nv_download_admin_page('report.tpl', [
    'ITEMS' => $items,
    'STATUS' => $status,
    'GENERATE_PAGE' => nv_generate_page($dl_admin_url . '&' . NV_OP_VARIABLE . '=report&status=' . $status, $total, $per_page, $page)
]);
