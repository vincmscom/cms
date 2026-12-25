<?php

/**
 * VinCMS - Module tin tức
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_ADMIN') or !defined('NV_MAINFILE') or !defined('NV_IS_MODADMIN')) {
    exit('Stop!!!');
}

define('NV_IS_FILE_ADMIN', true);

$allow_func = ['main', 'content', 'cat', 'groups'];
// Cấu hình và AI (tốn phí theo khoá API) chỉ dành cho quản trị tối cao, điều hành chung
if (defined('NV_IS_SPADMIN')) {
    $allow_func[] = 'config';
    $allow_func[] = 'ai';
}

require_once NV_ROOTDIR . '/modules/' . $module_file . '/global.functions.php';

// Bản cũ hơn thì tự nâng cấp ở lần vào quản trị đầu tiên
$_schema = (int) ($module_config[$module_name]['schema'] ?? 1);
if ($_schema < 5) {
    require_once NV_ROOTDIR . '/modules/' . $module_file . '/upgrade.php';
    nv_news_upgrade($module_name, $module_data, $_schema);
}
unset($_schema);

$news_admin_url = NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=' . $module_name;

/**
 * Trả kết quả cho form AJAX
 */
function nv_news_reply($status, $mess = '', array $extra = [])
{
    nv_jsonOutput(['status' => $status, 'mess' => $mess] + $extra);
}

/**
 * Chặn yêu cầu POST không đúng phiên
 */
function nv_news_check_post()
{
    global $nv_Request, $nv_Lang, $csrf_key;

    if (!csrf_check($nv_Request->get_string('checkss', 'post'), $csrf_key)) {
        nv_news_reply('error', $nv_Lang->getGlobal('error_checkss'));
    }
}

/**
 * Tạo địa chỉ không trùng trong một bảng
 */
function nv_news_unique_alias($table, $key, $alias, $id)
{
    global $db;

    $alias = nv_substr($alias, 0, 240);
    if ($alias === '' or preg_match('/^page\-[0-9]+$/i', $alias) or in_array(strtolower($alias), NV_NEWS_RESERVED, true)) {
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
 * Dựng trang quản trị từ file mẫu
 */
function nv_news_admin_page($file, array $data)
{
    global $nv_Lang, $module_name, $op, $csrf_key, $news_admin_url;

    $tpl = new \NukeViet\Template\NVSmarty();
    $tpl->setTemplateDir(get_module_tpl_dir($file));
    $tpl->assign('LANG', $nv_Lang);
    $tpl->assign('MODULE_NAME', $module_name);
    $tpl->assign('OP', $op);
    $tpl->assign('URL', str_replace('&', '&amp;', $news_admin_url));
    $tpl->assign('CHECKSS', csrf_create($csrf_key));
    foreach ($data as $key => $value) {
        $tpl->assign($key, $value);
    }
    $contents = $tpl->fetch($file);

    include NV_ROOTDIR . '/includes/header.php';
    echo nv_admin_theme($contents);
    include NV_ROOTDIR . '/includes/footer.php';
}
