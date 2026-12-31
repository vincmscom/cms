<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */


if (!defined('NV_ADMIN') or !defined('NV_MAINFILE') or !defined('NV_IS_MODADMIN')) {
    exit('Stop!!!');
}

use NukeViet\Module\shop\Shared\Shop;

// Module viết riêng cho VinCMS
if (!defined('VINCMS_VERSION')) {
    nv_info_die('VinCMS', 'VinCMS', 'Module này chỉ chạy trên VinCMS (https://vincms.com).', 400);
}

define('NV_IS_FILE_ADMIN', true);

// Tệp giao diện của module chép lên sau khi VinCMS đã lưu đệm danh sách tệp: xóa bộ đệm để nạp được shop.js, shop.css
if (!theme_file_exists('admin_default/js/shop.js') and is_file(NV_ROOTDIR . '/themes/admin_default/js/shop.js')) {
    $nv_Cache->delItem('sys', 'themefiles_' . NV_CACHE_PREFIX . '.cache');
    $themefilelist = [];
}

$allow_func = ['main', 'order', 'export', 'report', 'products', 'cats', 'brands', 'groups', 'coupons', 'shipping', 'reviews', 'addons'];
if (defined('NV_IS_SPADMIN')) {
    $allow_func[] = 'setting';
}

$vs_config = Shop::config($module_name);
$vs_table = Shop::table($module_name);
$vs_csrf = $admin_info['admin_id'] . '_' . $module_name . '_shop_admin';
$vs_admin_url = NV_BASE_ADMINURL . 'index.php?' . NV_LANG_VARIABLE . '=' . NV_LANG_DATA . '&' . NV_NAME_VARIABLE . '=' . $module_name;
$vs_upload = NV_UPLOADS_DIR . '/' . $module_upload;
Shop::maintain($module_name);
// Cập nhật trạng thái vận đơn của các hãng có API
\NukeViet\Module\shop\Shared\Shipment::syncActive($module_name);

function vs_admin_check_csrf(): bool
{
    global $nv_Request, $vs_csrf;

    return csrf_check($nv_Request->get_title('checkss', 'post,get', ''), $vs_csrf);
}

/**
 * Chuyển trang kèm thông báo một lần
 */
function vs_admin_redirect(string $url, string $mess = '', string $type = 'success'): void
{
    global $nv_Request;

    $mess !== '' && $nv_Request->set_Session('shop_admin_flash', json_encode(['type' => $type, 'mess' => $mess], JSON_UNESCAPED_UNICODE));
    nv_redirect_location($url);
}

function vs_admin_flash(): array
{
    global $nv_Request;

    $flash = $nv_Request->get_string('shop_admin_flash', 'session', '');
    $flash !== '' && $nv_Request->unset_request('shop_admin_flash', 'session');

    return $flash !== '' ? (array) json_decode($flash, true) : [];
}

/**
 * Đường dẫn ảnh chọn từ trình quản lý file, lưu tương đối so với thư mục uploads của module. Địa chỉ ngoài (https) giữ nguyên
 */
function vs_admin_upload_path(string $path): string
{
    global $module_upload;

    $path = trim($path);
    if ($path === '') {
        return '';
    }
    if (preg_match('#^https?://[^\s"\'<>]+$#i', $path)) {
        return nv_substr($path, 0, 255);
    }
    $prefix = NV_BASE_SITEURL . NV_UPLOADS_DIR . '/' . $module_upload . '/';
    if (str_starts_with($path, $prefix) and nv_is_file($path, NV_UPLOADS_DIR . '/' . $module_upload . '/')) {
        return substr($path, strlen($prefix));
    }
    // Đã là đường dẫn tương đối hợp lệ
    if (preg_match('#^[a-z0-9_\-/]+\.(jpe?g|png|gif|webp|svg)$#i', $path) and is_file(NV_UPLOADS_REAL_DIR . '/' . $module_upload . '/' . $path)) {
        return $path;
    }

    return '';
}

/**
 * Liên kết tĩnh không trùng trong một bảng
 */
function vs_admin_alias(string $table, string $title, int $id = 0, string $alias = ''): string
{
    global $db, $site_mods, $module_name;

    $alias = trim(nv_substr(strtolower(change_alias($alias !== '' ? $alias : $title)), 0, 230), '-');
    if ($alias === '') {
        $alias = 'item';
    }
    $reserved = array_merge(['main', 'detail', 'cart', 'checkout', 'order', 'myorders', 'invoice', 'search', 'sitemap', 'wishlist', 'p'], array_values($site_mods[$module_name]['alias'] ?? []));
    if (in_array($alias, array_map('strtolower', $reserved), true) or preg_match('/^page\-[0-9]+$/', $alias)) {
        $alias .= '-1';
    }
    $stmt = $db->prepare('SELECT COUNT(*) FROM ' . $table . ' WHERE alias = :alias AND id != :id');
    $base = $alias;
    $i = 1;
    do {
        $stmt->execute([':alias' => $alias, ':id' => $id]);
        $exists = (bool) $stmt->fetchColumn();
        $exists && $alias = $base . '-' . (++$i);
    } while ($exists);

    return $alias;
}

/**
 * Smarty cho tệp tpl quản trị
 */
function vs_admin_tpl(string $file): \NukeViet\Template\NVSmarty
{
    global $module_name, $vs_admin_url, $vs_csrf, $vs_config, $vs_upload;

    $tpl = Shop::tpl($module_name, $file, true);
    $tpl->assign('LINK', str_replace('&', '&amp;', $vs_admin_url) . '&amp;' . NV_OP_VARIABLE . '=');
    $tpl->assign('BASE', str_replace('&', '&amp;', $vs_admin_url));
    $tpl->assign('CHECKSS', csrf_create($vs_csrf));
    $tpl->assign('CONFIG', $vs_config);
    $tpl->assign('UPLOAD_DIR', $vs_upload . '/products');
    $tpl->assign('FLASH', vs_admin_flash());

    return $tpl;
}

function vs_admin_output(string $contents): void
{
    include NV_ROOTDIR . '/includes/header.php';
    echo nv_admin_theme($contents);
    include NV_ROOTDIR . '/includes/footer.php';
}

/**
 * Đánh lại thứ tự sau khi đổi vị trí
 */
function vs_admin_reorder(string $table, string $where, int $move = 0, int $newpos = 0): void
{
    global $db;

    $ids = array_map('intval', $db->query('SELECT id FROM ' . $table . ' WHERE ' . $where . ' ORDER BY weight ASC, id ASC')->fetchAll(PDO::FETCH_COLUMN));
    if ($move and $newpos > 0 and in_array($move, $ids, true)) {
        $ids = array_values(array_diff($ids, [$move]));
        array_splice($ids, $newpos - 1, 0, [$move]);
    }
    foreach ($ids as $i => $id) {
        $db->query('UPDATE ' . $table . ' SET weight = ' . ($i + 1) . ' WHERE id = ' . $id);
    }
}

/**
 * Bộ lọc danh sách đơn (trang Đơn hàng và Xuất Excel dùng chung). Trả về [bộ lọc, điều kiện SQL, tham số]
 */
function vs_admin_order_filter(): array
{
    global $nv_Request, $db;

    $filter = [
        'status' => $nv_Request->get_title('status', 'get', ''),
        'q' => nv_substr(trim($nv_Request->get_title('q', 'get', '')), 0, 100),
        'from' => $nv_Request->get_title('from', 'get', ''),
        'to' => $nv_Request->get_title('to', 'get', '')
    ];
    in_array($filter['status'], Shop::STATUSES, true) || $filter['status'] = '';
    // Ngày phải có thật (2026-13-45 qua được mẫu nhưng strtotime trả false làm câu SQL hỏng)
    $valid_day = fn (string $d) => preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $d, $m) and checkdate((int) $m[2], (int) $m[3], (int) $m[1]);
    $valid_day($filter['from']) || $filter['from'] = '';
    $valid_day($filter['to']) || $filter['to'] = '';

    $where = ['1'];
    $params = [];
    $filter['status'] !== '' && $where[] = 'status = ' . $db->quote($filter['status']);
    if ($filter['q'] !== '') {
        $where[] = '(code LIKE :q1 OR name LIKE :q2 OR phone LIKE :q3 OR email LIKE :q4 OR company_name LIKE :q5)';
        foreach ([':q1', ':q2', ':q3', ':q4', ':q5'] as $_k) {
            $params[$_k] = '%' . addcslashes($filter['q'], '%_\\') . '%';
        }
    }
    $filter['from'] !== '' && $where[] = 'add_time >= ' . (int) strtotime($filter['from'] . ' 00:00:00');
    $filter['to'] !== '' && $where[] = 'add_time <= ' . (int) strtotime($filter['to'] . ' 23:59:59');

    return [$filter, implode(' AND ', $where), $params];
}

/**
 * Đọc số tiền nhập có dấu chấm, phẩy
 */
function vs_admin_money(string $name, string $mode = 'post'): int
{
    global $nv_Request;

    return max(0, (int) preg_replace('/[^0-9]/', '', $nv_Request->get_title($name, $mode, '0')));
}
