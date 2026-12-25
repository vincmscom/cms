<?php

/**
 * VinCMS - Module tin tức
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_FILE_ADMIN')) {
    exit('Stop!!!');
}

$table = nv_news_table($module_data, 'rows');
$id = $nv_Request->get_int('id', 'get', 0);
$cats = nv_news_cat_tree(nv_news_categories($module_data, $module_name));
$groups = $db->query('SELECT gid, title FROM ' . nv_news_table($module_data, 'groups') . ' ORDER BY weight ASC')->fetchAll();

$row = ['catid' => 0, 'title' => '', 'alias' => '', 'hometext' => '', 'bodyhtml' => '', 'image' => '', 'imagealt' => '', 'description' => '', 'keywords' => '', 'status' => 1, 'publtime' => 0];
$row_groups = [];
if ($id) {
    $row = $db->query('SELECT r.*, c.bodyhtml FROM ' . $table . ' r INNER JOIN ' . nv_news_table($module_data, 'content') . ' c ON c.id = r.id WHERE r.id = ' . $id)->fetch();
    empty($row) and nv_redirect_location($news_admin_url);
    $row_groups = $db->query('SELECT gid FROM ' . nv_news_table($module_data, 'group_rows') . ' WHERE id = ' . $id)->fetchAll(PDO::FETCH_COLUMN);
}

if ($nv_Request->isset_request('checkss', 'post')) {
    nv_news_check_post();
    $data = [
        'catid' => $nv_Request->get_int('catid', 'post', 0),
        'title' => $nv_Request->get_title('title', 'post', '', 250),
        'alias' => $nv_Request->get_title('alias', 'post', '', 250),
        'hometext' => $nv_Request->get_textarea('hometext', '', 'br', 1),
        'bodyhtml' => $nv_Request->get_editor('bodyhtml', '', NV_ALLOWED_HTML_TAGS),
        'imagealt' => $nv_Request->get_title('imagealt', 'post', '', 250),
        'description' => $nv_Request->get_title('description', 'post', '', 300),
        'keywords' => nv_strtolower($nv_Request->get_title('keywords', 'post', '', 250)),
        'status' => $nv_Request->get_int('save_publish', 'post', 0) ? 1 : 0
    ];
    if ($data['title'] === '') {
        nv_news_reply('error', $nv_Lang->getModule('error_title'), ['input' => 'title']);
    }
    if (!isset($cats[$data['catid']])) {
        nv_news_reply('error', $nv_Lang->getModule('error_cat'), ['input' => 'catid']);
    }
    if (trim(strip_tags($data['bodyhtml'], '<img><iframe><video><table>')) === '') {
        nv_news_reply('error', $nv_Lang->getModule('error_body'), ['input' => 'bodyhtml']);
    }
    $data['alias'] = nv_news_unique_alias($table, 'id', change_alias($data['alias'] ?: $data['title']), $id);

    $image = $nv_Request->get_string('image', 'post', '');
    $data['image'] = '';
    if (nv_is_file($image, NV_UPLOADS_DIR . '/' . $module_upload)) {
        $data['image'] = substr($image, strlen(NV_BASE_SITEURL . NV_UPLOADS_DIR . '/' . $module_upload . '/'));
    }

    // Giờ đăng: để trống thì giữ giờ cũ hoặc lấy giờ hiện tại
    $time = $nv_Request->get_title('publtime', 'post', '');
    if (preg_match('/^(\d{4})\-(\d{2})\-(\d{2})T(\d{2}):(\d{2})$/', $time, $m) and (!$row['publtime'] or $time !== date('Y-m-d\TH:i', $row['publtime']))) {
        $data['publtime'] = mktime($m[4], $m[5], 0, $m[2], $m[3], $m[1]);
    } else {
        $data['publtime'] = $row['publtime'] ?: NV_CURRENTTIME;
    }
    $data['edittime'] = NV_CURRENTTIME;

    $body = $data['bodyhtml'];
    unset($data['bodyhtml']);
    if (!$id) {
        $data['addtime'] = NV_CURRENTTIME;
        $data['admin_id'] = $admin_info['admin_id'];
        $sth = $db->prepare('INSERT INTO ' . $table . ' (' . implode(', ', array_keys($data)) . ') VALUES (:' . implode(', :', array_keys($data)) . ')');
    } else {
        $sth = $db->prepare('UPDATE ' . $table . ' SET ' . implode(', ', array_map(fn($k) => $k . ' = :' . $k, array_keys($data))) . ' WHERE id = ' . $id);
    }
    foreach ($data as $key => $value) {
        $sth->bindValue(':' . $key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
    }
    $sth->execute();
    $new_id = $id ?: (int) $db->lastInsertId();

    $sth = $db->prepare('REPLACE INTO ' . nv_news_table($module_data, 'content') . ' (id, bodyhtml) VALUES (:id, :bodyhtml)');
    $sth->bindValue(':id', $new_id, PDO::PARAM_INT);
    $sth->bindValue(':bodyhtml', $body, PDO::PARAM_STR);
    $sth->execute();

    $db->query('DELETE FROM ' . nv_news_table($module_data, 'group_rows') . ' WHERE id = ' . $new_id);
    $sth = $db->prepare('INSERT INTO ' . nv_news_table($module_data, 'group_rows') . ' (gid, id) VALUES (:gid, ' . $new_id . ')');
    $valid = array_column($groups, 'gid');
    foreach (array_unique($nv_Request->get_typed_array('groups', 'post', 'int', [])) as $gid) {
        if (in_array($gid, $valid)) {
            $sth->execute([':gid' => $gid]);
        }
    }

    nv_news_save_tags($module_data, $new_id, $data['keywords']);
    nv_news_make_thumbs($module_upload, $data['image']);
    nv_insert_logs(NV_LANG_DATA, $module_name, $id ? 'Edit' : 'Add', 'ID: ' . $new_id, $admin_info['userid']);
    $nv_Cache->delMod($module_name);
    nv_news_reply('success', $nv_Lang->getGlobal('save_success'), ['redirect' => $news_admin_url]);
}

if (defined('NV_EDITOR')) {
    require_once NV_ROOTDIR . '/' . NV_EDITORSDIR . '/' . NV_EDITOR . '/nv.php';
}
$body = htmlspecialchars(nv_editor_br2nl($row['bodyhtml']));
$uploads = NV_UPLOADS_DIR . '/' . $module_upload;
if (defined('NV_EDITOR') and nv_function_exists('nv_aleditor')) {
    $editor = nv_aleditor('bodyhtml', '100%', '420px', $body, '', $uploads, $uploads);
} else {
    $editor = '<textarea class="form-control" name="bodyhtml" id="' . $module_data . '_bodyhtml" rows="20">' . $body . '</textarea>';
}
$row['hometext'] = nv_htmlspecialchars(nv_br2nl($row['hometext']));
if (!empty($row['image'])) {
    $row['image'] = NV_BASE_SITEURL . $uploads . '/' . $row['image'];
}
$row['publtime'] = $row['publtime'] ? date('Y-m-d\TH:i', $row['publtime']) : '';

$page_title = $nv_Lang->getModule($id ? 'edit_article' : 'add_article');
nv_news_admin_page('content.tpl', [
    'ID' => $id,
    'DATA' => $row,
    'EDITOR' => $editor,
    'EDITOR_ID' => $module_data . '_bodyhtml',
    'CATS' => $cats,
    'GROUPS' => $groups,
    'ROW_GROUPS' => $row_groups,
    'UPLOADS' => $uploads,
    'CAN_AI' => defined('NV_IS_SPADMIN'),
    'AI_READY' => !empty($module_config[$module_name]['ai_key']),
    'AI_CHECKSS' => csrf_create($admin_info['admin_id'] . '_' . $module_name . '_ai')
]);
