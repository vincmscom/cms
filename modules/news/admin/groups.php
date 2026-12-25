<?php

/**
 * VinCMS - Module tin tức
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_FILE_ADMIN')) {
    exit('Stop!!!');
}

$table = nv_news_table($module_data, 'groups');

if ($nv_Request->isset_request('checkss', 'post')) {
    nv_news_check_post();
    $gid = $nv_Request->get_int('gid', 'post', 0);
    if ($nv_Request->get_title('action', 'post', '') == 'delete') {
        $db->query('DELETE FROM ' . $table . ' WHERE gid = ' . $gid);
        $db->query('DELETE FROM ' . nv_news_table($module_data, 'group_rows') . ' WHERE gid = ' . $gid);
        nv_insert_logs(NV_LANG_DATA, $module_name, 'Delete group', 'ID: ' . $gid, $admin_info['userid']);
    } else {
        $data = [
            'title' => $nv_Request->get_title('title', 'post', '', 250),
            'description' => $nv_Request->get_title('description', 'post', '', 500),
            'weight' => $nv_Request->get_int('weight', 'post', 0),
            'status' => $nv_Request->get_int('status', 'post', 0) ? 1 : 0
        ];
        if ($data['title'] === '') {
            nv_news_reply('error', $nv_Lang->getModule('error_title'), ['input' => 'title']);
        }
        $data['alias'] = nv_news_unique_alias($table, 'gid', change_alias($nv_Request->get_title('alias', 'post', '') ?: $data['title']), $gid);
        if ($gid) {
            $sth = $db->prepare('UPDATE ' . $table . ' SET ' . implode(', ', array_map(fn($k) => $k . ' = :' . $k, array_keys($data))) . ' WHERE gid = ' . $gid);
        } else {
            $data['weight'] = $data['weight'] ?: 1 + (int) $db->query('SELECT MAX(weight) FROM ' . $table)->fetchColumn();
            $sth = $db->prepare('INSERT INTO ' . $table . ' (' . implode(', ', array_keys($data)) . ') VALUES (:' . implode(', :', array_keys($data)) . ')');
        }
        $sth->execute($data);
        nv_insert_logs(NV_LANG_DATA, $module_name, 'Save group', $data['title'], $admin_info['userid']);
    }
    $nv_Cache->delMod($module_name);
    nv_news_reply('success', $nv_Lang->getGlobal('save_success'), ['redirect' => $news_admin_url . '&' . NV_OP_VARIABLE . '=groups']);
}

$items = $db->query('SELECT g.*, (SELECT COUNT(*) FROM ' . nv_news_table($module_data, 'group_rows') . ' x WHERE x.gid = g.gid) AS num FROM ' . $table . ' g ORDER BY weight ASC, gid ASC')->fetchAll();
$gid = $nv_Request->get_int('gid', 'get', 0);
$edit = ['gid' => 0, 'title' => '', 'alias' => '', 'description' => '', 'weight' => 0, 'status' => 1];
foreach ($items as &$item) {
    if ($item['gid'] == $gid) {
        $edit = $item;
    }
    $item['link'] = nv_url_rewrite(NV_BASE_SITEURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&amp;' . NV_NAME_VARIABLE . '=' . $module_name . '&amp;' . NV_OP_VARIABLE . '=groups/' . $item['alias'], true);
}
unset($item);

$page_title = $nv_Lang->getModule('groups');
nv_news_admin_page('groups.tpl', ['ITEMS' => $items, 'DATA' => $edit]);
