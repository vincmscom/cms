<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */

if (!defined('NV_IS_FILE_ADMIN')) {
    exit('Stop!!!');
}

use NukeViet\Module\album\Shared\Albums;

$id = $nv_Request->get_absint('id', 'get,post', 0);
$cats = nv_album_all_cats();
$groups = $db->query('SELECT bid, title, adddefault FROM ' . NV_ALBUM_TABLE . '_block_cat ORDER BY weight ASC')->fetchAll();

if ($id > 0) {
    $row = $db->query('SELECT * FROM ' . NV_ALBUM_TABLE . '_rows WHERE id = ' . $id)->fetch();
    if (empty($row)) {
        nv_redirect_location(nv_album_admin_url());
    }
    $page_title = $nv_Lang->getModule('album_edit');
    $row_groups = array_map('intval', $db->query('SELECT bid FROM ' . NV_ALBUM_TABLE . '_block WHERE id = ' . $id)->fetchAll(PDO::FETCH_COLUMN));
} else {
    $row = [
        'id' => 0,
        'catid' => $nv_Request->get_absint('catid', 'get', 0),
        'title' => '',
        'alias' => '',
        'description' => '',
        'keywords' => '',
        'cover_id' => 0,
        'author' => $album_config['author'],
        'audio' => '',
        'display' => '',
        'status' => 1
    ];
    $page_title = $nv_Lang->getModule('album_add');
    $row_groups = array_map('intval', array_column(array_filter($groups, fn ($group) => !empty($group['adddefault'])), 'bid'));
}

if ($nv_Request->isset_request('save', 'post')) {
    nv_album_check_token($csrf_key);

    $row['title'] = $nv_Request->get_title('title', 'post', '', 250);
    $row['alias'] = $nv_Request->get_title('alias', 'post', '', 250);
    $row['catid'] = $nv_Request->get_absint('catid', 'post', 0);
    $row['description'] = $nv_Request->get_textarea('description', '', 'br', 1);
    $row['keywords'] = $nv_Request->get_title('keywords', 'post', '', 250);
    $row['author'] = $nv_Request->get_title('author', 'post', '', 150);
    $row['audio'] = nv_album_audio($nv_Request->get_title('audio', 'post', '', 255));
    $row['display'] = $nv_Request->get_title('display', 'post', '');
    $row['status'] = $nv_Request->get_absint('status', 'post', 0) ? 1 : 0;
    $row['cover_id'] = $nv_Request->get_absint('cover_id', 'post', 0);
    if (!in_array($row['display'], Albums::DETAIL_TYPES, true)) {
        $row['display'] = '';
    }

    if ($row['title'] === '') {
        nv_album_json('error', $nv_Lang->getModule('error_title'), ['input' => 'title']);
    }
    if (!isset($cats[$row['catid']])) {
        nv_album_json('error', $nv_Lang->getModule('error_cat'), ['input' => 'catid']);
    }
    $row['alias'] = nv_album_alias($row['alias'] !== '' ? $row['alias'] : $row['title'], 'album', $id);

    // Thứ tự ảnh do form gửi lên, chỉ nhận ảnh của album này hoặc ảnh chính quản trị này vừa tải lên
    $order = array_unique(array_filter(array_map('intval', explode(',', $nv_Request->get_string('image_ids', 'post', '')))));
    $allowed = array_map('intval', $db->query('SELECT id FROM ' . NV_ALBUM_TABLE . '_images WHERE ' . ($id ? 'album_id = ' . $id . ' OR ' : '') . '(album_id = 0 AND admin_id = ' . (int) $admin_info['admin_id'] . ')')->fetchAll(PDO::FETCH_COLUMN));
    $order = array_values(array_intersect($order, $allowed));
    if ($id) {
        // Ảnh của album mà form không gửi lên thì giữ lại, xếp cuối
        $current = array_map('intval', $db->query('SELECT id FROM ' . NV_ALBUM_TABLE . '_images WHERE album_id = ' . $id . ' ORDER BY weight ASC, id ASC')->fetchAll(PDO::FETCH_COLUMN));
        $order = array_merge($order, array_values(array_diff($current, $order)));
    }
    if (empty($order)) {
        nv_album_json('error', $nv_Lang->getModule('error_image'));
    }
    if (!in_array($row['cover_id'], $order, true)) {
        $row['cover_id'] = $order[0];
    }

    $new_groups = array_values(array_intersect(
        array_map('intval', array_column($groups, 'bid')),
        $nv_Request->get_typed_array('groups', 'post', 'int', [])
    ));

    try {
        $db->beginTransaction();

        $set = 'catid = :catid, title = :title, alias = :alias, description = :description, keywords = :keywords, author = :author, audio = :audio, cover_id = :cover_id, display = :display, num_images = :num_images, status = :status, edit_time = ' . NV_CURRENTTIME;
        if ($id) {
            $stmt = $db->prepare('UPDATE ' . NV_ALBUM_TABLE . '_rows SET ' . $set . ' WHERE id = ' . $id);
        } else {
            $stmt = $db->prepare('INSERT INTO ' . NV_ALBUM_TABLE . '_rows SET ' . $set . ', add_time = ' . NV_CURRENTTIME . ', admin_id = ' . (int) $admin_info['admin_id']);
        }
        foreach (['title', 'alias', 'description', 'keywords', 'author', 'audio', 'display'] as $field) {
            $stmt->bindValue(':' . $field, $row[$field], PDO::PARAM_STR);
        }
        foreach (['catid', 'cover_id', 'status'] as $field) {
            $stmt->bindValue(':' . $field, $row[$field], PDO::PARAM_INT);
        }
        $stmt->bindValue(':num_images', count($order), PDO::PARAM_INT);
        $stmt->execute();
        $is_new = !$id;
        if ($is_new) {
            $id = (int) $db->lastInsertId();
        }

        $stmt = $db->prepare('UPDATE ' . NV_ALBUM_TABLE . '_images SET album_id = ' . $id . ', weight = :weight WHERE id = :id');
        foreach ($order as $i => $image_id) {
            $stmt->bindValue(':weight', $i + 1, PDO::PARAM_INT);
            $stmt->bindValue(':id', $image_id, PDO::PARAM_INT);
            $stmt->execute();
        }

        // Nhóm tin: album mới vào nhóm đứng đầu
        $old_groups = $is_new ? [] : $row_groups;
        foreach (array_diff($new_groups, $old_groups) as $bid) {
            $db->query('INSERT IGNORE INTO ' . NV_ALBUM_TABLE . '_block (bid, id, weight) VALUES (' . $bid . ', ' . $id . ', 0)');
            nv_album_fix_weight('_block', 'id', 'bid = ' . $bid);
        }
        foreach (array_diff($old_groups, $new_groups) as $bid) {
            $db->query('DELETE FROM ' . NV_ALBUM_TABLE . '_block WHERE bid = ' . $bid . ' AND id = ' . $id);
            nv_album_fix_weight('_block', 'id', 'bid = ' . $bid);
        }

        $db->commit();
    } catch (Throwable $e) {
        if ($db->inTransaction()) {
            $db->rollBack();
        }
        trigger_error(print_r($e, true));
        nv_album_json('error', $nv_Lang->getModule('error_save'));
    }

    nv_insert_logs(NV_LANG_DATA, $module_name, $is_new ? 'Add album' : 'Edit album', 'ID: ' . $id, $admin_info['userid']);
    $nv_Cache->delMod($module_name);
    nv_album_json('OK', $nv_Lang->getGlobal('save_success'), ['redirect' => nv_album_admin_url()]);
}

$images = [];
if ($id) {
    $result = $db->query('SELECT * FROM ' . NV_ALBUM_TABLE . '_images WHERE album_id = ' . $id . ' ORDER BY weight ASC, id ASC');
    while ($image = $result->fetch()) {
        $image += Albums::imageUrls($module_name, $image['file'], $image['has_thumb']);
        $images[] = $image;
    }
}
$row['description'] = nv_br2nl((string) $row['description']);
foreach ($images as $i => $image) {
    $images[$i]['description'] = nv_br2nl((string) $image['description']);
}

$tpl = nv_album_tpl('content.tpl');
$tpl->assign('DATA', $row);
$tpl->assign('IMAGES', $images);
$tpl->assign('CATS', $cats);
$tpl->assign('GROUPS', $groups);
$tpl->assign('ROW_GROUPS', $row_groups);
$tpl->assign('SECTIONS', array_unique(array_filter(array_column($images, 'section'))));
// Giữ ảnh gốc thì trình duyệt không thu nhỏ trước khi gửi
$tpl->assign('MAX_SIZE', empty($album_config['keep_original']) ? (int) $album_config['max_size'] : 0);
$tpl->assign('QUALITY', (int) $album_config['quality']);
$tpl->assign('MAX_BYTES', (int) min(NV_UPLOAD_MAX_FILESIZE, nv_converttoBytes(ini_get('upload_max_filesize')), nv_converttoBytes(ini_get('post_max_size')) - 65536));
$contents = $tpl->fetch('content.tpl');

include NV_ROOTDIR . '/includes/header.php';
echo nv_admin_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
