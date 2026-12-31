<?php

/**
 * VinCMS - Module home: mở trang quản trị của một addon đang bật
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_IS_FILE_ADMIN')) {
    exit('Stop!!!');
}

$addon = nv_home_addons_active($module_name, $module_file)[$nv_Request->get_title('name', 'get', '')] ?? [];
if (empty($addon) or !nv_home_addon_allowed($addon) or !is_file($addon['dir'] . '/admin.php')) {
    nv_redirect_location($home_admin_url);
}

$set_active_op = nv_home_addon_op($addon['code']);
$addon_url = $home_admin_url . '&' . NV_OP_VARIABLE . '=addon&name=' . $addon['code'];
$page_title = nv_home_addon_text($addon['menu'] ?: $addon['name']);
nv_home_addon_lang($addon);

require $addon['dir'] . '/admin.php';
