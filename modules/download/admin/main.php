<?php

/**
 * VinCMS - Module download
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_FILE_ADMIN')) {
    exit('Stop!!!');
}

$table = nv_download_table($module_data, 'rows');

if ($nv_Request->isset_request('checkss', 'post')) {
    nv_download_check_post();
    $id = $nv_Request->get_int('id', 'post', 0);
    $action = $nv_Request->get_title('action', 'post', '');
    if ($action == 'delete') {
        nv_download_delete_files('id = ' . $id);
        foreach (['rows', 'content', 'group_rows', 'rating'] as $_t) {
            $db->query('DELETE FROM ' . nv_download_table($module_data, $_t) . ' WHERE id = ' . $id);
        }
        nv_insert_logs(NV_LANG_DATA, $module_name, 'Delete', 'ID: ' . $id, $admin_info['userid']);
    } elseif ($action == 'toggle') {
        $db->query('UPDATE ' . $table . ' SET status = 1 - status WHERE id = ' . $id);
    } else {
        nv_download_reply('error', 'Invalid action');
    }
    $nv_Cache->delMod($module_name);
    nv_download_reply('success');
}

$cats = nv_download_cat_tree(nv_download_categories($module_data, $module_name));
$q = $nv_Request->get_title('q', 'get', '', 100);
$catid = $nv_Request->get_int('catid', 'get', 0);
$status = $nv_Request->get_int('status', 'get', -1);
$page = max(1, min(100000, $nv_Request->get_int('page', 'get', 1)));
$per_page = 20;

$where = [];
$params = [];
$base_url = $dl_admin_url;
if ($q !== '') {
    $where[] = 'r.title LIKE :q';
    $params[':q'] = '%' . addcslashes($q, '_%\\') . '%';
    $base_url .= '&q=' . urlencode(nv_unhtmlspecialchars($q));
}
if (isset($cats[$catid])) {
    $where[] = 'r.catid IN (' . implode(',', array_map('intval', array_merge([$catid], array_keys(nv_download_cat_tree($cats, $catid))))) . ')';
    $base_url .= '&catid=' . $catid;
}
if ($status === 0 or $status === 1) {
    $where[] = 'r.status = ' . $status;
    $base_url .= '&status=' . $status;
}
$from = ' FROM ' . $table . ' r' . (empty($where) ? '' : ' WHERE ' . implode(' AND ', $where));

$sth = $db->prepare('SELECT COUNT(*)' . $from);
$sth->execute($params);
$total = (int) $sth->fetchColumn();

$sth = $db->prepare('SELECT r.id, r.catid, r.title, r.alias, r.status, r.addtime, r.hitsdown, (SELECT COUNT(*) FROM ' . nv_download_table($module_data, 'files') . ' f WHERE f.id = r.id) AS numfile' . $from . ' ORDER BY r.addtime DESC, r.id DESC LIMIT ' . (($page - 1) * $per_page) . ', ' . $per_page);
$sth->execute($params);
$items = [];
while ($row = $sth->fetch()) {
    $row['cat_title'] = $cats[$row['catid']]['title'] ?? '';
    $row['date'] = nv_datetime_format($row['addtime'], 1, 0);
    $row['view'] = isset($cats[$row['catid']]) ? nv_url_rewrite(nv_download_base($module_name) . $cats[$row['catid']]['alias'] . '/' . $row['alias'] . '-' . $row['id'] . $global_config['rewrite_exturl'], true) : '';
    $items[] = $row;
}

$page_title = $nv_Lang->getModule('list');
nv_download_admin_page('main.tpl', [
    'ITEMS' => $items,
    'CATS' => $cats,
    'Q' => $q,
    'CATID' => $catid,
    'STATUS' => $status,
    'GENERATE_PAGE' => nv_generate_page($base_url, $total, $per_page, $page),
    'MODULE_HIDDEN' => [NV_LANG_VARIABLE => NV_LANG_DATA, NV_NAME_VARIABLE => $module_name],
    'ADMIN_INDEX' => NV_BASE_ADMINURL . 'index.php'
]);
