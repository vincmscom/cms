<?php

/**
 * VinCMS - Module home (trang chủ)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

/*
 * Đưa thông tin công ty vào $GCONFIG để gọi trong các file layout của giao diện,
 * ví dụ {$GCONFIG.home_info.hotline}. Chỉ gồm các dòng đang bật.
 */
nv_add_hook($module_name, 'sector4', $priority, function ($vars, $from_data, $receive_data) {
    global $global_config, $sys_mods;

    if (empty($receive_data['module_name']) or !isset($sys_mods[$receive_data['module_name']])) {
        return null;
    }
    require_once NV_ROOTDIR . '/modules/' . $receive_data['module_info']['module_file'] . '/global.functions.php';
    $global_config['home_info'] ??= [];
    foreach (nv_home_info_rows($receive_data['module_info']['module_data'], $receive_data['module_name']) as $code => $row) {
        if ($row['status']) {
            $global_config['home_info'][$code] ??= $row['datatype'] == 'image' ? nv_home_image($row['content']) : $row['content'];
        }
    }

    return null;
}, $hook_module, $pid);
