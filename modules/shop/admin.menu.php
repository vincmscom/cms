<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */


if (!defined('NV_ADMIN')) {
    exit('Stop!!!');
}

$submenu['report'] = $nv_Lang->getModule('report');
$submenu['products'] = $nv_Lang->getModule('products');
$submenu['cats'] = $nv_Lang->getModule('cats');
$submenu['brands'] = $nv_Lang->getModule('brands');
$submenu['groups'] = $nv_Lang->getModule('groups');
$submenu['coupons'] = $nv_Lang->getModule('coupons');
$submenu['shipping'] = $nv_Lang->getModule('shipping');
$submenu['reviews'] = $nv_Lang->getModule('reviews');
// Addon đang bật có trang quản trị: mỗi addon một mục ngang hàng, ngay trên Gói mở rộng. Tắt hoặc gỡ addon thì mục mất
try {
    foreach (\NukeViet\Module\shop\Shared\Addon::menu($module_name) as $_vs_addon) {
        $submenu[$_vs_addon['key']] = $_vs_addon['title'];
    }
} catch (\Throwable $_vs_e) {
    // Một addon lỗi không được làm hỏng menu quản trị của cả trang
    trigger_error('shop addon menu: ' . $_vs_e->getMessage(), E_USER_WARNING);
}
unset($_vs_addon, $_vs_e);
$submenu['addons'] = $nv_Lang->getModule('addons');
if (defined('NV_IS_SPADMIN')) {
    $submenu['setting'] = $nv_Lang->getModule('setting');
}
