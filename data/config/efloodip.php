<?php

/**
 * VinCms Turbo Management System
 * @version 5.x
 * @author VIN CMS <contact@vincms.com>
 * @copyright (C) 2009-2026 VIN CMS. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/nukeviet The NukeViet CMS GitHub project
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

$array_except_flood_site = [];
$array_except_flood_site['127.0.0.1'] = ['ip6' => 0, 'mask' => "//", 'begintime' => 1798039334, 'endtime' => 0];

$array_except_flood_admin = [];
