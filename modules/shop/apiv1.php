<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

use NukeViet\Module\shop\Shared\Addon;

/*
 * API v1 của VinCMS cho cửa hàng: /api/v1/{module}/{action}. Các đường API do addon "api" cung cấp,
 * chỉ có khi addon đó đang bật. Chỉ dữ liệu của cửa hàng này, không mở phần khác của VinCMS.
 */
if (!defined('VINCMS_VERSION') or !Addon::enabled($module_name, 'api')) {
    return [];
}

// Nạp trong một hàm riêng để biến của tệp đường API không ghi đè biến của khung API v1
return (static fn (string $module_name): array => require Addon::dir('api') . '/routes.php')($module_name);
