<?php

/**
 * VinCMS - Module tin tức
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_FILE_ADMIN')) {
    exit('Stop!!!');
}

$table = nv_news_table($module_data, 'rows');

if ($nv_Request->isset_request('action', 'post')) {
    nv_news_check_post();
    $action = $nv_Request->get_title('action', 'post', '');
    $id = $nv_Request->get_int('id', 'post', 0);
    if ($action == 'delete') {
        foreach (['rows', 'content', 'group_rows', 'tag_rows', 'ratings'] as $t) {
            $db->query('DELETE FROM ' . nv_news_table($module_data, $t) . ' WHERE id = ' . $id);
        }
        if (isset($site_mods['comment'])) {
            $db->query('DELETE FROM ' . NV_PREFIXLANG . '_comment WHERE module = ' . $db->quote($module_name) . ' AND id = ' . $id);
        }
        nv_insert_logs(NV_LANG_DATA, $module_name, 'Delete', 'ID: ' . $id, $admin_info['userid']);
    } elseif ($action == 'toggle') {
        $db->query('UPDATE ' . $table . ' SET status = IF(status = 1, 0, 1), edittime = ' . NV_CURRENTTIME . ' WHERE id = ' . $id);
        nv_insert_logs(NV_LANG_DATA, $module_name, 'Change status', 'ID: ' . $id, $admin_info['userid']);
    } else {
        nv_news_reply('error', 'Invalid action');
    }
    $nv_Cache->delMod($module_name);
    nv_news_reply('success');
}

nv_news_flush_hits($module_data);

$cats = nv_news_cat_tree(nv_news_categories($module_data, $module_name));
$search = [
    'q' => $nv_Request->get_title('q', 'get', ''),
    'catid' => $nv_Request->get_int('catid', 'get', 0),
    'status' => $nv_Request->get_int('status', 'get', -1)
];
$page = $nv_Request->get_page('page', 'get', 1);
$per_page = 20;
$where = [];
$params = [];
$base_url = $news_admin_url;
if ($search['q'] !== '') {
    $where[] = 'title LIKE :q';
    $params[':q'] = '%' . addcslashes($search['q'], '_%\\') . '%';
    $base_url .= '&q=' . rawurlencode($search['q']);
}
if ($search['catid']) {
    $where[] = 'catid = ' . $search['catid'];
    $base_url .= '&catid=' . $search['catid'];
}
if ($search['status'] == 0 or $search['status'] == 1) {
    $where[] = 'status = ' . $search['status'];
    $base_url .= '&status=' . $search['status'];
}
$where = empty($where) ? '' : ' WHERE ' . implode(' AND ', $where);

$sth = $db->prepare('SELECT COUNT(*) FROM ' . $table . $where);
$sth->execute($params);
$total = (int) $sth->fetchColumn();

$sth = $db->prepare('SELECT id, catid, title, alias, publtime, status, hitstotal FROM ' . $table . $where . ' ORDER BY publtime DESC, id DESC LIMIT ' . (($page - 1) * $per_page) . ', ' . $per_page);
$sth->execute($params);
$items = [];
while ($row = $sth->fetch()) {
    $cat = $cats[$row['catid']] ?? null;
    $row['cat'] = $cat['title'] ?? '—';
    $row['date'] = date('d/m/Y H:i', $row['publtime']);
    $row['scheduled'] = ($row['status'] == 1 and $row['publtime'] > NV_CURRENTTIME);
    $row['link'] = $cat ? nv_url_rewrite(NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;' . NV_OP_VARIABLE . '=' . $cat['alias'] . '/' . $row['alias'] . '-' . $row['id'] . $global_config['rewrite_exturl'], true) : '';
    $items[] = $row;
}

$page_title = $module_info['custom_title'];
nv_news_admin_page('main.tpl', [
    'ITEMS' => $items,
    'TOTAL' => $total,
    'CATS' => $cats,
    'SEARCH' => $search,
    'SEARCH_HIDDEN' => [NV_LANG_VARIABLE => NV_LANG_DATA, NV_NAME_VARIABLE => $module_name],
    'ADMIN_SCRIPT' => NV_BASE_ADMINURL . 'index.php',
    'GENERATE_PAGE' => nv_generate_page(str_replace('&', '&amp;', $base_url), $total, $per_page, $page)
]);
