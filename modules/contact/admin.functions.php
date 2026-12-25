<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */

if (!defined('NV_ADMIN') or !defined('NV_MAINFILE') or !defined('NV_IS_MODADMIN')) {
    exit('Stop!!!');
}

$allow_func = ['main', 'topics', 'branches', 'config'];

require_once NV_ROOTDIR . '/modules/' . $module_file . '/global.functions.php';

define('NV_IS_FILE_ADMIN', true);
define('NV_MOD_TABLE', NV_PREFIXLANG . '_' . $module_data);
