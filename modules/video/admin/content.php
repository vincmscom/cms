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

use NukeViet\Module\video\Shared\Videos;

if (empty($global_array_cat)) {
    // Phải có chuyên mục trước
    nv_redirect_location($video_admin_url . '&' . NV_OP_VARIABLE . '=cat');
}

$id = $nv_Request->get_absint('id', 'get,post', 0);
$row = [
    'id' => 0,
    'catid' => $nv_Request->get_absint('catid', 'get', 0),
    'title' => '',
    'alias' => '',
    'source' => 'upload',
    'source_id' => '',
    'source_url' => '',
    'filepath' => '',
    'ratio' => '16x9',
    'duration' => 0,
    'image' => '',
    'hometext' => '',
    'bodyhtml' => '',
    'keywords' => '',
    'allowed_comm' => $video_config['setcomm'],
    'status' => 1,
    'publtime' => NV_CURRENTTIME
];
if ($id) {
    $row = $db->query('SELECT * FROM ' . $video_table . '_rows WHERE id = ' . $id)->fetch();
    if (empty($row)) {
        nv_redirect_location($video_admin_url);
    }
}
$page_title = $nv_Lang->getModule($id ? 'content_edit' : 'content_add');

$groups_list = nv_groups_list();
$groups = [];
$result = $db->query('SELECT bid, title, adddefault FROM ' . $video_table . '_block_cat ORDER BY weight ASC');
while ($_row = $result->fetch()) {
    $groups[(int) $_row['bid']] = $_row;
}
$groups_old = $id ? array_map('intval', $db->query('SELECT bid FROM ' . $video_table . '_block WHERE id = ' . $id)->fetchAll(PDO::FETCH_COLUMN)) : [];

if ($nv_Request->isset_request('save', 'post')) {
    nv_video_check_csrf();

    $old = $row;
    $row['catid'] = $nv_Request->get_absint('catid', 'post', 0);
    $row['title'] = $nv_Request->get_title('title', 'post', '', 250);
    $row['alias'] = $nv_Request->get_title('alias', 'post', '', 250);
    $row['ratio'] = $nv_Request->get_title('ratio', 'post', '16x9');
    $row['duration'] = min(8388607, $nv_Request->get_absint('duration', 'post', 0));
    $row['hometext'] = $nv_Request->get_textarea('hometext', '', 'br', 1);
    $row['bodyhtml'] = $nv_Request->get_editor('bodyhtml', '', NV_ALLOWED_HTML_TAGS);
    $row['keywords'] = $nv_Request->get_title('keywords', 'post', '', 250);
    $row['status'] = $nv_Request->get_int('status', 'post', 0) ? 1 : 0;
    $row['publtime'] = nv_d2u_post($nv_Request->get_title('publtime', 'post', '')) ?: NV_CURRENTTIME;
    $_groups_post = $nv_Request->get_typed_array('allowed_comm', 'post', 'int', []);
    $row['allowed_comm'] = !empty($_groups_post) ? implode(',', nv_groups_post(array_intersect($_groups_post, array_keys($groups_list)))) : '';
    !isset(Videos::RATIOS[$row['ratio']]) && $row['ratio'] = '16x9';

    if ($row['title'] === '') {
        nv_video_error($nv_Lang->getModule('error_title'), 'title');
    }
    if (!isset($global_array_cat[$row['catid']])) {
        nv_video_error($nv_Lang->getModule('error_cat'), 'catid');
    }
    $row['alias'] = nv_video_alias($row['alias'] ?: $row['title'], 'rows') ?: 'video';

    // Nguồn video
    $info = [];
    if ($nv_Request->get_title('source_type', 'post', 'upload') == 'upload') {
        $row['filepath'] = nv_video_upload_path($nv_Request->get_string('filepath', 'post', ''));
        if ($row['filepath'] === '') {
            nv_video_error($nv_Lang->getModule('error_file', NV_UPLOADS_DIR . '/' . $module_upload), 'filepath');
        }
        if (!isset(Videos::FILE_TYPES[strtolower(pathinfo($row['filepath'], PATHINFO_EXTENSION))])) {
            nv_video_error($nv_Lang->getModule('error_file_type', implode(', ', array_keys(Videos::FILE_TYPES))), 'filepath');
        }
        $row['source'] = 'upload';
        $row['source_id'] = $row['source_url'] = '';
    } else {
        $info = nv_video_resolve($nv_Request->get_string('source_url', 'post', '', false, false));
        if (empty($info)) {
            nv_video_error($nv_Lang->getModule('error_url'), 'source_url');
        }
        if (!empty($info['unresolved'])) {
            nv_video_error($nv_Lang->getModule('error_url_short'), 'source_url');
        }
        $row['source'] = $info['source'];
        $row['source_id'] = $info['id'];
        $row['source_url'] = $info['url'];
        $row['filepath'] = '';
    }

    // Ảnh đại diện: ảnh được chọn, ảnh chụp từ video, cuối cùng là ảnh của nền tảng
    $warning = '';
    $row['image'] = nv_video_upload_path($nv_Request->get_string('image', 'post', ''));
    if ($row['image'] === '') {
        $frame = $nv_Request->get_string('frame_data', 'post', '');
        if ($row['source'] == 'upload' and $frame !== '') {
            $row['image'] = nv_video_save_image((string) base64_decode($frame, true), $row['alias']);
        } elseif (in_array($row['source'], ['youtube', 'tiktok'], true)) {
            $row['image'] = nv_video_remote_image($info, $row['alias']);
        }
        $row['image'] === '' && $warning = ' ' . $nv_Lang->getModule('warning_no_image');
    }
    $row['image'] !== '' && nv_video_make_thumb($row['image']);

    $fields = ['catid', 'title', 'alias', 'source', 'source_id', 'source_url', 'filepath', 'ratio', 'duration', 'image', 'hometext', 'bodyhtml', 'keywords', 'allowed_comm', 'status', 'publtime', 'edit_time'];
    $row['edit_time'] = NV_CURRENTTIME;
    if (!$id) {
        array_push($fields, 'admin_id', 'add_time', 'notified');
        // Báo cho người đăng ký kênh khi video lên sóng
        $row['notified'] = 0;
        $row['admin_id'] = $admin_info['admin_id'];
        $row['add_time'] = NV_CURRENTTIME;
        $sql = 'INSERT INTO ' . $video_table . '_rows (' . implode(', ', $fields) . ') VALUES (:' . implode(', :', $fields) . ')';
    } else {
        $sql = 'UPDATE ' . $video_table . '_rows SET ' . implode(', ', array_map(fn ($f) => $f . ' = :' . $f, $fields)) . ' WHERE id = ' . $id;
    }

    try {
        $stmt = $db->prepare($sql);
        foreach ($fields as $field) {
            $stmt->bindValue(':' . $field, $row[$field], is_int($row[$field]) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmt->execute();
        $is_new = !$id;
        $is_new && $id = (int) $db->lastInsertId();

        $groups_new = array_intersect($nv_Request->get_typed_array('groups', 'post', 'int', []), array_keys($groups));
        foreach (array_diff($groups_old, $groups_new) as $bid) {
            $db->query('DELETE FROM ' . $video_table . '_block WHERE bid = ' . (int) $bid . ' AND id = ' . $id);
            nv_video_fix_block((int) $bid);
        }
        foreach (array_diff($groups_new, $groups_old) as $bid) {
            nv_video_add_block((int) $bid, [$id]);
        }
    } catch (Throwable $e) {
        trigger_error($e);
        nv_video_error($nv_Lang->getModule('error_save'));
    }

    nv_insert_logs(NV_LANG_DATA, $module_name, $is_new ? 'video_add' : 'video_edit', 'ID: ' . $id . ' ' . $row['title'], $admin_info['userid']);
    $nv_Cache->delMod($module_name);
    nv_jsonOutput([
        'status' => 'success',
        'mess' => $nv_Lang->getGlobal('save_success') . $warning,
        'warning' => $warning !== '',
        'timeout' => $warning !== '' ? 4000 : 1200,
        'redirect' => $video_admin_url
    ]);
}

if (defined('NV_EDITOR')) {
    require_once NV_ROOTDIR . '/' . NV_EDITORSDIR . '/' . NV_EDITOR . '/nv.php';
}
$upload_base = NV_BASE_SITEURL . NV_UPLOADS_DIR . '/' . $module_upload . '/';
$row['hometext'] = nv_htmlspecialchars(nv_br2nl((string) $row['hometext']));
$row['bodyhtml'] = htmlspecialchars(nv_editor_br2nl((string) $row['bodyhtml']));
if (defined('NV_EDITOR') and nv_function_exists('nv_aleditor')) {
    $row['bodyhtml'] = nv_aleditor('bodyhtml', '100%', '300px', $row['bodyhtml'], '', NV_UPLOADS_DIR . '/' . $module_upload, NV_UPLOADS_DIR . '/' . $module_upload);
} else {
    $row['bodyhtml'] = '<textarea class="form-control" name="bodyhtml" id="bodyhtml" rows="10">' . $row['bodyhtml'] . '</textarea>';
}
$row['image'] !== '' && $row['image'] = $upload_base . $row['image'];
$row['filepath'] !== '' && $row['filepath'] = $upload_base . $row['filepath'];
$row['source_url'] = nv_htmlspecialchars((string) $row['source_url']);
$row['publtime'] = nv_u2d_post((int) $row['publtime']) . ' ' . nv_date('H:i', (int) $row['publtime']);
$row['allowed_comm'] = array_map('intval', explode(',', (string) $row['allowed_comm']));

$tpl = new \NukeViet\Template\NVSmarty();
$tpl->setTemplateDir(get_module_tpl_dir('content.tpl'));
$tpl->assign('LANG', $nv_Lang);
$tpl->assign('MODULE_NAME', $module_name);
$tpl->assign('FORM_ACTION', str_replace('&', '&amp;', $video_admin_url) . '&amp;' . NV_OP_VARIABLE . '=content' . ($id ? '&amp;id=' . $id : ''));
$tpl->assign('CHECKSS', csrf_create($video_csrf));
$tpl->assign('DATA', $row);
$tpl->assign('CATS', $global_array_cat);
$tpl->assign('GROUPS', $groups);
$tpl->assign('GROUPS_CHECKED', $id ? $groups_old : array_keys(array_filter($groups, fn ($g) => !empty($g['adddefault']))));
$tpl->assign('RATIOS', array_keys(Videos::RATIOS));
$tpl->assign('GROUPS_LIST', $groups_list);
$tpl->assign('UPLOAD_DIR', NV_UPLOADS_DIR . '/' . $module_upload);
$tpl->assign('FILE_TYPES', implode(', ', array_keys(Videos::FILE_TYPES)));

$contents = $tpl->fetch('content.tpl');

include NV_ROOTDIR . '/includes/header.php';
echo nv_admin_theme($contents);
include NV_ROOTDIR . '/includes/footer.php';
