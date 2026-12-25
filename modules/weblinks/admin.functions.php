<?php

/**
 * VinCMS - Module liên kết website (weblinks)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_ADMIN') or !defined('NV_MAINFILE') or !defined('NV_IS_MODADMIN')) {
    exit('Stop!!!');
}

define('NV_IS_FILE_ADMIN', true);

$allow_func = ['main', 'content', 'cat', 'reports'];
if (defined('NV_IS_SPADMIN')) {
    $allow_func[] = 'config';
}

require_once NV_ROOTDIR . '/modules/' . $module_file . '/global.functions.php';

nv_weblinks_upgrade($module_data, $module_name);

$wl_admin_url = NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=' . $module_name;

/**
 * Trả kết quả cho AJAX
 */
function nv_weblinks_reply($status, $mess = '', array $extra = [])
{
    nv_jsonOutput(['status' => $status, 'mess' => $mess] + $extra);
}

/**
 * Chặn yêu cầu POST không đúng phiên
 */
function nv_weblinks_check_post()
{
    global $nv_Request, $nv_Lang, $csrf_key;

    if (!csrf_check($nv_Request->get_string('checkss', 'post'), $csrf_key)) {
        nv_weblinks_reply('error', $nv_Lang->getGlobal('error_checkss'));
    }
}

/**
 * Tạo alias không trùng trong một bảng
 */
function nv_weblinks_unique_alias($table, $key, $alias, $id)
{
    global $db;

    $alias = nv_substr($alias, 0, 180);
    if ($alias === '' or preg_match('/^page\-[0-9]+$/i', $alias) or in_array(strtolower($alias), NV_WEBLINKS_RESERVED, true)) {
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
 * Thêm hoặc cập nhật một dòng
 */
function nv_weblinks_save($table, array $data, $key = '', $id = 0)
{
    global $db;

    if ($id) {
        $sql = 'UPDATE ' . $table . ' SET ' . implode(', ', array_map(fn($k) => $k . ' = :' . $k, array_keys($data))) . ' WHERE ' . $key . ' = ' . (int) $id;
    } else {
        $sql = 'INSERT INTO ' . $table . ' (' . implode(', ', array_keys($data)) . ') VALUES (:' . implode(', :', array_keys($data)) . ')';
    }
    $sth = $db->prepare($sql);
    foreach ($data as $k => $v) {
        $sth->bindValue(':' . $k, $v, is_int($v) ? PDO::PARAM_INT : PDO::PARAM_STR);
    }
    $sth->execute();

    return $id ?: (int) $db->lastInsertId();
}

/**
 * Ảnh chọn từ trình quản lý file
 */
function nv_weblinks_post_image($module_upload)
{
    global $nv_Request;

    $image = $nv_Request->get_string('image', 'post', '');

    return nv_is_file($image, NV_UPLOADS_DIR . '/' . $module_upload) ? substr($image, strlen(NV_BASE_SITEURL . NV_UPLOADS_DIR . '/' . $module_upload . '/')) : '';
}

/**
 * Dựng trang quản trị từ file mẫu
 */
function nv_weblinks_admin_page($file, array $data)
{
    global $nv_Lang, $module_name, $op, $csrf_key, $wl_admin_url;

    $tpl = new \NukeViet\Template\NVSmarty();
    $tpl->setTemplateDir(get_module_tpl_dir($file));
    $tpl->assign('LANG', $nv_Lang);
    $tpl->assign('MODULE_NAME', $module_name);
    $tpl->assign('OP', $op);
    $tpl->assign('URL', str_replace('&', '&amp;', $wl_admin_url));
    $tpl->assign('CHECKSS', csrf_create($csrf_key));
    foreach ($data as $key => $value) {
        $tpl->assign($key, $value);
    }
    $contents = $tpl->fetch($file);

    include NV_ROOTDIR . '/includes/header.php';
    echo nv_admin_theme($contents);
    include NV_ROOTDIR . '/includes/footer.php';
}
