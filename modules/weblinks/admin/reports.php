<?php

/**
 * VinCMS - Module liên kết website (weblinks)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_FILE_ADMIN')) {
    exit('Stop!!!');
}

$table = nv_weblinks_table($module_data, 'report');
$rows_table = nv_weblinks_table($module_data, 'rows');

if ($nv_Request->isset_request('action', 'post')) {
    nv_weblinks_check_post();
    $action = $nv_Request->get_title('action', 'post', '');
    $id = $nv_Request->get_int('id', 'post', 0);
    // dismiss: bỏ qua; hide: ẩn liên kết. Cả hai đều đóng các báo cáo của liên kết
    in_array($action, ['dismiss', 'hide'], true) or nv_weblinks_reply('error', 'Invalid action');
    $db->query('UPDATE ' . $table . ' SET status = 1 WHERE id = ' . $id);
    $db->query('UPDATE ' . $rows_table . ' SET reports = 0' . ($action == 'hide' ? ', status = 0' : '') . ' WHERE id = ' . $id);
    nv_delete_notification(NV_LANG_DATA, $module_name, 'report', $id);
    nv_insert_logs(NV_LANG_DATA, $module_name, 'Report ' . $action, 'ID: ' . $id, $admin_info['userid']);
    $nv_Cache->delMod($module_name);
    nv_weblinks_reply('success');
}

$page = $nv_Request->get_page('page', 'get', 1);
$per_page = 20;
$total = (int) $db->query('SELECT COUNT(DISTINCT id) FROM ' . $table . ' WHERE status = 0')->fetchColumn();
$items = $db->query('SELECT r.id, r.title, r.url, r.status, COUNT(*) AS num, MAX(p.addtime) AS last FROM ' . $table . ' p INNER JOIN ' . $rows_table . ' r ON r.id = p.id WHERE p.status = 0 GROUP BY r.id, r.title, r.url, r.status ORDER BY num DESC, last DESC LIMIT ' . (($page - 1) * $per_page) . ', ' . $per_page)->fetchAll(PDO::FETCH_UNIQUE | PDO::FETCH_ASSOC);
if (!empty($items)) {
    foreach ($items as &$item) {
        $item['last'] = date('d/m/Y H:i', $item['last']);
        $item['details'] = [];
    }
    unset($item);
    $result = $db->query('SELECT id, reason, note, ip, addtime FROM ' . $table . ' WHERE status = 0 AND id IN (' . implode(',', array_map('intval', array_keys($items))) . ') ORDER BY addtime DESC LIMIT 500');
    while ($row = $result->fetch()) {
        if (count($items[$row['id']]['details']) < 10) {
            $row['reason'] = $nv_Lang->getModule('reason_' . $row['reason']);
            $row['date'] = date('d/m/Y H:i', $row['addtime']);
            $items[$row['id']]['details'][] = $row;
        }
    }
}

$page_title = $nv_Lang->getModule('reports');
nv_weblinks_admin_page('reports.tpl', [
    'ITEMS' => $items,
    'GENERATE_PAGE' => nv_generate_page(str_replace('&', '&amp;', $wl_admin_url . '&' . NV_OP_VARIABLE . '=reports'), $total, $per_page, $page)
]);
