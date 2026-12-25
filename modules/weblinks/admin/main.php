<?php

/**
 * VinCMS - Module liên kết website (weblinks)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_FILE_ADMIN')) {
    exit('Stop!!!');
}

$table = nv_weblinks_table($module_data, 'rows');

if ($nv_Request->isset_request('action', 'post')) {
    nv_weblinks_check_post();
    $action = $nv_Request->get_title('action', 'post', '');
    $id = $nv_Request->get_int('id', 'post', 0);
    if ($action == 'delete') {
        $db->query('DELETE FROM ' . $table . ' WHERE id = ' . $id);
        $db->query('DELETE FROM ' . nv_weblinks_table($module_data, 'report') . ' WHERE id = ' . $id);
        $db->query('DELETE FROM ' . nv_weblinks_table($module_data, 'stats') . ' WHERE id = ' . $id);
        nv_insert_logs(NV_LANG_DATA, $module_name, 'Delete', 'ID: ' . $id, $admin_info['userid']);
    } elseif ($action == 'toggle') {
        $db->query('UPDATE ' . $table . ' SET status = IF(status = 1, 0, 1), edittime = ' . NV_CURRENTTIME . ' WHERE id = ' . $id);
    } elseif ($action == 'check') {
        $row = $db->query('SELECT id, url, check_fail FROM ' . $table . ' WHERE id = ' . $id)->fetch();
        empty($row) and nv_weblinks_reply('error', 'Not found');
        $res = nv_weblinks_check_one($module_data, $row);
        $nv_Cache->delMod($module_name);
        nv_weblinks_reply('success', $nv_Lang->getModule('check_' . $res['state']) . ($res['code'] ? ' (HTTP ' . $res['code'] . ')' : ''), ['state' => $res['state']]);
    } elseif ($action == 'check_all') {
        // Mỗi lần gọi kiểm tra vài link, trình duyệt gọi tiếp đến khi hết
        $since = min(NV_CURRENTTIME, $nv_Request->get_int('since', 'post', 0)) ?: NV_CURRENTTIME;
        $where = ' WHERE status = 1 AND check_time < ' . $since;
        $rows = $db->query('SELECT id, url, check_fail FROM ' . $table . $where . ' ORDER BY check_time ASC LIMIT 3')->fetchAll();
        foreach ($rows as $row) {
            nv_weblinks_check_one($module_data, $row);
        }
        $nv_Cache->delMod($module_name);
        nv_weblinks_reply('success', '', ['since' => $since, 'left' => (int) $db->query('SELECT COUNT(*) FROM ' . $table . $where)->fetchColumn()]);
    } else {
        nv_weblinks_reply('error', 'Invalid action');
    }
    $nv_Cache->delMod($module_name);
    nv_weblinks_reply('success');
}

$cats = nv_weblinks_tree(nv_weblinks_categories($module_data, $module_name));
$search = [
    'q' => $nv_Request->get_title('q', 'get', ''),
    'catid' => $nv_Request->get_int('catid', 'get', 0),
    'filter' => $nv_Request->get_title('filter', 'get', '')
];
$filters = ['on' => 'status = 1', 'off' => 'status = 0', 'broken' => 'check_fail >= ' . NV_WEBLINKS_BROKEN, 'reported' => 'reports > 0'];
$where = [];
$params = [];
$base_url = $wl_admin_url;
if ($search['q'] !== '') {
    $where[] = '(title LIKE :q OR url LIKE :u)';
    $params[':q'] = $params[':u'] = '%' . addcslashes($search['q'], '_%\\') . '%';
    $base_url .= '&q=' . rawurlencode($search['q']);
}
if ($search['catid']) {
    $where[] = 'catid = ' . $search['catid'];
    $base_url .= '&catid=' . $search['catid'];
}
if (isset($filters[$search['filter']])) {
    $where[] = $filters[$search['filter']];
    $base_url .= '&filter=' . $search['filter'];
}
$where = empty($where) ? '' : ' WHERE ' . implode(' AND ', $where);
$page = $nv_Request->get_page('page', 'get', 1);
$per_page = 20;

$sth = $db->prepare('SELECT COUNT(*) FROM ' . $table . $where);
$sth->execute($params);
$total = (int) $sth->fetchColumn();

$sth = $db->prepare('SELECT id, catid, title, alias, url, featured, status, addtime, hitstotal, reports, check_time, check_code, check_fail FROM ' . $table . $where . ' ORDER BY addtime DESC, id DESC LIMIT ' . (($page - 1) * $per_page) . ', ' . $per_page);
$sth->execute($params);
$items = [];
while ($row = $sth->fetch()) {
    $cat = $cats[$row['catid']] ?? null;
    $row['cat'] = $cat['title'] ?? '—';
    $row['checked'] = $row['check_time'] ? date('d/m/Y H:i', $row['check_time']) : '';
    $row['state'] = !$row['check_time'] ? '' : ($row['check_fail'] >= NV_WEBLINKS_BROKEN ? 'broken' : ($row['check_fail'] ? 'suspect' : (($row['check_code'] >= 200 and $row['check_code'] < 300) ? 'ok' : 'unknown')));
    $row['link'] = $cat ? nv_url_rewrite(nv_weblinks_url($module_name, $cat['alias'] . '/' . $row['alias'] . '-' . $row['id'] . $global_config['rewrite_exturl']), true) : '';
    $items[] = $row;
}

$page_title = $module_info['custom_title'];
nv_weblinks_admin_page('main.tpl', [
    'ITEMS' => $items,
    'CATS' => $cats,
    'SEARCH' => $search,
    'SEARCH_HIDDEN' => [NV_LANG_VARIABLE => NV_LANG_DATA, NV_NAME_VARIABLE => $module_name],
    'ADMIN_SCRIPT' => NV_BASE_ADMINURL . 'index.php',
    'GENERATE_PAGE' => nv_generate_page(str_replace('&', '&amp;', $base_url), $total, $per_page, $page)
]);
