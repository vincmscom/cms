<?php

/**
 * VinCMS - Module home (trang chủ)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

/*
 * Nạp boot.php của các addon đang bật. Addon bị xoá file hoặc bị lỗi thì bỏ qua, không làm hỏng site.
 */
nv_add_hook($module_name, 'sector2', $priority, function ($vars, $from_data, $receive_data) {
    global $module_config;

    if (empty($receive_data['module_name']) or empty($module_config[$receive_data['module_name']]['addons'])) {
        return null;
    }
    $name = $receive_data['module_name'];
    $info = $receive_data['module_info'];
    require_once NV_ROOTDIR . '/modules/' . $info['module_file'] . '/addons.functions.php';
    foreach (nv_home_addons_active($name, $info['module_file']) as $addon) {
        if (!is_file($addon['dir'] . '/boot.php')) {
            continue;
        }
        try {
            (static function (array $addon) {
                require $addon['dir'] . '/boot.php';
            })($addon + ['module_name' => $name, 'module_file' => $info['module_file'], 'module_data' => $info['module_data']]);
        } catch (Throwable $e) {
            error_log('home addon ' . $addon['code'] . ': ' . $e->getMessage());
        }
    }

    return null;
}, $hook_module, $pid);
