<?php

/**
 * VinCMS - Module home (trang chủ)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_FILE_ADMIN')) {
    exit('Stop!!!');
}

// Danh mục và bài viết có cùng các ô nhập nên dùng chung một form
$is_cat = $nv_Request->get_title('type', 'get', '') == 'cat';
$table = nv_home_table($module_data, $is_cat ? 'cat' : 'rows');
$id = $nv_Request->get_int('id', 'get', 0);
$cats = nv_home_cats($module_data, $module_name);
$list_url = $home_admin_url . ($is_cat ? '&' . NV_OP_VARIABLE . '=cat' : '');

$row = ['title1' => '', 'title2' => '', 'title3' => '', 'title4' => '', 'image1' => '', 'image2' => '', 'bodyhtml' => '', 'link' => '', 'link_text' => '', 'newtab' => 0, 'status' => 1, 'weight' => 0];
$is_cat or $row += ['catid' => $nv_Request->get_int('catid', 'get', 0)];
if ($id) {
    $row = $db->query('SELECT * FROM ' . $table . ' WHERE id = ' . $id)->fetch();
    empty($row) and nv_redirect_location($list_url);
}

if ($nv_Request->isset_request('checkss', 'post')) {
    nv_home_check_post();
    $data = [
        'title1' => nv_home_text('title1'),
        'title2' => nv_home_text('title2'),
        'title3' => nv_home_text('title3'),
        'title4' => nv_home_text('title4'),
        'link_text' => nv_home_text('button_text'),
        'newtab' => $nv_Request->get_int('newtab', 'post', 0) ? 1 : 0,
        'bodyhtml' => $nv_Request->get_editor('bodyhtml', '', NV_ALLOWED_HTML_TAGS),
        'status' => $nv_Request->get_int('status', 'post', 0) ? 1 : 0,
        'edittime' => NV_CURRENTTIME
    ];
    if (!$is_cat) {
        $data['catid'] = $nv_Request->get_int('catid', 'post', 0);
        if (!isset($cats[$data['catid']])) {
            nv_home_reply('error', $nv_Lang->getModule('error_cat'), ['input' => 'catid']);
        }
    }
    if ($data['title1'] === '') {
        nv_home_reply('error', $nv_Lang->getModule('error_title1'), ['input' => 'title1']);
    }
    foreach (['image1', 'image2'] as $name) {
        $data[$name] = nv_home_check_image($nv_Request->get_string($name, 'post', ''));
        if ($data[$name] === false) {
            nv_home_reply('error', $nv_Lang->getModule('error_image'), ['input' => $name]);
        }
    }
    $data['link'] = nv_home_check_link($nv_Request->get_string('link', 'post', ''));
    if ($data['link'] === false) {
        nv_home_reply('error', $nv_Lang->getModule('error_link'), ['input' => 'link']);
    }
    // Có mô tả mà thiếu link thì nút sẽ không hiện, nên báo ngay. Ô nhập tên button_text vì form của lõi tìm ô lỗi theo tiền tố, trùng với link
    if ($data['link'] === '' and $data['link_text'] !== '') {
        nv_home_reply('error', $nv_Lang->getModule('error_link_empty'), ['input' => 'link']);
    }

    $where = $is_cat ? '' : 'catid = ' . $data['catid'];
    // Mục mới hoặc bài chuyển sang danh mục khác thì xếp cuối
    if (!$id or (!$is_cat and $data['catid'] != $row['catid'])) {
        $data['weight'] = 1 + (int) $db->query('SELECT MAX(weight) FROM ' . $table . ($where ? ' WHERE ' . $where : ''))->fetchColumn();
    }
    $id or $data['addtime'] = NV_CURRENTTIME;
    $new_id = nv_home_save($table, $id, $data);
    if ($id and !$is_cat and $data['catid'] != $row['catid']) {
        nv_home_sort($table, 'catid = ' . (int) $row['catid']);
    }
    nv_insert_logs(NV_LANG_DATA, $module_name, ($id ? 'Edit' : 'Add') . ($is_cat ? ' category' : ' post'), 'ID: ' . $new_id, $admin_info['userid']);
    $nv_Cache->delMod($module_name);
    nv_home_reply('success', $nv_Lang->getGlobal('save_success'), ['redirect' => $list_url . ($is_cat ? '' : '&catid=' . $data['catid'])]);
}

if (defined('NV_EDITOR')) {
    require_once NV_ROOTDIR . '/' . NV_EDITORSDIR . '/' . NV_EDITOR . '/nv.php';
}
$uploads = NV_UPLOADS_DIR . '/' . $module_upload;
$body = htmlspecialchars(nv_editor_br2nl($row['bodyhtml']));
if (defined('NV_EDITOR') and nv_function_exists('nv_aleditor')) {
    $editor = nv_aleditor('bodyhtml', '100%', '320px', $body, '', $uploads, $uploads);
} else {
    $editor = '<textarea class="form-control" name="bodyhtml" id="' . $module_data . '_bodyhtml" rows="12">' . $body . '</textarea>';
}
$row['image1'] = nv_home_image($row['image1']);
$row['image2'] = nv_home_image($row['image2']);

$page_title = $nv_Lang->getModule(($id ? 'edit_' : 'add_') . ($is_cat ? 'category' : 'post'));
nv_home_admin_page('content.tpl', [
    'IS_CAT' => $is_cat,
    'ID' => $id,
    'DATA' => $row,
    'CATS' => $cats,
    'EDITOR' => $editor,
    'UPLOADS' => $uploads,
    'BACK' => str_replace('&', '&amp;', $list_url)
]);
