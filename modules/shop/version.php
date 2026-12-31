<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */


if (!defined('NV_ADMIN') or !defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

// Module viết riêng cho VinCMS, không cài trên NukeViet gốc
if (!defined('VINCMS_VERSION')) {
    return;
}

$module_version = [
    'name' => 'Cửa hàng',
    'modfuncs' => 'main,detail,cart,checkout,order,myorders,invoice,search,sitemap,wishlist',
    'change_alias' => 'cart,checkout,order,myorders,invoice,wishlist',
    'submenu' => 'cart,myorders,wishlist',
    'is_sysmod' => 0,
    'virtual' => 1,
    'version' => '2.0.01',
    'date' => 'Thursday, December 31, 2026 08:00:00 PM GMT+07:00',
    'author' => 'TMS Holdings <contact@tms.vn>',
    'note' => 'Cửa hàng bán hàng: sản phẩm có phiên bản và màu, tồn kho, giỏ hàng, mã giảm giá, thanh toán khi nhận hàng hoặc chuyển khoản; thêm chức năng bằng gói mở rộng (addon)',
    'layoutdefault' => 'content:main,detail,cart,checkout,order,myorders,wishlist',
    'uploads_dir' => [
        $module_upload,
        $module_upload . '/products',
        $module_upload . '/cats'
    ],
    'files_dir' => [
        $module_upload . '/products',
        $module_upload . '/cats'
    ],
    'icon' => 'fa-solid fa-store'
];
