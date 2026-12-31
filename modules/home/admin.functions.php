<?php

/**
 * VinCMS - Module home (trang chủ)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_ADMIN') or !defined('NV_MAINFILE') or !defined('NV_IS_MODADMIN')) {
    exit('Stop!!!');
}

define('NV_IS_FILE_ADMIN', true);

// addon tự kiểm tra quyền theo khai báo của từng addon
$allow_func = ['main', 'content', 'cat', 'info', 'addon'];
// Bật, tắt addon chỉ dành cho điều hành chung trở lên
defined('NV_IS_SPADMIN') && $allow_func[] = 'addons';

require_once NV_ROOTDIR . '/modules/' . $module_file . '/global.functions.php';
require_once NV_ROOTDIR . '/modules/' . $module_file . '/addons.functions.php';

$home_admin_url = NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=' . $module_name;

/**
 * Bổ sung các cột mới cho bảng tạo từ bản 1.0.00
 */
function nv_home_upgrade()
{
    global $db, $nv_Cache, $module_name, $module_data;

    $columns = [
        'title4' => "varchar(1500) NOT NULL DEFAULT '' AFTER title3",
        'link' => "varchar(1500) NOT NULL DEFAULT '' AFTER bodyhtml",
        'newtab' => "tinyint unsigned NOT NULL DEFAULT '0' AFTER link",
        'link_text' => "varchar(1500) NOT NULL DEFAULT '' AFTER link"
    ];
    foreach (['cat', 'rows'] as $suffix) {
        $table = nv_home_table($module_data, $suffix);
        $exists = $db->query('SHOW COLUMNS FROM ' . $table)->fetchAll(PDO::FETCH_COLUMN);
        $missing = array_diff_key($columns, array_flip($exists));
        if (empty($missing)) {
            continue;
        }
        $db->query('ALTER TABLE ' . $table . ' ' . implode(', ', array_map(fn($k) => 'ADD ' . $k . ' ' . $missing[$k], array_keys($missing))));
        // Bản cũ dùng tiêu đề 3 làm chữ trên nút khi bài viết có link
        if ($suffix == 'rows' and isset($missing['link_text'])) {
            $db->query('UPDATE ' . $table . " SET link_text = title3, title3 = '' WHERE link != '' AND title3 != ''");
        }
        $nv_Cache->delMod($module_name);
    }
}
nv_home_upgrade();

/**
 * Gỡ phần đẩy thông báo Zalo có sẵn trong module từ bản 1.2.00 trở về trước, nay là addon.
 * Giữ lại bảng cấu hình để addon dùng tiếp.
 */
function nv_home_remove_old_zalo()
{
    global $db, $db_config, $module_file;

    $where = " WHERE plugin_file = 'zalo_push.php' AND plugin_module_file = " . $db->quote($module_file);
    if ($db->query('SELECT COUNT(*) FROM ' . $db_config['prefix'] . '_plugins' . $where)->fetchColumn()) {
        $db->query('DELETE FROM ' . $db_config['prefix'] . '_plugins' . $where);
        nv_save_file_config_global();
    }
    foreach (['admin/notify.php', 'Shared/ZaloNotice.php'] as $file) {
        $file = NV_ROOTDIR . '/modules/' . $module_file . '/' . $file;
        is_file($file) and @unlink($file);
    }
}
nv_home_remove_old_zalo();

/**
 * Đăng ký hook nạp addon (hooks/addons.php) nếu chưa có
 */
function nv_home_addon_loader()
{
    global $db, $db_config, $module_name, $module_file;

    $table = $db_config['prefix'] . '_plugins';
    $where = " plugin_file = 'addons.php' AND plugin_module_name = " . $db->quote($module_name) . ' AND plugin_lang = ' . $db->quote(NV_LANG_DATA);
    if ($db->query('SELECT COUNT(*) FROM ' . $table . ' WHERE' . $where)->fetchColumn()) {
        return true;
    }
    $weight = 1 + (int) $db->query('SELECT MAX(weight) FROM ' . $table . " WHERE plugin_area = 'sector2' AND hook_module = ''")->fetchColumn();
    $db->query('INSERT INTO ' . $table . ' (plugin_lang, plugin_file, plugin_area, plugin_module_name, plugin_module_file, hook_module, weight)
        VALUES (' . $db->quote(NV_LANG_DATA) . ", 'addons.php', 'sector2', " . $db->quote($module_name) . ', ' . $db->quote($module_file) . ", '', " . $weight . ')');
    if (nv_save_file_config_global() === false) {
        $db->query('DELETE FROM ' . $table . ' WHERE' . $where);

        return false;
    }

    return true;
}

/**
 * Nạp ngôn ngữ của addon, thiếu ngôn ngữ đang dùng thì lấy tiếng Anh
 */
function nv_home_addon_lang(array $addon)
{
    global $nv_Lang;

    $file = $addon['dir'] . '/language/' . NV_LANG_INTERFACE . '.php';
    $nv_Lang->loadFile(is_file($file) ? $file : $addon['dir'] . '/language/en.php');
}

/**
 * Trả kết quả cho form AJAX
 */
function nv_home_reply($status, $mess = '', array $extra = [])
{
    nv_jsonOutput(['status' => $status, 'mess' => $mess] + $extra);
}

/**
 * Chặn yêu cầu POST không đúng phiên
 */
function nv_home_check_post()
{
    global $nv_Request, $nv_Lang, $csrf_key;

    if (!csrf_check($nv_Request->get_string('checkss', 'post'), $csrf_key)) {
        nv_home_reply('error', $nv_Lang->getGlobal('error_checkss'));
    }
}

/**
 * Đọc một ô chữ và mã hoá ký tự HTML trước khi lưu
 */
function nv_home_text($name, $maxlength = 250)
{
    global $nv_Request;

    return (string) nv_htmlspecialchars($nv_Request->get_title($name, 'post', '', $maxlength));
}

/**
 * Kiểm tra ảnh đã chọn, trả về đường dẫn tính từ thư mục gốc, sai thì trả về false
 */
function nv_home_check_image($image)
{
    $image = trim((string) $image);
    if ($image === '') {
        return '';
    }
    if (!preg_match('/\.(jpe?g|png|gif|webp|svg|bmp)$/i', $image) or preg_match('/["\'<>]/', $image) or !nv_is_file($image, NV_UPLOADS_DIR)) {
        return false;
    }
    $image = substr($image, strlen(NV_BASE_SITEURL));

    return strlen($image) > 250 ? false : $image;
}

/**
 * Kiểm tra đường dẫn: địa chỉ http(s), địa chỉ trong site, #neo, tel:, mailto:. Sai thì trả về false
 */
function nv_home_check_link($link)
{
    $link = trim((string) $link);
    if ($link === '') {
        return '';
    }
    if (nv_strlen($link) > 500 or preg_match('/[\s"\'<>\\\\]/', $link) or !preg_match('/^(https?:\/\/[^\/]|\/(?!\/)|#|tel:|mailto:)/i', $link)) {
        return false;
    }

    return (string) nv_htmlspecialchars($link);
}

/**
 * Thêm hoặc cập nhật một dòng, trả về ID
 */
function nv_home_save($table, $id, array $data)
{
    global $db;

    if ($id) {
        $sth = $db->prepare('UPDATE ' . $table . ' SET ' . implode(', ', array_map(fn($k) => $k . ' = :' . $k, array_keys($data))) . ' WHERE id = ' . (int) $id);
    } else {
        $sth = $db->prepare('INSERT INTO ' . $table . ' (' . implode(', ', array_keys($data)) . ') VALUES (:' . implode(', :', array_keys($data)) . ')');
    }
    $sth->execute($data);

    return $id ?: (int) $db->lastInsertId();
}

/**
 * Đánh lại thứ tự 1, 2, 3... và đưa một dòng tới vị trí mới nếu có
 */
function nv_home_sort($table, $where = '', $id = 0, $position = 0)
{
    global $db;

    $ids = $db->query('SELECT id FROM ' . $table . ($where ? ' WHERE ' . $where : '') . ' ORDER BY weight ASC, id ASC')->fetchAll(PDO::FETCH_COLUMN);
    if ($id) {
        $ids = array_values(array_diff($ids, [$id]));
        array_splice($ids, max(0, $position - 1), 0, [$id]);
    }
    $sth = $db->prepare('UPDATE ' . $table . ' SET weight = :weight WHERE id = :id');
    foreach ($ids as $i => $_id) {
        $sth->execute([':weight' => $i + 1, ':id' => $_id]);
    }
}

/**
 * Dựng trang quản trị từ file mẫu, có $addon thì lấy file mẫu trong thư mục của addon
 */
function nv_home_admin_page($file, array $data, array $addon = [])
{
    global $nv_Lang, $csrf_key, $home_admin_url;

    $tpl = new \NukeViet\Template\NVSmarty();
    if ($addon) {
        // Theo thời gian sửa file để bản mới tải lên có hiệu lực ngay
        $tpl->setCompileId('home_' . $addon['code'] . '_' . filemtime($addon['dir'] . '/' . $file));
        $tpl->setTemplateDir($addon['dir']);
    } else {
        $tpl->setCompileId(NV_HOME_TPL_VERSION);
        $tpl->setTemplateDir(get_module_tpl_dir($file));
    }
    $tpl->assign('LANG', $nv_Lang);
    $tpl->assign('URL', str_replace('&', '&amp;', $home_admin_url));
    $tpl->assign('CHECKSS', csrf_create($csrf_key));
    foreach ($data as $key => $value) {
        $tpl->assign($key, $value);
    }
    $contents = $tpl->fetch($file);

    include NV_ROOTDIR . '/includes/header.php';
    echo nv_admin_theme($contents);
    include NV_ROOTDIR . '/includes/footer.php';
}

/**
 * Xử lý các nút trong bảng danh sách: đổi thứ tự, ẩn/hiện, xoá
 *
 * @param bool $is_cat true là bảng danh mục, false là bảng bài viết
 */
function nv_home_list_action($is_cat)
{
    global $db, $nv_Request, $nv_Lang, $nv_Cache, $module_name, $module_data, $admin_info;

    nv_home_check_post();
    $table = nv_home_table($module_data, $is_cat ? 'cat' : 'rows');
    $action = $nv_Request->get_title('action', 'post', '');
    $id = $nv_Request->get_int('id', 'post', 0);
    $row = $db->query('SELECT * FROM ' . $table . ' WHERE id = ' . $id)->fetch();
    if (empty($row)) {
        nv_home_reply('error', $nv_Lang->getModule('error_not_found'));
    }
    $where = $is_cat ? '' : 'catid = ' . (int) $row['catid'];
    if ($action == 'weight') {
        nv_home_sort($table, $where, $id, $nv_Request->get_int('weight', 'post', 1));
    } elseif ($action == 'toggle') {
        $db->query('UPDATE ' . $table . ' SET status = IF(status = 1, 0, 1), edittime = ' . NV_CURRENTTIME . ' WHERE id = ' . $id);
    } elseif ($action == 'delete') {
        if ($is_cat and $db->query('SELECT COUNT(*) FROM ' . nv_home_table($module_data, 'rows') . ' WHERE catid = ' . $id)->fetchColumn()) {
            nv_home_reply('error', $nv_Lang->getModule('error_cat_used'));
        }
        $db->query('DELETE FROM ' . $table . ' WHERE id = ' . $id);
        nv_home_sort($table, $where);
    } else {
        nv_home_reply('error', 'Invalid action');
    }
    nv_insert_logs(NV_LANG_DATA, $module_name, ucfirst($action) . ($is_cat ? ' category' : ' post'), 'ID: ' . $id, $admin_info['userid']);
    $nv_Cache->delMod($module_name);
    nv_home_reply('success');
}
