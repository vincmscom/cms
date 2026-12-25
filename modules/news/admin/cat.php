<?php

/**
 * VinCMS - Module tin tức
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_FILE_ADMIN')) {
    exit('Stop!!!');
}

$table = nv_news_table($module_data, 'cat');
$cats = nv_news_cat_tree($db->query('SELECT * FROM ' . $table . ' ORDER BY weight ASC, catid ASC')->fetchAll(PDO::FETCH_UNIQUE | PDO::FETCH_ASSOC));
foreach ($cats as $k => &$c) {
    $c['catid'] = $k;
}
unset($c);

if ($nv_Request->isset_request('checkss', 'post')) {
    nv_news_check_post();
    $catid = $nv_Request->get_int('catid', 'post', 0);
    if ($nv_Request->get_title('action', 'post', '') == 'delete') {
        $used = $db->query('SELECT COUNT(*) FROM ' . nv_news_table($module_data, 'rows') . ' WHERE catid = ' . $catid)->fetchColumn()
            + $db->query('SELECT COUNT(*) FROM ' . $table . ' WHERE parentid = ' . $catid)->fetchColumn();
        if ($used) {
            nv_news_reply('error', $nv_Lang->getModule('error_cat_used'));
        }
        $db->query('DELETE FROM ' . $table . ' WHERE catid = ' . $catid);
        nv_insert_logs(NV_LANG_DATA, $module_name, 'Delete category', 'ID: ' . $catid, $admin_info['userid']);
    } else {
        $data = [
            'parentid' => $nv_Request->get_int('parentid', 'post', 0),
            'title' => $nv_Request->get_title('title', 'post', '', 250),
            'description' => $nv_Request->get_title('description', 'post', '', 500),
            'keywords' => $nv_Request->get_title('keywords', 'post', '', 250),
            'weight' => $nv_Request->get_int('weight', 'post', 0),
            'status' => $nv_Request->get_int('status', 'post', 0) ? 1 : 0,
            'view_type' => max(0, min(3, $nv_Request->get_int('view_type', 'post', 0)))
        ];
        if ($data['title'] === '') {
            nv_news_reply('error', $nv_Lang->getModule('error_title'), ['input' => 'title']);
        }
        // Không cho chọn chính nó hoặc con của nó làm chuyên mục cha
        if ($data['parentid'] and (!isset($cats[$data['parentid']]) or $data['parentid'] == $catid or ($catid and isset(nv_news_cat_tree($cats, $catid)[$data['parentid']])))) {
            nv_news_reply('error', $nv_Lang->getModule('error_parent'), ['input' => 'parentid']);
        }
        $data['alias'] = nv_news_unique_alias($table, 'catid', change_alias($nv_Request->get_title('alias', 'post', '') ?: $data['title']), $catid);
        if ($catid) {
            $sth = $db->prepare('UPDATE ' . $table . ' SET ' . implode(', ', array_map(fn($k) => $k . ' = :' . $k, array_keys($data))) . ' WHERE catid = ' . $catid);
        } else {
            $data['weight'] = $data['weight'] ?: 1 + (int) $db->query('SELECT MAX(weight) FROM ' . $table)->fetchColumn();
            $sth = $db->prepare('INSERT INTO ' . $table . ' (' . implode(', ', array_keys($data)) . ') VALUES (:' . implode(', :', array_keys($data)) . ')');
        }
        $sth->execute($data);
        nv_insert_logs(NV_LANG_DATA, $module_name, 'Save category', $data['title'], $admin_info['userid']);
    }
    $nv_Cache->delMod($module_name);
    nv_news_reply('success', $nv_Lang->getGlobal('save_success'), ['redirect' => $news_admin_url . '&' . NV_OP_VARIABLE . '=cat']);
}

$catid = $nv_Request->get_int('catid', 'get', 0);
$edit = $cats[$catid] ?? ['catid' => 0, 'parentid' => 0, 'title' => '', 'alias' => '', 'description' => '', 'keywords' => '', 'weight' => 0, 'status' => 1, 'view_type' => 0];

$page_title = $nv_Lang->getModule('categories');
nv_news_admin_page('cat.tpl', ['CATS' => $cats, 'DATA' => $edit]);
