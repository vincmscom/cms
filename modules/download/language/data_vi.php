<?php

/**
 * VinCMS - Module download
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_ADMIN')) {
    exit('Stop!!!');
}

require_once NV_ROOTDIR . '/modules/' . $module_file . '/global.functions.php';

require_once NV_ROOTDIR . '/modules/' . $module_file . '/sample.php';

nv_download_add_sample($lang, $module_name, $module_data, $module_upload, (int) ($admin_info['admin_id'] ?? 1));
