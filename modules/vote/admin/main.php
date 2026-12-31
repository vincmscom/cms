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
$table = vote_table($module_data);

if ($nv_Request->isset_request('action', 'post')) {
    if (!csrf_check($nv_Request->get_string('checkss', 'post', ''), $csrf_key)) {
        nv_jsonOutput(['status' => 'error', 'mess' => $nv_Lang->getGlobal('error_checkss')]);
    }
    $id = $nv_Request->get_absint('id', 'post', 0);
    if ($nv_Request->get_title('action', 'post', '') === 'delete') {
        $db->query('DELETE FROM ' . $table . '_log WHERE poll_id = ' . $id);
        $db->query('DELETE FROM ' . $table . '_option WHERE poll_id = ' . $id);
        $db->query('DELETE FROM ' . $table . '_poll WHERE id = ' . $id);
        nv_insert_logs(NV_LANG_DATA, $module_name, 'Delete poll', 'ID ' . $id, $admin_info['userid']);
    }
    nv_jsonOutput(['status' => 'OK', 'redirect' => nv_url_rewrite($page_url, true)]);
}

// Xuất kết quả ra file CSV
$export = $nv_Request->get_absint('export', 'get', 0);
if ($export) {
    $poll = $db->query('SELECT * FROM ' . $table . '_poll WHERE id = ' . $export)->fetch();
    $poll or nv_redirect_location($page_url);
    $cell = static function ($value): string {
        $value = html_entity_decode((string) $value, ENT_QUOTES, 'UTF-8');

        // Chặn công thức khi mở bằng Excel
        return preg_match('/^[=+\-@\t\r]/', $value) ? "'" . $value : $value;
    };
    $titles = [];
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="vote-' . $export . '.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    $put = static fn (array $row) => fputcsv($out, array_map($cell, $row), ',', '"', '');
    $put([$poll['title']]);
    $put([$nv_Lang->getModule('option'), $nv_Lang->getModule('votes'), '%']);
    foreach (vote_options($module_data, $export) as $row) {
        $titles[$row['id']] = $row['title'];
        $put([$row['title'], $row['votes'], $row['percent']]);
    }
    $put([]);
    $put([$nv_Lang->getModule('time'), $nv_Lang->getModule('member'), 'IP', $nv_Lang->getModule('option')]);
    $result = $db->query('SELECT l.*, u.username FROM ' . $table . '_log l LEFT JOIN ' . NV_USERS_GLOBALTABLE . ' u ON u.userid = l.userid WHERE l.poll_id = ' . $export . ' ORDER BY l.id');
    while ($row = $result->fetch()) {
        $chosen = array_map(static fn ($i) => $titles[$i] ?? '#' . $i, explode(',', $row['choices']));
        $put([nv_date('d/m/Y H:i', $row['vote_time']), $row['username'] ?? '', $row['ip'], implode('; ', $chosen)]);
    }
    exit;
}

$page_title = $nv_Lang->getModule('polls');
$page = max(1, min(100000, $nv_Request->get_int('page', 'get', 1)));
$total = (int) $db->query('SELECT COUNT(*) FROM ' . $table . '_poll')->fetchColumn();
$rows = vote_polls($module_data, '1', 'p.id DESC', 20, ($page - 1) * 20);
foreach ($rows as &$row) {
    $row['state'] = !$row['act'] ? 'off' : ($row['start_time'] > NV_CURRENTTIME ? 'wait' : (vote_is_open($row) ? 'open' : 'ended'));
    $row['options'] = vote_options($module_data, (int) $row['id']);
}
unset($row);

$contents = vote_tpl('main.tpl', $module_name, [
    'ROWS' => $rows,
    'PAGE_URL' => $page_url,
    'CHECKSS' => csrf_create($csrf_key),
    'PAGINATION' => nv_generate_page($page_url, $total, 20, $page)
]);

include NV_ROOTDIR . '/includes/header.php';
echo nv_admin_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
