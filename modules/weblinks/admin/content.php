<?php

/**
 * VinCMS - Module liên kết website (weblinks)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_FILE_ADMIN')) {
    exit('Stop!!!');
}

$table = nv_weblinks_table($module_data, 'rows');
$id = $nv_Request->get_int('id', 'get', 0);
$cats = nv_weblinks_tree(nv_weblinks_categories($module_data, $module_name));

$row = ['catid' => 0, 'title' => '', 'alias' => '', 'url' => '', 'image' => '', 'hometext' => '', 'bodyhtml' => '', 'description' => '', 'keywords' => '', 'rel' => 'nofollow', 'status' => 1, 'featured' => 0];
if ($id) {
    $row = $db->query('SELECT * FROM ' . $table . ' WHERE id = ' . $id)->fetch();
    empty($row) and nv_redirect_location($wl_admin_url);
}

// Đường dẫn đã có ở liên kết khác hay chưa
$duplicate = function ($url) use ($db, $table, $id) {
    $sth = $db->prepare('SELECT title FROM ' . $table . ' WHERE url IN (:a, :b) AND id != ' . (int) $id . ' LIMIT 1');
    // So cả hai dạng có và không có dấu / ở cuối
    $raw = rtrim(nv_unhtmlspecialchars($url), '/');
    $sth->execute([':a' => nv_htmlspecialchars($raw), ':b' => nv_htmlspecialchars($raw . '/')]);

    return $sth->fetchColumn();
};

if ($nv_Request->isset_request('checkss', 'post')) {
    nv_weblinks_check_post();
    $url = trim(nv_unhtmlspecialchars($nv_Request->get_title('url', 'post', '', 700)));

    if ($nv_Request->get_title('action', 'post', '') == 'fetch') {
        nv_weblinks_valid_url($url) or nv_weblinks_reply('error', $nv_Lang->getModule('error_url'));
        $res = nv_weblinks_fetch($url);
        if ($res['code'] != 200 or $res['body'] === '') {
            nv_weblinks_reply('error', $nv_Lang->getModule($res['error'] == 'blocked' ? 'error_blocked' : 'error_fetch') . ($res['code'] ? ' (HTTP ' . $res['code'] . ')' : ''));
        }
        $meta = nv_weblinks_parse_meta($res['body'], $res['type'], $res['url']);
        $image = $meta['image'] === '' ? '' : nv_weblinks_save_image($module_upload, $meta['image']);
        $dup = $duplicate(nv_htmlspecialchars($url));
        nv_weblinks_reply('success', $dup ? $nv_Lang->getModule('error_duplicate') . ' ' . $dup : '', ['data' => [
            'title' => $meta['title'],
            'hometext' => $meta['description'],
            'description' => $meta['description'],
            'keywords' => $meta['keywords'],
            'image' => $image === '' ? '' : NV_BASE_SITEURL . NV_UPLOADS_DIR . '/' . $module_upload . '/' . $image
        ]]);
    }

    $rel = $nv_Request->get_title('rel', 'post', 'nofollow');
    $data = [
        'catid' => $nv_Request->get_int('catid', 'post', 0),
        'title' => $nv_Request->get_title('title', 'post', '', 250),
        'alias' => $nv_Request->get_title('alias', 'post', '', 180),
        'url' => nv_htmlspecialchars($url),
        'image' => nv_weblinks_post_image($module_upload),
        'hometext' => $nv_Request->get_textarea('hometext', '', 'br', 1),
        'bodyhtml' => $nv_Request->get_editor('bodyhtml', '', NV_ALLOWED_HTML_TAGS),
        'description' => $nv_Request->get_title('description', 'post', '', 300),
        'keywords' => $nv_Request->get_title('keywords', 'post', '', 250),
        'rel' => isset(NV_WEBLINKS_REL[$rel]) ? $rel : 'nofollow',
        'status' => $nv_Request->get_int('status', 'post', 0) ? 1 : 0,
        'featured' => $nv_Request->get_int('featured', 'post', 0) ? 1 : 0,
        'edittime' => NV_CURRENTTIME
    ];
    if ($data['title'] === '') {
        nv_weblinks_reply('error', $nv_Lang->getModule('error_title'), ['input' => 'title']);
    }
    if (!nv_weblinks_valid_url($url)) {
        nv_weblinks_reply('error', $nv_Lang->getModule('error_url'), ['input' => 'url']);
    }
    if ($dup = $duplicate($data['url'])) {
        nv_weblinks_reply('error', $nv_Lang->getModule('error_duplicate') . ' ' . $dup, ['input' => 'url']);
    }
    if (!isset($cats[$data['catid']])) {
        nv_weblinks_reply('error', $nv_Lang->getModule('error_cat'), ['input' => 'catid']);
    }
    $data['alias'] = nv_weblinks_unique_alias($table, 'id', change_alias($data['alias'] ?: $data['title']), $id);
    if (!$id) {
        $data['addtime'] = NV_CURRENTTIME;
        $data['admin_id'] = (int) $admin_info['admin_id'];
    } elseif ($data['url'] !== $row['url']) {
        // Đổi địa chỉ thì kiểm tra lại từ đầu
        $data += ['check_time' => 0, 'check_code' => 0, 'check_fail' => 0];
    }
    $new_id = nv_weblinks_save($table, $data, 'id', $id);
    nv_insert_logs(NV_LANG_DATA, $module_name, $id ? 'Edit' : 'Add', 'ID: ' . $new_id, $admin_info['userid']);
    $nv_Cache->delMod($module_name);
    nv_weblinks_reply('success', $nv_Lang->getGlobal('save_success'), ['redirect' => $wl_admin_url]);
}

if (defined('NV_EDITOR')) {
    require_once NV_ROOTDIR . '/' . NV_EDITORSDIR . '/' . NV_EDITOR . '/nv.php';
}
$body = htmlspecialchars(nv_editor_br2nl($row['bodyhtml']));
$uploads = NV_UPLOADS_DIR . '/' . $module_upload;
if (defined('NV_EDITOR') and nv_function_exists('nv_aleditor')) {
    $editor = nv_aleditor('bodyhtml', '100%', '320px', $body, '', $uploads, $uploads);
} else {
    $editor = '<textarea class="form-control" name="bodyhtml" rows="12">' . $body . '</textarea>';
}
$row['hometext'] = nv_htmlspecialchars(nv_br2nl($row['hometext']));
empty($row['image']) or $row['image'] = nv_weblinks_image($module_upload, $row['image']);

$page_title = $nv_Lang->getModule($id ? 'edit_link' : 'add_link');
nv_weblinks_admin_page('content.tpl', ['ID' => $id, 'DATA' => $row, 'EDITOR' => $editor, 'CATS' => $cats, 'UPLOADS' => $uploads]);
