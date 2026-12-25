<?php

/**
 * VinCMS - Module download
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_ADMIN') or !defined('NV_MAINFILE') or !defined('NV_IS_MODADMIN')) {
    exit('Stop!!!');
}

define('NV_IS_FILE_ADMIN', true);

$allow_func = ['main', 'content', 'upload', 'cat', 'groups', 'report'];
if (defined('NV_IS_SPADMIN')) {
    $allow_func[] = 'config';
}

require_once NV_ROOTDIR . '/modules/' . $module_file . '/global.functions.php';

nv_download_upgrade($module_data, $module_name);

$dl_admin_url = NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=' . $module_name;

/**
 * Trả kết quả cho yêu cầu AJAX
 */
function nv_download_reply($status, $mess = '', array $extra = [])
{
    nv_jsonOutput(['status' => $status, 'mess' => $mess] + $extra);
}

/**
 * Chặn yêu cầu POST không đúng phiên. Form tải file lớn có thể mở lâu nên cho phép 12 giờ
 */
function nv_download_check_post()
{
    global $nv_Request, $nv_Lang, $csrf_key;

    if (!csrf_check($nv_Request->get_string('checkss', 'post'), $csrf_key, NV_CHECK_SESSION, 43200)) {
        nv_download_reply('error', $nv_Lang->getGlobal('error_checkss'));
    }
}

/**
 * Tạo địa chỉ không trùng trong một bảng
 */
function nv_download_unique_alias($table, $key, $alias, $id)
{
    global $db;

    $alias = nv_substr($alias, 0, 240);
    if ($alias === '' or preg_match('/^page\-[0-9]+$/i', $alias) or in_array(strtolower($alias), NV_DOWNLOAD_RESERVED, true)) {
        $alias = trim($alias . '-' . NV_CURRENTTIME, '-');
    }
    $sth = $db->prepare('SELECT COUNT(*) FROM ' . $table . ' WHERE alias = :alias AND ' . $key . ' != :id');
    $try = $alias;
    for ($i = 2; ; ++$i) {
        $sth->execute([':alias' => $try, ':id' => (int) $id]);
        if (!$sth->fetchColumn()) {
            return $try;
        }
        $try = $alias . '-' . $i;
    }
}

/**
 * Lấy ảnh đã chọn trong thư mục của module, trả về đường dẫn tương đối
 */
function nv_download_post_image($name)
{
    global $nv_Request, $module_upload;

    $image = $nv_Request->get_string($name, 'post', '');
    if (!nv_is_file($image, NV_UPLOADS_DIR . '/' . $module_upload)) {
        return '';
    }

    return substr($image, strlen(NV_BASE_SITEURL . NV_UPLOADS_DIR . '/' . $module_upload . '/'));
}

/**
 * Xoá file theo điều kiện, gồm cả file trên ổ đĩa và báo lỗi liên quan
 */
function nv_download_delete_files($where)
{
    global $db, $module_data, $module_upload, $module_name;

    $table = nv_download_table($module_data, 'files');
    foreach ($db->query('SELECT fid, path, is_link FROM ' . $table . ' WHERE ' . $where)->fetchAll() as $file) {
        if (!$file['is_link'] and ($path = nv_download_file_path($module_upload, $file['path'])) !== '') {
            @unlink($path);
        }
        foreach ($db->query('SELECT rid FROM ' . nv_download_table($module_data, 'report') . ' WHERE fid = ' . (int) $file['fid'])->fetchAll(PDO::FETCH_COLUMN) as $rid) {
            nv_delete_notification(NV_LANG_DATA, $module_name, 'report_new', (int) $rid);
        }
        $db->query('DELETE FROM ' . nv_download_table($module_data, 'report') . ' WHERE fid = ' . (int) $file['fid']);
        $db->query('DELETE FROM ' . $table . ' WHERE fid = ' . (int) $file['fid']);
    }
}

/**
 * Kích thước mỗi phần khi tải lên, nằm trong giới hạn của PHP trên máy chủ
 */
function nv_download_chunk_size()
{
    $size = 2 * 1048576;
    foreach (['upload_max_filesize' => 0, 'post_max_size' => 65536] as $key => $reserve) {
        $limit = (int) nv_converttoBytes(ini_get($key));
        $limit > 0 and $size = min($size, $limit - $reserve);
    }

    return max(65536, (int) $size);
}

/**
 * Dựng trang quản trị từ file mẫu
 */
function nv_download_admin_page($file, array $data)
{
    global $nv_Lang, $module_name, $op, $csrf_key, $dl_admin_url;

    $tpl = new \NukeViet\Template\NVSmarty();
    $tpl->setTemplateDir(get_module_tpl_dir($file));
    $tpl->assign('LANG', $nv_Lang);
    $tpl->assign('MODULE_NAME', $module_name);
    $tpl->assign('OP', $op);
    $tpl->assign('URL', str_replace('&', '&amp;', $dl_admin_url));
    $tpl->assign('CHECKSS', csrf_create($csrf_key));
    foreach ($data as $key => $value) {
        $tpl->assign($key, $value);
    }
    $contents = $tpl->fetch($file);

    include NV_ROOTDIR . '/includes/header.php';
    echo nv_admin_theme($contents);
    include NV_ROOTDIR . '/includes/footer.php';
}
