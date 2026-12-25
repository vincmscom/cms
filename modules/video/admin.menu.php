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

$submenu['content'] = $nv_Lang->getModule('content_add');
$submenu['cat'] = $nv_Lang->getModule('categories');
$submenu['groups'] = $nv_Lang->getModule('groups');

if (defined('NV_IS_SPADMIN')) {
    $submenu['setting'] = $nv_Lang->getModule('setting');
}
