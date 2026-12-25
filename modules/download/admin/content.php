<?php

/**
 * VinCMS - Module download
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_FILE_ADMIN')) {
    exit('Stop!!!');
}

$table = nv_download_table($module_data, 'rows');
$table_files = nv_download_table($module_data, 'files');
$id = $nv_Request->get_int('id', 'get', 0);
$cats = nv_download_cat_tree(nv_download_categories($module_data, $module_name));
$groups = $db->query('SELECT gid, title FROM ' . nv_download_table($module_data, 'groups') . ' ORDER BY weight ASC')->fetchAll();
$user_groups = nv_groups_list();

$row = ['catid' => 0, 'title' => '', 'alias' => '', 'hometext' => '', 'bodyhtml' => '', 'image' => '', 'imagealt' => '', 'version' => '', 'author' => '', 'requirements' => '', 'description' => '', 'keywords' => '', 'language' => '', 'changelog' => '', 'groups_download' => '6', 'status' => 1];
$row_groups = [];
if ($id) {
    $row = $db->query('SELECT r.*, c.bodyhtml FROM ' . $table . ' r INNER JOIN ' . nv_download_table($module_data, 'content') . ' c ON c.id = r.id WHERE r.id = ' . $id)->fetch();
    empty($row) and nv_redirect_location($dl_admin_url);
    $row_groups = $db->query('SELECT gid FROM ' . nv_download_table($module_data, 'group_rows') . ' WHERE id = ' . $id)->fetchAll(PDO::FETCH_COLUMN);
}

if ($nv_Request->isset_request('checkss', 'post')) {
    nv_download_check_post();
    $data = [
        'catid' => $nv_Request->get_int('catid', 'post', 0),
        'title' => $nv_Request->get_title('title', 'post', '', 250),
        'alias' => $nv_Request->get_title('alias', 'post', '', 250),
        'hometext' => $nv_Request->get_textarea('hometext', '', 'br', 1),
        'imagealt' => $nv_Request->get_title('imagealt', 'post', '', 250),
        'version' => $nv_Request->get_title('version', 'post', '', 50),
        'author' => $nv_Request->get_title('author', 'post', '', 150),
        'requirements' => $nv_Request->get_title('requirements', 'post', '', 250),
        'description' => $nv_Request->get_title('description', 'post', '', 300),
        'keywords' => $nv_Request->get_title('keywords', 'post', '', 250),
        'language' => $nv_Request->get_title('language_name', 'post', '', 50),
        'changelog' => $nv_Request->get_textarea('changelog', '', 'br', 1),
        'status' => $nv_Request->get_int('save_publish', 'post', 0) ? 1 : 0
    ];
    $body = $nv_Request->get_editor('bodyhtml', '', NV_ALLOWED_HTML_TAGS);
    if ($data['title'] === '') {
        nv_download_reply('error', $nv_Lang->getModule('error_title'), ['input' => 'title']);
    }
    if (!isset($cats[$data['catid']])) {
        nv_download_reply('error', $nv_Lang->getModule('error_cat'), ['input' => 'catid']);
    }
    $view = array_intersect($nv_Request->get_typed_array('groups_download', 'post', 'int', []), array_keys($user_groups));
    $data['groups_download'] = implode(',', nv_groups_post($view));

    // Danh sách file và liên kết theo đúng thứ tự trên form
    $fids = $nv_Request->get_typed_array('f_fid', 'post', 'int', []);
    $titles = $nv_Request->get_typed_array('f_title', 'post', 'title', []);
    $urls = $nv_Request->get_typed_array('f_url', 'post', 'string', []);
    $files = [];
    foreach ($fids as $i => $fid) {
        $title = nv_substr(trim($titles[$i] ?? ''), 0, 250);
        if ($fid > 0) {
            // Chỉ nhận file của tài nguyên này hoặc file mình vừa tải lên
            $old = $db->query('SELECT fid, title FROM ' . $table_files . ' WHERE fid = ' . (int) $fid . ' AND (' . ($id ? 'id = ' . $id . ' OR ' : '') . '(id = 0 AND admin_id = ' . (int) $admin_info['admin_id'] . '))')->fetch();
            $old and $files[] = ['fid' => $old['fid'], 'title' => $title ?: $old['title'], 'url' => ''];
        } else {
            $url = trim(nv_unhtmlspecialchars($urls[$i] ?? ''));
            if ($url === '') {
                continue;
            }
            if (!preg_match('/^https?:\/\/[^\s"\'<>]+$/i', $url) or nv_strlen($url) > 500) {
                nv_download_reply('error', $nv_Lang->getModule('error_url'));
            }
            $files[] = ['fid' => 0, 'title' => $title ?: $data['title'], 'url' => $url];
        }
    }
    if ($data['status'] and empty($files)) {
        nv_download_reply('error', $nv_Lang->getModule('error_no_file'));
    }

    $data['alias'] = nv_download_unique_alias($table, 'id', change_alias($data['alias'] ?: $data['title']), $id);
    $data['image'] = nv_download_post_image('image');
    $data['edittime'] = NV_CURRENTTIME;
    if (!$id) {
        $data['addtime'] = NV_CURRENTTIME;
        $data['admin_id'] = $admin_info['admin_id'];
        $sth = $db->prepare('INSERT INTO ' . $table . ' (' . implode(', ', array_keys($data)) . ') VALUES (:' . implode(', :', array_keys($data)) . ')');
    } else {
        $sth = $db->prepare('UPDATE ' . $table . ' SET ' . implode(', ', array_map(fn($k) => $k . ' = :' . $k, array_keys($data))) . ' WHERE id = ' . $id);
    }
    $sth->execute($data);
    $new_id = $id ?: (int) $db->lastInsertId();

    $sth = $db->prepare('REPLACE INTO ' . nv_download_table($module_data, 'content') . ' (id, bodyhtml) VALUES (:id, :bodyhtml)');
    $sth->execute([':id' => $new_id, ':bodyhtml' => $body]);

    $keep = [];
    foreach ($files as $weight => $file) {
        if ($file['fid']) {
            $sth = $db->prepare('UPDATE ' . $table_files . ' SET id = ' . $new_id . ', title = :title, weight = ' . (int) $weight . ' WHERE fid = ' . (int) $file['fid']);
            $sth->execute([':title' => $file['title']]);
            $keep[] = (int) $file['fid'];
        } else {
            $sth = $db->prepare('INSERT INTO ' . $table_files . ' (id, admin_id, title, path, is_link, ext, weight, addtime) VALUES (' . $new_id . ', ' . (int) $admin_info['admin_id'] . ', :title, :path, 1, :ext, ' . (int) $weight . ', ' . NV_CURRENTTIME . ')');
            $sth->execute([':title' => $file['title'], ':path' => $file['url'], ':ext' => nv_download_ext($file['url'])]);
            $keep[] = (int) $db->lastInsertId();
        }
    }
    // File bị bỏ khỏi danh sách thì xoá hẳn
    nv_download_delete_files('id = ' . $new_id . (empty($keep) ? '' : ' AND fid NOT IN (' . implode(',', $keep) . ')'));

    $db->query('DELETE FROM ' . nv_download_table($module_data, 'group_rows') . ' WHERE id = ' . $new_id);
    $sth = $db->prepare('INSERT INTO ' . nv_download_table($module_data, 'group_rows') . ' (gid, id) VALUES (:gid, ' . $new_id . ')');
    $valid = array_column($groups, 'gid');
    foreach (array_unique($nv_Request->get_typed_array('groups', 'post', 'int', [])) as $gid) {
        in_array($gid, $valid) and $sth->execute([':gid' => $gid]);
    }

    nv_download_make_thumbs($module_upload, $data['image']);
    nv_insert_logs(NV_LANG_DATA, $module_name, $id ? 'Edit' : 'Add', 'ID: ' . $new_id, $admin_info['userid']);
    $nv_Cache->delMod($module_name);
    nv_download_reply('success', $nv_Lang->getGlobal('save_success'), ['redirect' => $dl_admin_url]);
}

if (defined('NV_EDITOR')) {
    require_once NV_ROOTDIR . '/' . NV_EDITORSDIR . '/' . NV_EDITOR . '/nv.php';
}
$body = htmlspecialchars(nv_editor_br2nl($row['bodyhtml']));
$uploads = NV_UPLOADS_DIR . '/' . $module_upload;
if (defined('NV_EDITOR') and nv_function_exists('nv_aleditor')) {
    $editor = nv_aleditor('bodyhtml', '100%', '360px', $body, '', $uploads, $uploads);
} else {
    $editor = '<textarea class="form-control" name="bodyhtml" rows="15">' . $body . '</textarea>';
}
$row['hometext'] = nv_htmlspecialchars(nv_br2nl($row['hometext']));
$row['changelog'] = nv_htmlspecialchars(nv_br2nl((string) $row['changelog']));
empty($row['image']) or $row['image'] = NV_BASE_SITEURL . $uploads . '/' . $row['image'];
nv_download_file_dir($module_upload);

$files = [];
if ($id) {
    foreach ($db->query('SELECT * FROM ' . $table_files . ' WHERE id = ' . $id . ' ORDER BY weight ASC, fid ASC')->fetchAll() as $file) {
        $file['url'] = $file['is_link'] ? nv_htmlspecialchars($file['path']) : '';
        $file['size_text'] = nv_download_size($file['size']);
        $file['missing'] = (!$file['is_link'] and nv_download_file_path($module_upload, $file['path']) === '');
        $files[] = $file;
    }
}

$page_title = $nv_Lang->getModule($id ? 'edit_item' : 'add_item');
nv_download_admin_page('content.tpl', [
    'ID' => $id,
    'DATA' => $row,
    'EDITOR' => $editor,
    'CATS' => $cats,
    'GROUPS' => $groups,
    'ROW_GROUPS' => $row_groups,
    'USER_GROUPS' => $user_groups,
    'VIEW_GROUPS' => explode(',', $row['groups_download']),
    'FILES' => $files,
    'UPLOADS' => $uploads,
    'UPLOAD_CHECKSS' => csrf_create($admin_info['admin_id'] . '_' . $module_name . '_upload'),
    'CHUNK_SIZE' => nv_download_chunk_size(),
    'MAX_SIZE' => max(1, (int) ($module_config[$module_name]['max_size'] ?? 512)),
    'FILE_EXT' => $module_config[$module_name]['file_ext'] ?? ''
]);
