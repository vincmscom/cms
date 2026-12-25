<?php

/**
 * VinCMS API v1 cho ứng dụng di động
 * @license GNU/GPL version 2 or any later version
 *
 * Gọi: /api/v1/{module}/{action} hoặc /apiv1.php?r={module}/{action}
 */

define('NV_SYSTEM', true);
define('NV_REMOTE_API', true);
define('NV_ROOTDIR', pathinfo(str_replace(DIRECTORY_SEPARATOR, '/', __FILE__), PATHINFO_DIRNAME));

require NV_ROOTDIR . '/includes/mainfile.php';
require NV_ROOTDIR . '/includes/core/user_functions.php';
require NV_ROOTDIR . '/includes/apiv1/kernel.php';

vin_api_run();
