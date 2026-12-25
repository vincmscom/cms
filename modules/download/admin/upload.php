<?php

/**
 * VinCMS - Module download
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_FILE_ADMIN')) {
    exit('Stop!!!');
}

// Nhận file theo từng phần: mỗi yêu cầu một phần, phần cuối thì chuyển vào thư mục của module
if (!$nv_Request->isset_request('checkss', 'post')) {
    nv_redirect_location($dl_admin_url);
}
nv_download_check_post();

$upload_id = $nv_Request->get_title('upload_id', 'post', '');
$name = trim(nv_unhtmlspecialchars($nv_Request->get_title('name', 'post', '')));
$size = (float) $nv_Request->get_title('size', 'post', '0');
$offset = (float) $nv_Request->get_title('offset', 'post', '0');
$replace = $nv_Request->get_int('replace', 'post', 0);

$ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
$allowed = array_diff(array_filter(explode(',', $module_config[$module_name]['file_ext'] ?? '')), NV_DOWNLOAD_FORBID_EXT);
$max = max(1, (int) ($module_config[$module_name]['max_size'] ?? 512)) * 1048576;

if (!preg_match('/^[a-f0-9]{32}$/', $upload_id) or $name === '' or !in_array($ext, $allowed, true)) {
    nv_download_reply('error', $nv_Lang->getModule('error_ext'));
}
if ($size <= 0 or $size > $max) {
    nv_download_reply('error', $nv_Lang->getModule('error_size'));
}
if (!isset($_FILES['chunk']) or $_FILES['chunk']['error'] !== UPLOAD_ERR_OK or !is_uploaded_file($_FILES['chunk']['tmp_name'])) {
    nv_download_reply('error', $nv_Lang->getModule('error_upload'));
}

$tmp = NV_ROOTDIR . '/' . NV_TEMP_DIR . '/' . NV_TEMPNAM_PREFIX . 'dl_' . md5($global_config['sitekey'] . $admin_info['admin_id'] . $upload_id);
$offset == 0 and is_file($tmp) and @unlink($tmp);
clearstatcache();
$current = is_file($tmp) ? filesize($tmp) : 0;
if ($current != $offset or $current + $_FILES['chunk']['size'] > $size) {
    @unlink($tmp);
    nv_download_reply('error', $nv_Lang->getModule('error_upload'));
}

$in = fopen($_FILES['chunk']['tmp_name'], 'rb');
$out = fopen($tmp, 'ab');
if (!$in or !$out or stream_copy_to_stream($in, $out) === false) {
    nv_download_reply('error', $nv_Lang->getModule('error_write'));
}
fclose($in);
fclose($out);
clearstatcache();
if (filesize($tmp) < $size) {
    nv_download_reply('next', '', ['offset' => filesize($tmp)]);
}

$table = nv_download_table($module_data, 'files');
$dir = nv_download_file_dir($module_upload);
$filename = bin2hex(random_bytes(16)) . '.dat';
if (!@rename($tmp, $dir . '/' . $filename)) {
    @unlink($tmp);
    nv_download_reply('error', $nv_Lang->getModule('error_write'));
}
@chmod($dir . '/' . $filename, 0644);

// Dọn file tải lên quá 1 ngày mà không được lưu vào tài nguyên nào
nv_download_delete_files('id = 0 AND addtime < ' . (NV_CURRENTTIME - 86400));

$title = nv_substr(nv_htmlspecialchars($name), 0, 250);
$old = $replace ? $db->query('SELECT fid, path, is_link FROM ' . $table . ' WHERE fid = ' . $replace . ' AND id > 0')->fetch() : false;
if ($old) {
    // Thay file lỗi: giữ nguyên địa chỉ tải và số lượt tải, có hiệu lực ngay
    $sth = $db->prepare('UPDATE ' . $table . ' SET title = :title, path = :path, is_link = 0, size = :size, ext = :ext WHERE fid = ' . (int) $old['fid']);
    $sth->execute([':title' => $title, ':path' => $filename, ':size' => (int) $size, ':ext' => $ext]);
    if (!$old['is_link'] and ($path = nv_download_file_path($module_upload, $old['path'])) !== '') {
        @unlink($path);
    }
    $fid = (int) $old['fid'];
    nv_insert_logs(NV_LANG_DATA, $module_name, 'Replace file', 'FID: ' . $fid, $admin_info['userid']);
} else {
    $sth = $db->prepare('INSERT INTO ' . $table . ' (id, admin_id, title, path, size, ext, addtime) VALUES (0, ' . (int) $admin_info['admin_id'] . ', :title, :path, :size, :ext, ' . NV_CURRENTTIME . ')');
    $sth->execute([':title' => $title, ':path' => $filename, ':size' => (int) $size, ':ext' => $ext]);
    $fid = (int) $db->lastInsertId();
}

nv_download_reply('success', '', ['fid' => $fid, 'title' => nv_unhtmlspecialchars($title), 'size' => nv_download_size($size)]);
