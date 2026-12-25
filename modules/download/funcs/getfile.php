<?php

/**
 * VinCMS - Module download
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_MOD_DOWNLOAD')) {
    exit('Stop!!!');
}

// Địa chỉ dạng getfile/{fid}: kiểm tra quyền rồi mới gửi file
// getfile/{fid}/preview: xem thử PDF và ảnh, không tính lượt tải
$preview = (($array_op[2] ?? '') === 'preview');
(empty($array_op[1]) or isset($array_op[3]) or (isset($array_op[2]) and !$preview) or !preg_match('/^[0-9]{1,10}$/', $array_op[1])) and nv_error404();
$fid = (int) $array_op[1];
$nv_BotManager->setPrivate();
header('X-Robots-Tag: noindex, nofollow');

$file = $db->query('SELECT f.*, r.status, r.catid, r.alias, r.groups_download FROM ' . nv_download_table($module_data, 'files') . ' f INNER JOIN ' . nv_download_table($module_data, 'rows') . ' r ON r.id = f.id WHERE f.fid = ' . $fid)->fetch();
if (empty($file) or !isset($dl_cats[$file['catid']]) or ($file['status'] != 1 and !defined('NV_IS_MODADMIN'))) {
    nv_error404();
}
// Không đủ quyền thì đưa về trang chi tiết, ở đó có lời nhắc đăng nhập
if (!nv_user_in_groups($file['groups_download'])) {
    nv_redirect_location(nv_url_rewrite($dl_cats[$file['catid']]['link'] . '/' . $file['alias'] . '-' . $file['id'] . $global_config['rewrite_exturl'], true));
}

$path = '';
if (!$file['is_link']) {
    $path = nv_download_file_path($module_upload, $file['path']);
    $path === '' and nv_error404();
}

if ($preview) {
    ($file['is_link'] or !isset(NV_DOWNLOAD_PREVIEW[$file['ext']])) and nv_error404();
    session_write_close();
    while (ob_get_level()) {
        ob_end_clean();
    }
    header('Content-Type: ' . NV_DOWNLOAD_PREVIEW[$file['ext']]);
    header('Content-Disposition: inline; filename="preview.' . $file['ext'] . '"');
    header('Content-Length: ' . filesize($path));
    header('X-Content-Type-Options: nosniff');
    readfile($path);
    exit();
}

// Mỗi phiên chỉ tính một lượt cho một file
if (empty($nv_Request->get_int($module_data . '_get_' . $fid, 'session'))) {
    $nv_Request->set_Session($module_data . '_get_' . $fid, NV_CURRENTTIME);
    $db->query('UPDATE ' . nv_download_table($module_data, 'files') . ' SET hits = hits + 1 WHERE fid = ' . $fid);
    $db->query('UPDATE ' . nv_download_table($module_data, 'rows') . ' SET hitsdown = hitsdown + 1 WHERE id = ' . (int) $file['id']);
    $nv_Cache->delMod($module_name);
}

if ($file['is_link']) {
    header('Location: ' . str_replace(["\r", "\n"], '', $file['path']), true, 302);
    exit();
}

// Nhả khoá phiên để người dùng vẫn lướt web được trong lúc tải file lớn
session_write_close();
$download = new \NukeViet\Files\Download($path, NV_UPLOADS_REAL_DIR . '/' . $module_upload . '/files', nv_unhtmlspecialchars($file['title']), true);
$download->download_file();
exit();
