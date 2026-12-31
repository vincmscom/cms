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

use NukeViet\Module\shop\Shared\Addon;
use NukeViet\Module\shop\Shared\License;
use NukeViet\Template\NVSmarty;

/*
 * Quản trị → Gói mở rộng: tải lên, bật, tắt, gỡ addon và mở trang cấu hình của từng addon.
 * Tải lên addon (mã PHP) chỉ dành cho quản trị tối cao; bật tắt cho điều hành chung; trang của addon theo khai báo admin_access.
 */
$page_title = $nv_Lang->getModule('addons');
$self = $vs_admin_url . '&' . NV_OP_VARIABLE . '=addons';
$can_manage = defined('NV_IS_SPADMIN');
$can_upload = defined('NV_IS_GODADMIN');
$can_manage && Addon::ensureTable($module_name);

// Trang riêng của một addon
$open = $nv_Request->get_title('a', 'get', '');
if ($open !== '') {
    $addon_info = Addon::all($module_name)[$open] ?? [];
    if (empty($addon_info) or empty($addon_info['admin']) or !is_file(Addon::dir($open) . '/admin.php')) {
        vs_admin_redirect($self, 'Addon chưa bật hoặc không có trang quản trị.', 'warning');
    }
    if (($addon_info['admin_access'] ?? 'spadmin') !== 'all' and !$can_manage) {
        vs_admin_redirect($vs_admin_url, $nv_Lang->getModule('no_permission'), 'danger');
    }
    $addon_name = $open;
    $addon_url = $self . '&a=' . $open;
    $addon_config = Addon::config($module_name, $open);
    $page_title = $addon_info['title'];
    // Tô sáng mục menu của addon (nếu addon có mục riêng) thay cho Gói mở rộng
    $set_active_op = in_array(Addon::menuKey($open), array_column(Addon::menu($module_name), 'key'), true) ? Addon::menuKey($open) : 'addons';
    // admin.php của addon trả về nội dung trang (HTML)
    $addon_html = (string) include Addon::dir($open) . '/admin.php';
    $tpl = vs_admin_tpl('addons.tpl');
    $tpl->assign('ADDON', $addon_info);
    $tpl->assign('ADDON_HTML', $addon_html);
    $tpl->assign('BACK', str_replace('&', '&amp;', $self));
    vs_admin_output($tpl->fetch('addons.tpl'));
}

$action = $nv_Request->get_title('action', 'post', '');
if ($action !== '') {
    vs_admin_check_csrf() || vs_admin_redirect($self, $nv_Lang->getGlobal('error_checkss'), 'danger');
    $name = $nv_Request->get_title('name', 'post', '');
    try {
        if ($action === 'upload') {
            $can_upload || throw new RuntimeException('Chỉ quản trị tối cao được tải addon lên.');
            $file = $_FILES['addon_zip'] ?? [];
            if (empty($file['tmp_name']) or !is_uploaded_file($file['tmp_name']) or ($file['error'] ?? 1) !== UPLOAD_ERR_OK) {
                throw new RuntimeException('Chưa chọn tệp zip hoặc tải lên bị lỗi.');
            }
            ($file['size'] > 20 * 1048576) && throw new RuntimeException('Tệp lớn quá 20 MB.');
            strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION)) === 'zip' || throw new RuntimeException('Chỉ nhận tệp .zip.');
            $installed = Addon::installZip($module_name, $file['tmp_name']);
            nv_insert_logs(NV_LANG_DATA, $module_name, 'addon_upload', $installed, $admin_info['userid']);
            vs_admin_redirect($self, Addon::enabled($module_name, $installed) ? 'Đã cập nhật addon "' . $installed . '".' : 'Đã tải lên addon "' . $installed . '". Bấm Bật để dùng.');
        }
        $can_manage || throw new RuntimeException($nv_Lang->getModule('no_permission'));
        isset(Addon::found()[$name]) || throw new RuntimeException('Không tìm thấy addon.');
        switch ($action) {
            case 'enable':
                Addon::enable($module_name, $name, nv_substr($nv_Request->get_title('license', 'post', ''), 0, 100));
                $mess = 'Đã bật addon.';
                break;
            case 'disable':
                Addon::disable($module_name, $name);
                $mess = 'Đã tắt addon. Dữ liệu vẫn giữ.';
                break;
            case 'uninstall':
                Addon::uninstall($module_name, $name, $can_upload and $nv_Request->get_int('delete_files', 'post', 0) === 1);
                $mess = 'Đã gỡ addon và xóa dữ liệu của addon.';
                break;
            default:
                throw new RuntimeException('Thao tác không hợp lệ.');
        }
        nv_insert_logs(NV_LANG_DATA, $module_name, 'addon_' . $action, $name, $admin_info['userid']);
        vs_admin_redirect($self, $mess);
    } catch (RuntimeException $e) {
        vs_admin_redirect($self, $e->getMessage(), 'danger');
    }
}

$state = Addon::state($module_name);
$enabled = Addon::all($module_name);
$list = [];
foreach (Addon::found() as $name => $info) {
    $st = $state[$name] ?? [];
    $list[] = [
        'name' => $name, 'title' => $info['title'], 'version' => $info['version'], 'description' => (string) ($info['description'] ?? ''),
        'type_text' => Addon::TYPES[$info['type']], 'paid' => !empty($info['paid']), 'enabled' => isset($enabled[$name]),
        'installed' => !empty($st), 'license' => (string) ($st['license'] ?? ''), 'missing' => implode(', ', Addon::missing($module_name, $info)),
        'update' => !empty($st) && $st['version'] !== '' && $st['version'] !== $info['version'],
        'link' => (isset($enabled[$name]) and !empty($info['admin']) and (($info['admin_access'] ?? 'spadmin') === 'all' or $can_manage)) ? str_replace('&', '&amp;', $self) . '&amp;a=' . $name : ''
    ];
}

$tpl = vs_admin_tpl('addons.tpl');
$tpl->assign('LIST', $list);
$tpl->assign('CAN_MANAGE', $can_manage);
$tpl->assign('CAN_UPLOAD', $can_upload);
$tpl->assign('DOMAIN', License::domain());
$tpl->assign('ACTION', str_replace('&', '&amp;', $self));
vs_admin_output($tpl->fetch('addons.tpl'));
