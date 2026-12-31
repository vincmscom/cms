<?php

/**
 * VinCMS - Module home (trang chủ)
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_ADMIN')) {
    exit('Stop!!!');
}

require_once NV_ROOTDIR . '/modules/' . $module_file . '/addons.functions.php';

$submenu['content'] = $nv_Lang->getModule('add_post');
$submenu['cat'] = $nv_Lang->getModule('categories');
$submenu['info'] = $nv_Lang->getModule('site_config');

// Addon đang bật hiện ngang hàng với các chức năng của module
foreach (nv_home_addons_active($module_name, $module_file) as $_addon) {
    if ($_addon['menu'] and nv_home_addon_allowed($_addon)) {
        $submenu[nv_home_addon_op($_addon['code'])] = nv_home_addon_text($_addon['menu']);
    }
}
unset($_addon);

defined('NV_IS_SPADMIN') && $submenu['addons'] = $nv_Lang->getModule('addons');
