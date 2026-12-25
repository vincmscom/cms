<?php

/**
 * VinCMS - Module home: đẩy thông báo quản trị qua Zalo Bot ngay khi phát sinh
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

nv_add_hook($module_name, 'check_server', $priority, function () {
}, $hook_module, $pid);

// $hook_module là tên module home đã đăng ký. Chạy sau khi trang đã xử lý xong yêu cầu
register_shutdown_function(static function () use ($hook_module) {
    global $db;

    if (empty($db) or !defined('NV_MODULES_TABLE')) {
        return;
    }
    try {
        // Giao dịch còn dang dở nghĩa là yêu cầu bị lỗi giữa chừng
        if ($db->inTransaction()) {
            return;
        }
        $mod = $db->query('SELECT module_file, module_data FROM ' . NV_MODULES_TABLE . ' WHERE act = 1 AND title = ' . $db->quote($hook_module))->fetch();
        if (empty($mod) or !is_file($file = NV_ROOTDIR . '/modules/' . $mod['module_file'] . '/Shared/ZaloNotice.php')) {
            return;
        }
        require_once $file;
        \NukeViet\Module\home\Shared\ZaloNotice::afterRequest(NV_PREFIXLANG . '_' . $mod['module_data']);
    } catch (Throwable $e) {
        error_log('zalo_push: ' . $e->getMessage());
    }
});
