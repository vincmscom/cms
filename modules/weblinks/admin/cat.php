<?php

/**
 * VinCMS - Module liên kết website (weblinks)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_FILE_ADMIN')) {
    exit('Stop!!!');
}

$table = nv_weblinks_table($module_data, 'cat');
$cats = nv_weblinks_tree($db->query('SELECT * FROM ' . $table . ' ORDER BY weight ASC, catid ASC')->fetchAll(PDO::FETCH_UNIQUE | PDO::FETCH_ASSOC));
foreach ($cats as $k => &$c) {
    $c['catid'] = $k;
}
unset($c);

if ($nv_Request->isset_request('checkss', 'post')) {
    nv_weblinks_check_post();
    $catid = $nv_Request->get_int('catid', 'post', 0);
    isset($cats[$catid]) or $catid = 0;
    if ($nv_Request->get_title('action', 'post', '') == 'delete') {
        $used = $db->query('SELECT COUNT(*) FROM ' . nv_weblinks_table($module_data, 'rows') . ' WHERE catid = ' . $catid)->fetchColumn()
            + $db->query('SELECT COUNT(*) FROM ' . $table . ' WHERE parentid = ' . $catid)->fetchColumn();
        $used and nv_weblinks_reply('error', $nv_Lang->getModule('error_cat_used'));
        $db->query('DELETE FROM ' . $table . ' WHERE catid = ' . $catid);
        nv_insert_logs(NV_LANG_DATA, $module_name, 'Delete category', 'ID: ' . $catid, $admin_info['userid']);
    } else {
        $data = [
            'parentid' => $nv_Request->get_int('parentid', 'post', 0),
            'title' => $nv_Request->get_title('title', 'post', '', 250),
            'description' => $nv_Request->get_title('description', 'post', '', 500),
            'keywords' => $nv_Request->get_title('keywords', 'post', '', 250),
            'image' => nv_weblinks_post_image($module_upload),
            'icon' => $nv_Request->get_title('icon', 'post', ''),
            'color' => $nv_Request->get_title('color', 'post', ''),
            'weight' => max(0, min(60000, $nv_Request->get_int('weight', 'post', 0))),
            'status' => $nv_Request->get_int('status', 'post', 0) ? 1 : 0
        ];
        $data['title'] === '' and nv_weblinks_reply('error', $nv_Lang->getModule('error_title'), ['input' => 'title']);
        // Không cho chọn chính nó hoặc con của nó làm chuyên mục cha
        if ($data['parentid'] and (!isset($cats[$data['parentid']]) or $data['parentid'] == $catid or ($catid and isset(nv_weblinks_tree($cats, $catid)[$data['parentid']])))) {
            nv_weblinks_reply('error', $nv_Lang->getModule('error_parent'), ['input' => 'parentid']);
        }
        in_array($data['icon'], NV_WEBLINKS_ICONS, true) or $data['icon'] = '';
        preg_match('/^#[0-9a-f]{6}$/i', $data['color']) or $data['color'] = '';
        $data['alias'] = nv_weblinks_unique_alias($table, 'catid', change_alias($nv_Request->get_title('alias', 'post', '') ?: $data['title']), $catid);
        $catid or $data['weight'] = $data['weight'] ?: 1 + (int) $db->query('SELECT MAX(weight) FROM ' . $table)->fetchColumn();
        nv_weblinks_save($table, $data, 'catid', $catid);
        nv_insert_logs(NV_LANG_DATA, $module_name, 'Save category', $data['title'], $admin_info['userid']);
    }
    $nv_Cache->delMod($module_name);
    nv_weblinks_reply('success', $nv_Lang->getGlobal('save_success'), ['redirect' => $wl_admin_url . '&' . NV_OP_VARIABLE . '=cat']);
}

$catid = $nv_Request->get_int('catid', 'get', 0);
$edit = $cats[$catid] ?? ['catid' => 0, 'parentid' => 0, 'title' => '', 'alias' => '', 'description' => '', 'keywords' => '', 'image' => '', 'icon' => '', 'color' => '', 'weight' => 0, 'status' => 1];
$edit = nv_weblinks_cat_style($edit);
empty($edit['image']) or $edit['image'] = nv_weblinks_image($module_upload, $edit['image']);

$page_title = $nv_Lang->getModule('categories');
nv_weblinks_admin_page('cat.tpl', ['CATS' => array_map('nv_weblinks_cat_style', $cats), 'ICONS' => NV_WEBLINKS_ICONS, 'DATA' => $edit, 'UPLOADS' => NV_UPLOADS_DIR . '/' . $module_upload]);
